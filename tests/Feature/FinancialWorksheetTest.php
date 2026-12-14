<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceTenantSupportPeriod;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\AppointmentUser\Enum\AppointmentUserStatusEnum;
use Modules\Finance\app\Models\FinanceWorksheetEntry;
use Modules\Finance\Livewire\FinancialWorksheet;
use Modules\User\Entities\User;
use Modules\User\Enum\UserMetaEnum;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class FinancialWorksheetTest extends TestCase
{
    private array $permissions = ['finance', 'finance.create', 'finance.edit', 'finance.delete'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://worksheet.test']);
        URL::forceRootUrl('http://worksheet.test');
        config(['database.default' => 'worksheet_test', 'database.connections.worksheet_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => 'shw_',
        ]]);
        Gate::before(fn ($user, $ability) => in_array($ability, $this->permissions, true));
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('mobile');
            $table->string('password')->nullable();
            $table->string('national_code')->nullable()->unique();
            $table->timestamps();
        });
        Schema::create('user_metas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('meta_key');
            $table->text('meta_value');
            $table->timestamps();
        });
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
        });
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
        });
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
        });
        DB::table('users')->insert([
            ['id' => 1, 'mobile' => '09121111111'],
            ['id' => 2, 'mobile' => '09122222222'],
            ['id' => 3, 'mobile' => '09123333333'],
            ['id' => 4, 'mobile' => '09121234567'],
        ]);
        DB::table('user_metas')->insert([
            ['user_id' => 4, 'meta_key' => UserMetaEnum::FIRST_NAME->value, 'meta_value' => 'علی'],
            ['user_id' => 4, 'meta_key' => UserMetaEnum::LAST_NAME->value, 'meta_value' => 'رضایی'],
        ]);
        DB::table('roles')->insert(['id' => 3, 'name' => 'doctor', 'guard_name' => 'web']);
        foreach ([2, 3] as $doctorId) {
            DB::table('model_has_roles')->insert(['role_id' => 3, 'model_type' => User::class, 'model_id' => $doctorId]);
        }
        (require base_path('Modules/Finance/database/migrations/tenant/2026_12_06_120000_create_finance_worksheet_entries_table.php'))->up();
        (require base_path('Modules/Finance/database/migrations/tenant/2026_12_06_130000_add_user_id_to_finance_worksheet_entries_table.php'))->up();
        $user = \Mockery::mock(User::class)->makePartial();
        $user->id = 1;
        $user->shouldReceive('hasPermissionTo')->andReturn(false);
        $user->shouldReceive('checkPermissionTo')->andReturn(false);
        $user->shouldReceive('getForeignKey')->andReturn('user_id');
        $this->actingAs($user);
    }

    private function editor(): FinancialWorksheet
    {
        $component = new FinancialWorksheet;
        $component->mount();
        $component->create();
        $component->mobileInput = '۰۹۱۲۱۲۳۴۵۶۷';
        $component->findPatient();
        $component->form = array_replace($component->form, [
            'visit_date' => '1405/09/15', 'doctor_id' => 2, 'service_type' => 'TMS',
            'patient_name' => 'علی رضایی', 'phone' => '۰۹۱۲۱۲۳۴۵۶۷',
            'amount' => '۱٬۵۰۰٬۰۰۰', 'extra_amount' => '۵۰٬۰۰۰', 'description' => 'جلسه اول',
        ]);

        return $component;
    }

    private function createReportTables(): void
    {
        Schema::create('appointment_users', function (Blueprint $table) {
            $table->id();
            $table->softDeletes();
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
        });
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('transactionable_id')->nullable();
            $table->string('transactionable_type')->nullable();
            $table->integer('status');
            $table->integer('paid_by');
            $table->unsignedBigInteger('total_cost');
            $table->string('transaction_code')->nullable();
            $table->dateTime('created_at');
        });
        (require base_path('Modules/Finance/database/migrations/tenant/2026_10_08_130000_create_finance_tables.php'))->up();
    }

    public function test_dashboard_includes_worksheet_amount_and_extra_with_other_sources_and_filters(): void
    {
        $this->createReportTables();
        $component = $this->editor();
        $component->save();
        $data = FinanceWorksheetEntry::firstOrFail()->getAttributes();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        FinanceWorksheetEntry::create(array_replace($data, ['doctor_id' => 3, 'visit_date' => '2026-12-05', 'amount' => 200, 'extra_amount' => 30]));
        FinanceWorksheetEntry::create($data)->delete();
        DB::table('appointment_users')->insert(['id' => 1, 'user_id' => 4, 'doctor_id' => 2]);
        foreach ([1, 0] as $status) {
            DB::table('transactions')->insert([
                'user_id' => 4, 'transactionable_id' => 1, 'transactionable_type' => \Modules\AppointmentUser\app\Models\AppointmentUser::class,
                'status' => $status, 'paid_by' => 1, 'total_cost' => 1000, 'created_at' => '2026-12-06 12:00:00',
            ]);
        }
        foreach (['payment' => 500, 'refund' => 100] as $type => $amount) {
            DB::table('finance_payments')->insert(['user_id' => 4, 'doctor_id' => 2, 'type' => $type, 'amount' => $amount, 'method' => 'cash', 'paid_at' => '2026-12-06 12:00:00']);
        }
        $service = app(\Modules\Finance\Services\FinanceReportService::class);
        $summary = $service->summary();
        $this->assertSame(1550230, $summary['totals']->worksheet);
        $this->assertSame(1551630, $summary['totals']->net);
        $this->assertSame(1000, $summary['totals']->system);
        $this->assertSame(500, $summary['totals']->manual);
        $this->assertSame(100, $summary['totals']->refund);
        $this->assertSame(5, $summary['totals']->rows);
        $this->assertSame(1, $summary['totals']->patients);
        $this->assertSame(1550230, $summary['byMethod']->firstWhere('key', 'pos')->total);
        $this->assertSame(1550230, $summary['bySource']->firstWhere('key', 'worksheet')->total);
        $this->assertSame(1551400, $summary['byDoctor']->firstWhere('key', 2)->total);
        $this->assertSame(230, $summary['byDay']->firstWhere('day', '2026-12-05')->total);
        $this->assertSame(1551630, $summary['topPatients']->first()->total);
        $this->assertSame(1550230, (int) $service->patientsQuery()->first()->worksheet_total);
        $this->assertSame(1550000, $service->totals(['source' => 'worksheet', 'from' => '2026-12-06', 'to' => '2026-12-06', 'doctor_id' => 2])->net);
        $this->assertSame(230, $service->totals(['source' => 'worksheet', 'doctor_id' => 3])->net);
        $this->assertSame(0, $service->totals(['source' => 'worksheet', 'from' => '2026-12-07'])->net);
        $this->assertSame(1000, $service->totals(['source' => 'system'])->net);
        $this->assertSame(400, $service->totals(['source' => 'manual'])->net);
    }

    public function test_dashboard_tracks_worksheet_edits_deletes_and_older_unlinked_patients(): void
    {
        $this->createReportTables();
        $component = $this->editor();
        $component->save();
        $entry = FinanceWorksheetEntry::firstOrFail();
        $entry->update(['amount' => 200, 'extra_amount' => 30]);
        $service = app(\Modules\Finance\Services\FinanceReportService::class);
        $this->assertSame(230, $service->totals()->net);
        // Old worksheet rows can predate the patient link. Match by mobile when available.
        $entry->update(['user_id' => null]);
        $this->assertSame(4, $service->summary()['topPatients']->first()->user_id);
        $data = $entry->getAttributes();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        FinanceWorksheetEntry::create(array_replace($data, ['patient_name' => 'مراجع قدیمی اول', 'phone' => '09129999991']));
        FinanceWorksheetEntry::create(array_replace($data, ['patient_name' => 'مراجع قدیمی دوم', 'phone' => '09129999992']));
        $summary = $service->summary();
        $this->assertSame(3, $summary['totals']->patients);
        $this->assertCount(3, $summary['topPatients']);
        $this->assertCount(3, $service->patientsQuery()->get());
        $this->assertContains('مراجع قدیمی اول', $summary['topPatients']->pluck('name')->all());
        $entry->delete();
        $this->assertSame(460, $service->totals()->net);
        $this->assertSame(0, $service->totals(['user_id' => 4])->net);
    }

    public function test_duplicate_mobile_numbers_do_not_multiply_worksheet_totals_or_reassign_patients(): void
    {
        $this->createReportTables();
        $component = $this->editor();
        $component->save();
        DB::table('users')->insert(['id' => 5, 'mobile' => '09121234567']);
        $service = app(\Modules\Finance\Services\FinanceReportService::class);
        $this->assertSame(1550000, $service->totals()->net);
        $this->assertSame(1, $service->totals()->rows);
        $this->assertSame(1550000, $service->totals(['user_id' => 4])->net);
        $this->assertSame(0, $service->totals(['user_id' => 5])->net);
        FinanceWorksheetEntry::firstOrFail()->update(['user_id' => null]);
        $summary = $service->summary();
        $this->assertSame(1550000, $summary['totals']->net);
        $this->assertNull($summary['topPatients']->first()->user_id);
        $this->assertSame('علی رضایی', $summary['topPatients']->first()->name);
        $this->assertSame(0, $service->totals(['user_id' => 4])->net);
    }

    public function test_dashboard_menu_and_rendering_use_worksheet_without_unused_payment_actions(): void
    {
        $this->createReportTables();
        $component = $this->editor();
        $component->save();
        $this->withoutExceptionHandling();
        Livewire::test(\Modules\Finance\Livewire\FinanceDashboard::class)
            ->set('filter', ['from' => '1405/09/15', 'to' => '1405/09/15', 'doctor_id' => '', 'source' => 'worksheet'])
            ->assertSee('کاربرگ مالی (با مبلغ اضافه)')->assertSee('1,550,000')
            ->assertDontSee('ثبت پرداخت دستی')->assertDontSee('همه پرداخت ها')->assertDontSee('به تفکیک دلیل پرداخت');
        Livewire::test(\Modules\Finance\Livewire\PatientReport::class)
            ->assertSee('کاربرگ مالی')->assertSee('1,550,000');
        Livewire::test(\Modules\Finance\Livewire\PatientFinance::class, ['user' => User::findOrFail(4)])
            ->assertSee('کاربرگ مالی')->assertSee('1,550,000')->assertDontSee('finance-open-form');
        $menu = require base_path('Modules/Discount/config/config.php');
        $this->assertSame('امور مالی', $menu['menu']['title']);
        $routes = array_column($menu['menu']['children'], 'route');
        $this->assertContains('admin.finance.dashboard', $routes);
        $this->assertNotContains('admin.finance.payments', $routes);
        $this->assertNotContains('admin.finance.purposes', $routes);
        $this->assertFalse(Route::has('admin.finance.payments'));
        $this->assertFalse(Route::has('admin.finance.purposes'));
    }

    public function test_export_filters_all_rows_and_adds_context_columns_for_multiple_doctors_or_dates(): void
    {
        $component = $this->editor();
        $component->save();
        $data = FinanceWorksheetEntry::firstOrFail()->getAttributes();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        for ($i = 0; $i < 21; $i++) {
            FinanceWorksheetEntry::create(array_replace($data, ['amount' => 100, 'extra_amount' => 20]));
        }
        FinanceWorksheetEntry::create(array_replace($data, ['doctor_id' => 3]));
        FinanceWorksheetEntry::create(array_replace($data, ['visit_date' => '2026-12-05']));
        FinanceWorksheetEntry::create($data)->delete();
        $single = new \Modules\Finance\Exports\WorksheetExport('2026-12-06', '2026-12-06', [2]);
        $this->assertCount(22, $single->rows);
        $this->assertCount(7, $single->headings);
        $this->assertSame(1502100, $single->totals['amount']);
        $this->assertStringContainsString('1405/09/15', $single->period);
        $multiple = new \Modules\Finance\Exports\WorksheetExport('2026-12-06', '2026-12-06', [2, 3]);
        $this->assertCount(23, $multiple->rows);
        $this->assertContains('نام پزشک', $multiple->headings);
        $this->assertContains('تاریخ ثبت', $multiple->headings);
        $range = new \Modules\Finance\Exports\WorksheetExport('2026-12-05', '2026-12-06', [2]);
        $this->assertCount(23, $range->rows);
        $this->assertCount(9, $range->headings);
        $all = new \Modules\Finance\Exports\WorksheetExport(null, null, []);
        $this->assertCount(24, $all->rows);
        $this->assertCount(9, $all->headings);
    }

    public function test_export_generates_real_excel_and_pdf_and_preserves_literal_text(): void
    {
        $component = $this->editor();
        $component->form['description'] = '=1+1';
        $component->save();
        $report = new \Modules\Finance\Exports\WorksheetExport('2026-12-06', '2026-12-06', [2]);
        $xlsx = \Maatwebsite\Excel\Facades\Excel::raw($report, \Maatwebsite\Excel\Excel::XLSX);
        $this->assertStringStartsWith('PK', $xlsx);
        $path = tempnam(sys_get_temp_dir(), 'worksheet-test-');
        try {
            file_put_contents($path, $xlsx);
            \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder(new \PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder);
            $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet();
            $this->assertTrue($sheet->getRightToLeft());
            $this->assertSame('09121234567', $sheet->getCell('E6')->getValue());
            $this->assertSame('=1+1', $sheet->getCell('G6')->getValue());
            $this->assertSame('s', $sheet->getCell('G6')->getDataType());
            $this->assertSame(1500000, $sheet->getCell('C6')->getValue());
            $this->assertSame('واحد مبالغ: تومان', $sheet->getCell('F4')->getValue());
            $this->assertStringContainsString('1405/09/15', $sheet->getCell('A2')->getValue());
            $this->assertSame('جمع مبلغ', $sheet->getCell('A8')->getValue());
            $this->assertSame(1500000, $sheet->getCell('C8')->getValue());
        } finally {
            unlink($path);
        }
        $pdf = $report->pdf();
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertStringContainsString('%%EOF', $pdf);
        $component->openExport();
        $this->assertSame(['2'], $component->exportFilter['doctor_ids']);
        $this->assertInstanceOf(\Symfony\Component\HttpFoundation\BinaryFileResponse::class, $component->exportWorksheet('xlsx'));
        $response = $component->exportWorksheet('pdf');
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_export_rejects_invalid_dates_doctors_and_unauthorized_access(): void
    {
        $component = $this->editor();
        $component->openExport();
        foreach ([['from', '1405/13/01'], ['to', 'wrong'], ['doctor_ids', [1]]] as [$field, $value]) {
            $component->exportFilter = ['from' => '1405/09/15', 'to' => '1405/09/15', 'doctor_ids' => [2]];
            $component->exportFilter[$field] = $value;
            try {
                $component->exportWorksheet('xlsx');
                $this->fail('Invalid export filter accepted');
            } catch (ValidationException $exception) {
                $this->assertNotEmpty($exception->errors());
            }
        }
        $component->exportFilter = ['from' => '1405/09/16', 'to' => '1405/09/15', 'doctor_ids' => [2]];
        $this->assertNull($component->exportWorksheet('xlsx'));
        $this->assertTrue($component->getErrorBag()->has('exportFilter.to'));
        $this->permissions = [];
        try {
            $component->exportWorksheet('pdf');
            $this->fail('Unauthorized export accepted');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }
    }

    public function test_livewire_export_modal_downloads_both_formats_and_handles_empty_results(): void
    {
        $this->withoutExceptionHandling();
        Livewire::test(FinancialWorksheet::class)
            ->call('openExport')->assertSet('showExport', true)
            ->assertDispatched('worksheet-export-show')
            ->assertSee('انتخاب یک یا چند پزشک')
            ->set('exportFilter', ['from' => '1405/09/15', 'to' => '1405/09/16', 'doctor_ids' => ['2', '3']])
            ->call('exportWorksheet', 'xlsx')->assertHasNoErrors()->assertFileDownloaded()
            ->call('exportWorksheet', 'pdf')->assertHasNoErrors()->assertFileDownloaded();
    }

    public function test_pdf_generation_uses_cli_when_the_current_php_has_no_curl(): void
    {
        $code = 'require '.var_export(base_path('vendor/autoload.php'), true).';'
            .'if (extension_loaded("curl")) { throw new RuntimeException("Expected cURL to be disabled"); }'
            .'echo \\Modules\\Finance\\Services\\WorksheetPdf::render("<h1>کاربرگ مالی</h1><p>1405/09/15</p>");';
        $process = new \Symfony\Component\Process\Process([PHP_BINARY, '-n', '-r', $code]);
        $process->mustRun();
        $this->assertStringStartsWith('%PDF-', $process->getOutput());
        $this->assertStringContainsString('%%EOF', $process->getOutput());
    }

    public function test_create_edit_and_soft_delete_preserve_amounts_and_context(): void
    {
        $component = $this->editor();
        $component->save();
        $entry = FinanceWorksheetEntry::firstOrFail();
        $this->assertSame(1500000, $entry->amount);
        $this->assertSame(50000, $entry->extra_amount);
        $this->assertSame('09121234567', $entry->phone);
        $this->assertSame(1, $entry->created_by);
        $this->assertSame(4, $entry->user_id);
        $this->assertSame(4, User::count());
        $this->assertSame('2026-12-06', $entry->visit_date->format('Y-m-d'));
        $this->assertSame('2', $component->filter['doctor_id']);
        $this->assertFalse($component->showForm);

        $component->edit($entry->id);
        $component->form['service_type'] = 'QEEG';
        $component->form['extra_amount'] = '';
        $component->save();
        $this->assertSame(1, FinanceWorksheetEntry::count());
        $this->assertSame('QEEG', $entry->fresh()->service_type);
        $this->assertSame(0, $entry->fresh()->extra_amount);
        $component->delete($entry->id);
        $this->assertSame(0, FinanceWorksheetEntry::count());
        $this->assertSame(1, FinanceWorksheetEntry::withTrashed()->count());
    }

    public function test_filters_and_totals_include_all_matching_rows_and_exclude_deleted_rows(): void
    {
        $component = $this->editor();
        $component->save();
        $data = FinanceWorksheetEntry::firstOrFail()->getAttributes();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        for ($i = 0; $i < 21; $i++) {
            FinanceWorksheetEntry::create(array_replace($data, ['amount' => 100, 'extra_amount' => 20]));
        }
        FinanceWorksheetEntry::create(array_replace($data, ['doctor_id' => 3]));
        FinanceWorksheetEntry::create(array_replace($data, ['visit_date' => '2026-12-05']));
        FinanceWorksheetEntry::create($data)->delete();
        $view = $component->render()->getData();
        $this->assertSame(22, $view['entries']->total());
        $this->assertCount(20, $view['entries']);
        $this->assertEquals(1502100, $view['totals']->amount);
        $this->assertEquals(50420, $view['totals']->extra_amount);

        $component->filter['from'] = '1405/13/01';
        $view = $component->render()->getData();
        $this->assertSame(0, $view['entries']->total());
        $this->assertNotEmpty($view['filterErrors']);
    }

    public function test_invalid_service_date_amount_and_non_doctor_are_rejected(): void
    {
        foreach ([['service_type', 'EEG'], ['visit_date', '1405/12/30'], ['amount', '-1'], ['amount', '12.5'], ['doctor_id', 1]] as [$field, $value]) {
            $component = $this->editor();
            $component->form[$field] = $value;
            try {
                $component->save();
                $this->fail("Invalid $field was accepted");
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('form.'.$field, $exception->errors());
            }
        }
        $this->assertSame(0, FinanceWorksheetEntry::count());
    }

    public function test_read_only_user_cannot_create_edit_save_or_delete(): void
    {
        $component = $this->editor();
        $component->save();
        $entry = FinanceWorksheetEntry::firstOrFail();
        $component->edit($entry->id);
        $this->permissions = ['finance'];
        foreach ([fn () => $component->create(), fn () => $component->edit($entry->id), fn () => $component->save(), fn () => $component->delete($entry->id)] as $action) {
            try {
                $action();
                $this->fail('Write access was allowed');
            } catch (HttpException $exception) {
                $this->assertSame(403, $exception->getStatusCode());
            }
        }
        $this->assertSame(1, FinanceWorksheetEntry::count());
    }

    public function test_livewire_renders_form_and_saved_row(): void
    {
        $this->withoutExceptionHandling();
        Livewire::test(FinancialWorksheet::class)
            ->assertSee('کاربرگ مالی')->call('create')
            ->assertDispatched('worksheet-modal-show')->assertSet('step', 1)
            ->assertDontSee('id="worksheet-doctor"', false)
            ->set('mobileInput', '۰۹۱۲۱۲۳۴۵۶۷')->call('findPatient')
            ->assertSet('step', 2)->assertSet('patientId', 4)
            ->assertDontSee('id="worksheet-profile-first_name"', false)
            ->set('form.visit_date', '1405/09/15')->set('form.doctor_id', 2)
            ->set('form.patient_name', 'نام دستکاری‌شده')->set('form.phone', '09120000000')
            ->set('form.amount', '200,000')->set('form.service_type', 'QEEG_TMS')
            ->call('save')->assertHasNoErrors()->assertSee('علی رضایی')->assertDontSee('نام دستکاری‌شده')
            ->assertSee('200,000')->assertSee('QEEG + TMS')->assertSet('showForm', false)
            ->assertDispatched('worksheet-modal-hide');
        $entry = FinanceWorksheetEntry::firstOrFail();
        $this->assertSame(4, $entry->user_id);
        $this->assertSame('09121234567', $entry->phone);
    }

    private function newPatientEditor(): FinancialWorksheet
    {
        $component = $this->editor();
        $component->previousStep();
        $component->mobileInput = '۰۹۱۲۹۹۹۹۹۹۹';
        $component->findPatient();
        $component->profile = [
            'first_name' => 'سارا', 'last_name' => 'احمدی', 'father_name' => 'رضا',
            'national_code' => '۰۰۱۳۵۴۷۹۳۳', 'birth_date' => '۱۳۷۰/۰۵/۲۱',
            'marital_status' => 'single', 'acquaintance' => 'جستجوی گوگل', 'document_number' => '1234',
        ];

        return $component;
    }

    public function test_new_patient_profile_and_combined_service_are_saved_together(): void
    {
        $component = $this->newPatientEditor();
        $this->assertNull($component->patientId);
        $this->assertSame(2, $component->step);
        $this->assertSame(4, User::count());
        $component->form['service_type'] = 'QEEG_TMS';
        $component->save();
        $patient = User::where('mobile', '09129999999')->firstOrFail();
        $this->assertSame('سارا احمدی', trim($patient->fullName));
        $this->assertSame('0013547933', $patient->national_code);
        $this->assertSame('رضا', $patient->father_name);
        $this->assertSame('single', $patient->marital_status);
        $this->assertSame('جستجوی گوگل', $patient->acquaintance);
        $this->assertSame('1234', $patient->document_number);
        $this->assertSame(['year' => 1370, 'month' => 5, 'day' => 21], json_decode($patient->birthday, true));
        $entry = FinanceWorksheetEntry::firstOrFail();
        $this->assertSame($patient->id, $entry->user_id);
        $this->assertSame('QEEG_TMS', $entry->service_type);
        $this->assertSame('سارا احمدی', $entry->patient_name);
    }

    public function test_new_patient_requires_profile_and_invalid_finance_does_not_create_user(): void
    {
        $component = $this->newPatientEditor();
        $component->profile['national_code'] = '1111111111';
        try {
            $component->save();
            $this->fail('Invalid national code accepted');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('profile.national_code', $exception->errors());
        }
        $component = $this->newPatientEditor();
        $component->form['amount'] = '-1';
        try {
            $component->save();
            $this->fail('Invalid amount accepted');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('form.amount', $exception->errors());
        }
        $this->assertSame(4, User::count());
        $this->assertSame(0, FinanceWorksheetEntry::count());
        $component->cancel();
        $this->assertSame(1, $component->step);
        $this->assertSame([], $component->profile);
    }

    public function test_patient_search_matches_names_full_name_and_persian_mobile(): void
    {
        $component = $this->editor();
        $component->previousStep();
        foreach (['علی', 'رضایی', 'علی رضایی', '۰۹۱۲۱۲۳۴۵۶۷'] as $term) {
            $component->patientSearch = $term;
            $this->assertSame([4], $component->patientResults()->pluck('id')->all());
        }
        $component->selectPatient(4);
        $this->assertSame(4, $component->patientId);
        $this->assertSame(2, $component->step);
        $this->assertSame([], $component->profile);
        $component->previousStep();
        $component->mobileInput = 'abc';
        $this->expectException(ValidationException::class);
        $component->findPatient();
    }

    public function test_new_patient_form_is_required_and_closing_restarts_the_modal(): void
    {
        $this->withoutExceptionHandling();
        Livewire::test(FinancialWorksheet::class)->call('create')
            ->set('mobileInput', '09129999999')->call('findPatient')
            ->assertSet('step', 2)->assertSet('patientId', null)
            ->assertSee('id="worksheet-profile-first_name"', false)
            ->call('save')->assertHasErrors(['profile.first_name', 'profile.last_name', 'profile.national_code', 'profile.birth_date', 'profile.father_name', 'profile.marital_status', 'profile.acquaintance'])
            ->assertSet('showForm', true)->call('cancel')->call('create')
            ->assertSet('step', 1)->assertSet('mobileInput', '')->assertSet('profile', []);
        $this->assertSame(4, User::count());
        $this->assertSame(0, FinanceWorksheetEntry::count());
    }

    public function test_failed_worksheet_write_rolls_back_the_new_patient_and_metadata(): void
    {
        $component = $this->newPatientEditor();
        $metaCount = DB::table('user_metas')->count();
        FinanceWorksheetEntry::creating(fn () => throw new \RuntimeException('Simulated write failure'));
        try {
            $component->save();
            $this->fail('Write failure was ignored');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated write failure', $exception->getMessage());
        } finally {
            FinanceWorksheetEntry::flushEventListeners();
        }
        $this->assertSame(4, User::count());
        $this->assertSame($metaCount, DB::table('user_metas')->count());
        $this->assertSame(0, FinanceWorksheetEntry::count());
    }

    public function test_full_page_loads_select2_after_jquery(): void
    {
        $this->withoutExceptionHandling();
        $this->withoutMiddleware(EnforceTenantSupportPeriod::class);
        Route::get('/worksheet-asset-order', fn () => Blade::render(<<<'BLADE'
            <!doctype html><html><head>@stack('styles')</head><body>
            @livewire(\Modules\Finance\Livewire\FinancialWorksheet::class)
            <script src="{{ admin_asset('plugins/jquery/jquery.min.js') }}"></script>
            @livewireScripts
            @stack('scripts')
            </body></html>
            BLADE));
        $response = $this->get('http://worksheet.test/worksheet-asset-order')->assertOk();
        $html = $response->getContent();
        $jquery = strpos($html, 'plugins/jquery/jquery.min.js');
        $select2 = strpos($html, 'plugins/select2/select2.full.min.js');
        $this->assertNotFalse($jquery);
        $this->assertNotFalse($select2);
        $this->assertGreaterThan($jquery, $select2, 'Select2 requires jQuery to be loaded first on the actual page.');
    }

    public function test_date_navigation_crosses_jalali_year_boundary_and_preserves_doctor(): void
    {
        $component = $this->editor();
        $component->filter = ['from' => '1405/01/01', 'to' => '1405/01/01', 'doctor_id' => '2'];
        $component->setPage(3);
        $component->shiftDay(-1);
        $this->assertSame(['from' => '1404/12/29', 'to' => '1404/12/29', 'doctor_id' => '2'], $component->filter);
        $this->assertSame(1, $component->paginators['page']);
        $component->shiftDay(1);
        $this->assertSame('1405/01/01', $component->filter['from']);
        $component->setRange('week');
        $view = $component->render()->getData();
        $this->assertSame('week', $view['activeRange']);
        $this->assertFalse((bool) $view['singleDay']);
        $range = $component->filter;
        $component->shiftDay(1);
        $this->assertSame($range, $component->filter);
        $component->setRange('yesterday');
        $this->assertTrue((bool) $component->render()->getData()['singleDay']);
        $this->assertSame('2', $component->filter['doctor_id']);
        $component->setRange('all');
        $this->assertSame(['from' => '', 'to' => '', 'doctor_id' => '2'], $component->filter);
        $this->assertSame('همه تاریخ‌ها', $component->render()->getData()['periodLabel']);
    }

    private function createAppointmentTables(): void
    {
        Schema::create('appointment_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('type')->default(1);
            $table->tinyInteger('kind')->default(1);
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamp('date_visit')->nullable();
            $table->json('details')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function test_create_falls_back_to_mobile_flow_when_day_has_no_appointments(): void
    {
        $this->createAppointmentTables();
        Livewire::test(FinancialWorksheet::class)
            ->call('create')
            ->assertSet('pickingAppointment', false)
            ->assertSet('step', 1)
            ->assertDispatched('worksheet-modal-show')
            ->assertSee('ثبت کاربرگ با شماره همراه');
    }

    public function test_create_opens_day_appointment_picker_and_selects_patient(): void
    {
        $this->createAppointmentTables();
        DB::table('services')->insert(['id' => 1, 'title' => 'مشاوره']);
        DB::table('appointment_users')->insert([
            [
                'id' => 10, 'user_id' => 4, 'doctor_id' => 2, 'service_id' => 1,
                'status' => AppointmentUserStatusEnum::STATUS_SUCCESSFUL->value,
                'start_time' => '09:30:00', 'date_visit' => '2026-12-06 09:30:00',
            ],
            [
                'id' => 11, 'user_id' => 4, 'doctor_id' => 2, 'service_id' => 1,
                'status' => AppointmentUserStatusEnum::STATUS_CANCEL->value,
                'start_time' => '10:00:00', 'date_visit' => '2026-12-06 10:00:00',
            ],
            [
                'id' => 12, 'user_id' => 4, 'doctor_id' => 3, 'service_id' => 1,
                'status' => AppointmentUserStatusEnum::STATUS_SUCCESSFUL->value,
                'start_time' => '11:00:00', 'date_visit' => '2026-12-05 11:00:00',
            ],
        ]);

        $component = new FinancialWorksheet;
        $component->mount();
        $component->filter = ['from' => '1405/09/15', 'to' => '1405/09/15', 'doctor_id' => ''];
        $component->create();
        $this->assertTrue($component->pickingAppointment);
        $this->assertSame([10], $component->dayAppointments()->pluck('id')->all());

        $component->selectAppointment(10);
        $this->assertFalse($component->pickingAppointment);
        $this->assertSame(2, $component->step);
        $this->assertSame(4, $component->patientId);
        $this->assertSame('2', (string) $component->form['doctor_id']);
        $this->assertSame('علی رضایی', $component->form['patient_name']);
        $this->assertSame('09121234567', $component->resolvedMobile);

        $component->previousStep();
        $this->assertTrue($component->pickingAppointment);
        $this->assertSame(1, $component->step);

        $component->continueWithoutAppointment();
        $this->assertFalse($component->pickingAppointment);
        $this->assertSame(1, $component->step);
        $this->assertNull($component->patientId);
    }

    public function test_appointment_picker_respects_doctor_filter_and_manual_fallback(): void
    {
        $this->createAppointmentTables();
        DB::table('appointment_users')->insert([
            [
                'id' => 20, 'user_id' => 4, 'doctor_id' => 2,
                'status' => AppointmentUserStatusEnum::STATUS_ATTENDED->value,
                'start_time' => '08:00:00', 'date_visit' => '2026-12-06 08:00:00',
            ],
            [
                'id' => 21, 'user_id' => 4, 'doctor_id' => 3,
                'status' => AppointmentUserStatusEnum::STATUS_SUCCESSFUL->value,
                'start_time' => '09:00:00', 'date_visit' => '2026-12-06 09:00:00',
            ],
        ]);

        Livewire::test(FinancialWorksheet::class)
            ->set('filter.from', '1405/09/15')
            ->set('filter.to', '1405/09/15')
            ->set('filter.doctor_id', '2')
            ->call('create')
            ->assertSet('pickingAppointment', true)
            ->assertSee('انتخاب نوبت روز')
            ->assertSee('علی رضایی')
            ->call('continueWithoutAppointment')
            ->assertSet('pickingAppointment', false)
            ->assertSet('step', 1)
            ->assertSee('ثبت کاربرگ با شماره همراه')
            ->set('mobileInput', '۰۹۱۲۱۲۳۴۵۶۷')
            ->call('findPatient')
            ->assertSet('step', 2)
            ->assertSet('patientId', 4);
    }
}
