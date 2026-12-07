<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\AppointmentUser\Livewire\Admin\AppointmentUserList;
use Modules\User\Enum\UserMetaEnum;
use Tests\TestCase;

class AppointmentPatientSearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'patient_search_test', 'database.connections.patient_search_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => 'shw_',
        ]]);
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('mobile');
        });
        Schema::create('user_metas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('meta_key');
            $table->text('meta_value');
        });
        Schema::create('appointment_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('doctor_id');
            $table->softDeletes();
        });

        foreach ([
            [1, '09121112233', 'علی', 'رضایی'],
            [2, '09354445566', 'علی', 'محمدی'],
            [3, '09127778899', 'سارا', 'رضایی'],
            [4, '09120000000', 'محمد رضا', 'احمدی'],
        ] as [$id, $mobile, $first, $last]) {
            DB::table('users')->insert(['id' => $id, 'mobile' => $mobile]);
            DB::table('user_metas')->insert([
                ['user_id' => $id, 'meta_key' => UserMetaEnum::FIRST_NAME->value, 'meta_value' => $first],
                ['user_id' => $id, 'meta_key' => UserMetaEnum::LAST_NAME->value, 'meta_value' => $last],
                ['user_id' => $id, 'meta_key' => UserMetaEnum::FATHER_NAME->value, 'meta_value' => 'مرتضی'],
            ]);
            DB::table('appointment_users')->insert(['id' => $id * 10, 'user_id' => $id, 'doctor_id' => $id === 1 ? 7 : 8]);
        }
        DB::table('appointment_users')->insert(['id' => 50, 'user_id' => 1, 'doctor_id' => 7, 'deleted_at' => now()]);
    }

    private function searchResults(string $term): array
    {
        return AppointmentUser::query()->searchPatient($term)->orderBy('id')->pluck('id')->all();
    }

    public function test_search_accepts_first_last_and_partial_names(): void
    {
        $this->assertSame([10, 20], $this->searchResults('علی'));
        $this->assertSame([10, 30], $this->searchResults('رضایی'));
        $this->assertSame([40], $this->searchResults('احمد'));
    }

    public function test_all_parts_of_a_full_name_must_belong_to_the_same_patient(): void
    {
        $this->assertSame([10], $this->searchResults('علی رضایی'));
        $this->assertSame([40], $this->searchResults("  محمد   رضا\tاحمدی  "));
        $this->assertSame([], $this->searchResults('سارا محمدی'));
        $this->assertSame([], $this->searchResults('مرتضی'));
    }

    public function test_mobile_search_accepts_partial_numbers_and_persian_digits(): void
    {
        $this->assertSame([20], $this->searchResults('09354445566'));
        $this->assertSame([10], $this->searchResults('۱۱۱۲۲۳۳'));
        $this->assertSame([20], $this->searchResults('٠٩٣٥٤٤٤٥٥٦٦'));
        $this->assertSame([10], $this->searchResults('0912 111 2233'));
    }

    public function test_search_respects_other_filters_and_excludes_deleted_appointments(): void
    {
        $matches = AppointmentUser::query()->where('doctor_id', 7)->searchPatient('علی')->pluck('id')->all();
        $this->assertSame([10], $matches);
    }

    public function test_blank_search_does_not_filter_appointments(): void
    {
        $this->assertSame([10, 20, 30, 40], $this->searchResults(" \t "));
    }

    public function test_typing_does_not_replace_the_active_search_until_applied(): void
    {
        $component = new AppointmentUserList;
        $component->search['patient_query'] = 'سارا';
        $component->patientSearchInput = '  علی رضایی  ';
        $this->assertSame('سارا', $component->search['patient_query']);
        $component->setPage(3);

        $component->applyPatientSearch();

        $this->assertSame('علی رضایی', $component->search['patient_query']);
        $this->assertSame(1, $component->paginators['page']);
    }

    public function test_applying_blank_search_and_resetting_clear_the_filter(): void
    {
        $component = new AppointmentUserList;
        $component->search['patient_query'] = 'علی';
        $component->patientSearchInput = '   ';
        $component->applyPatientSearch();
        $this->assertNull($component->search['patient_query']);

        $component->patientSearchInput = 'رضایی';
        $component->applyPatientSearch();
        $component->resetProperties();
        $this->assertSame('', $component->patientSearchInput);
        $this->assertNull($component->search['patient_query']);
    }
}
