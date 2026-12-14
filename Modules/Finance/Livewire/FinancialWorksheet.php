<?php

namespace Modules\Finance\Livewire;

use App\Rules\NationalCodeRule;
use Carbon\Carbon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\AppointmentUser\app\Models\AppointmentUser;
use Modules\AppointmentUser\Livewire\Admin\AddAppointment\Modal\SpecificDayAppointmentRegistrationModal;
use Modules\Finance\app\Models\FinanceWorksheetEntry;
use Modules\Finance\Enum\FinancePaymentMethod;
use Modules\Finance\Livewire\Concerns\InteractsWithFinanceFilters;
use Modules\User\Entities\User;
use Modules\User\Enum\UserMetaEnum;

#[Title('کاربرگ مالی')]
class FinancialWorksheet extends Component
{
    use InteractsWithFinanceFilters, WithPagination;

    public array $filter = [];

    public array $form = [];

    #[Locked]
    public ?int $editingId = null;

    public bool $showForm = false;

    public bool $pickingAppointment = false;

    #[Locked]
    public int $step = 1;

    #[Locked]
    public ?int $patientId = null;

    #[Locked]
    public string $resolvedMobile = '';

    public string $mobileInput = '';

    public string $patientSearch = '';

    public string $appointmentSearch = '';

    public bool $showExport = false;

    public array $exportFilter = ['from' => '', 'to' => '', 'doctor_ids' => []];

    public function openExport(): void
    {
        $this->authorizeFinance('finance');
        $this->exportFilter = [
            'from' => $this->filter['from'] ?? '',
            'to' => $this->filter['to'] ?? '',
            'doctor_ids' => filled($this->filter['doctor_id'] ?? '') ? [(string) $this->filter['doctor_id']] : [],
        ];
        $this->resetValidation();
        $this->showExport = true;
        $this->dispatch('worksheet-export-show');
    }

    public function exportWorksheet(string $format)
    {
        $this->authorizeFinance('finance');
        abort_unless(in_array($format, ['xlsx', 'pdf'], true), 422);
        $doctorIds = User::doctors_query()?->pluck('users.id')->all() ?? [];
        $this->validate([
            'exportFilter.from' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if (filled($value) && ! $this->toGregorian($value)) {
                    $fail('تاریخ شروع معتبر نیست.');
                }
            }],
            'exportFilter.to' => ['nullable', 'string', function ($attribute, $value, $fail) {
                if (filled($value) && ! $this->toGregorian($value)) {
                    $fail('تاریخ پایان معتبر نیست.');
                }
            }],
            'exportFilter.doctor_ids' => ['present', 'array'],
            'exportFilter.doctor_ids.*' => ['integer', 'distinct', Rule::in($doctorIds)],
        ], [], ['exportFilter.doctor_ids.*' => 'پزشک']);
        $from = $this->toGregorian($this->exportFilter['from'] ?? '');
        $to = $this->toGregorian($this->exportFilter['to'] ?? '');
        if ($from && $to && $from > $to) {
            $this->addError('exportFilter.to', 'تاریخ پایان باید بعد از تاریخ شروع باشد.');

            return;
        }
        $report = new \Modules\Finance\Exports\WorksheetExport($from, $to, $this->exportFilter['doctor_ids']);
        $filename = 'financial-worksheet-'.Verta::now()->format('Y-m-d');
        if ($format === 'xlsx') {
            return \Maatwebsite\Excel\Facades\Excel::download($report, $filename.'.xlsx');
        }

        return response()->streamDownload(fn () => print($report->pdf()), $filename.'.pdf', ['Content-Type' => 'application/pdf']);
    }

    public array $profile = [];

    public const SERVICE_TYPES = [
        'TMS' => 'TMS',
        'QEEG' => 'QEEG',
        'QEEG_TMS' => 'QEEG + TMS',
    ];

    public function mount(): void
    {
        $this->filter = $this->defaultFilter();
    }

    protected function defaultFilter(): array
    {
        return ['from' => Verta::now()->format('Y/m/d'), 'to' => Verta::now()->format('Y/m/d'), 'doctor_id' => ''];
    }

    private function dateRanges(): array
    {
        $today = Verta::now();
        $date = $today->format('Y/m/d');

        return [
            'today' => ['label' => 'امروز', 'from' => $date, 'to' => $date],
            'yesterday' => ['label' => 'دیروز', 'from' => $today->copy()->subDays(1)->format('Y/m/d'), 'to' => $today->copy()->subDays(1)->format('Y/m/d')],
            'week' => ['label' => '۷ روز اخیر', 'from' => $today->copy()->subDays(6)->format('Y/m/d'), 'to' => $date],
            'month' => ['label' => 'این ماه', 'from' => $today->copy()->startMonth()->format('Y/m/d'), 'to' => $date],
            'last_month' => ['label' => 'ماه قبل', 'from' => $today->copy()->subMonth()->startMonth()->format('Y/m/d'), 'to' => $today->copy()->subMonth()->endMonth()->format('Y/m/d')],
            'year' => ['label' => 'امسال', 'from' => $today->copy()->startYear()->format('Y/m/d'), 'to' => $date],
            'all' => ['label' => 'همه تاریخ‌ها', 'from' => '', 'to' => ''],
        ];
    }

    public function setRange(string $range): void
    {
        $ranges = $this->dateRanges();
        $selected = $ranges[$range] ?? $ranges['all'];
        $this->filter['from'] = $selected['from'];
        $this->filter['to'] = $selected['to'];
        $this->resetPage();
    }

    public function shiftDay(int $direction): void
    {
        $date = $this->toGregorian($this->filter['from'] ?? '');
        if (! in_array($direction, [-1, 1], true) || ! $date || $date !== $this->toGregorian($this->filter['to'] ?? '')) {
            return;
        }
        $day = Verta::instance(Carbon::parse($date))->addDays($direction)->format('Y/m/d');
        $this->filter['from'] = $day;
        $this->filter['to'] = $day;
        $this->resetPage();
    }

    public function create(): void
    {
        $this->authorizeFinance('finance.create');
        $this->cancel();
        $this->form = [
            'visit_date' => $this->filter['from'] ?: Verta::now()->format('Y/m/d'),
            'doctor_id' => $this->filter['doctor_id'],
            'service_type' => 'TMS', 'patient_name' => '', 'amount' => '',
            'extra_amount' => '', 'phone' => '', 'payment_method' => 'pos', 'description' => '',
        ];
        $this->pickingAppointment = $this->dayAppointments()->isNotEmpty();
        $this->showForm = true;
        $this->dispatch('worksheet-modal-show');
    }

    public function edit(int $id): void
    {
        $this->authorizeFinance('finance.edit');
        $entry = FinanceWorksheetEntry::findOrFail($id);
        $this->cancel();
        $this->editingId = $entry->id;
        $this->form = $entry->only(['doctor_id', 'service_type', 'patient_name', 'amount', 'extra_amount', 'phone', 'description']);
        $this->form['visit_date'] = Verta::instance($entry->visit_date)->format('Y/m/d');
        $this->form['payment_method'] = $entry->payment_method->value;
        $this->form['extra_amount'] = $entry->extra_amount ?: '';
        $this->mobileInput = $entry->phone;
        $patient = $entry->user_id ? User::find($entry->user_id) : User::where('mobile', $entry->phone)->first();
        if ($patient) {
            $this->usePatient($patient);
        }
        $this->showForm = true;
        $this->dispatch('worksheet-modal-show');
    }

    public function cancel(): void
    {
        $this->reset('showForm', 'pickingAppointment', 'editingId', 'form', 'step', 'patientId', 'resolvedMobile', 'mobileInput', 'patientSearch', 'appointmentSearch', 'profile');
        $this->resetValidation();
    }

    private function authorizeForm(): void
    {
        $this->authorizeFinance('finance');
        $this->authorizeFinance($this->editingId ? 'finance.edit' : 'finance.create');
    }

    /** Active appointments for the worksheet visit day (optionally filtered by doctor). */
    public function dayAppointments(): Collection
    {
        $date = $this->toGregorian($this->form['visit_date'] ?? $this->filter['from'] ?? '');
        if (! $date || ! Schema::hasTable('appointment_users') || ! Schema::hasColumn('appointment_users', 'date_visit')) {
            return collect();
        }

        $doctorId = filled($this->form['doctor_id'] ?? null)
            ? (int) $this->form['doctor_id']
            : (filled($this->filter['doctor_id'] ?? null) ? (int) $this->filter['doctor_id'] : null);

        $term = trim($this->latinDigits($this->appointmentSearch));

        return AppointmentUser::query()
            ->with(['user.metas', 'doctor.metas', 'service'])
            ->whereDate('date_visit', $date)
            ->activeAppointmentStatus()
            ->whereNotNull('user_id')
            ->when($doctorId, fn ($query) => $query->where('doctor_id', $doctorId))
            ->when($term !== '', fn ($query) => $query->searchPatient($term))
            ->orderBy('date_visit')
            ->orderBy('start_time')
            ->limit(100)
            ->get();
    }

    public function selectAppointment(int $id): void
    {
        $this->authorizeForm();
        $this->resetValidation();
        $date = $this->toGregorian($this->form['visit_date'] ?? '');
        abort_unless($date, 422);

        $appointment = AppointmentUser::query()
            ->with(['user'])
            ->whereDate('date_visit', $date)
            ->activeAppointmentStatus()
            ->whereNotNull('user_id')
            ->findOrFail($id);

        if ($appointment->doctor_id) {
            $this->form['doctor_id'] = (string) $appointment->doctor_id;
        }

        $this->pickingAppointment = false;
        $this->appointmentSearch = '';
        $this->usePatient($appointment->user);
    }

    public function continueWithoutAppointment(): void
    {
        $this->authorizeForm();
        $this->pickingAppointment = false;
        $this->appointmentSearch = '';
        $this->reset('step', 'patientId', 'resolvedMobile', 'mobileInput', 'patientSearch', 'profile');
        $this->resetValidation();
    }

    private function usePatient(User $patient): void
    {
        $this->patientId = $patient->id;
        $this->resolvedMobile = $patient->mobile;
        $this->mobileInput = $patient->mobile;
        $this->form['patient_name'] = trim($patient->fullName) ?: $patient->mobile;
        $this->form['phone'] = $patient->mobile;
        $this->profile = [];
        $this->patientSearch = '';
        $this->pickingAppointment = false;
        $this->step = 2;
    }

    public function selectPatient(int $id): void
    {
        $this->authorizeForm();
        $this->resetValidation();
        $this->usePatient(User::findOrFail($id));
    }

    public function findPatient(): void
    {
        $this->authorizeForm();
        $this->pickingAppointment = false;
        $this->mobileInput = SpecificDayAppointmentRegistrationModal::normalizeMobileNumber($this->mobileInput);
        $this->validate(['mobileInput' => ['required', 'digits:11']], [], ['mobileInput' => 'شماره همراه']);
        $this->resetValidation();
        $patient = User::where('mobile', $this->mobileInput)->first();
        if ($patient) {
            $this->usePatient($patient);
        } else {
            $this->patientId = null;
            $this->resolvedMobile = $this->mobileInput;
            $this->profile = array_fill_keys(['first_name', 'last_name', 'document_number', 'national_code', 'birth_date', 'father_name', 'marital_status', 'acquaintance'], '');
            $this->step = 2;
        }
    }

    public function previousStep(): void
    {
        $this->authorizeForm();
        $savedDoctor = $this->form['doctor_id'] ?? '';
        $this->reset('step', 'patientId', 'resolvedMobile', 'profile', 'patientSearch');
        $this->resetValidation();
        $this->mobileInput = '';
        if (! $this->editingId) {
            $this->appointmentSearch = '';
            $this->form['doctor_id'] = $this->filter['doctor_id'] ?? '';
            if ($this->dayAppointments()->isNotEmpty()) {
                $this->pickingAppointment = true;

                return;
            }
        }
        $this->form['doctor_id'] = $savedDoctor;
        $this->pickingAppointment = false;
    }

    public function patientResults()
    {
        $term = trim($this->latinDigits($this->patientSearch));
        if (! $this->showForm || $this->step !== 1 || mb_strlen($term) < 2) {
            return collect();
        }
        $words = preg_split('/\s+/u', $term);

        return User::query()->where(function ($query) use ($term, $words) {
            $query->where('mobile', 'like', '%'.addcslashes($term, '%_\\').'%')
                ->orWhere(function ($names) use ($words) {
                    foreach ($words as $word) {
                        $names->whereHas('metas', fn ($meta) => $meta
                            ->whereIn('meta_key', [UserMetaEnum::FIRST_NAME->value, UserMetaEnum::LAST_NAME->value])
                            ->where('meta_value', 'like', '%'.addcslashes($word, '%_\\').'%'));
                    }
                });
        })->orderBy('id')->limit(8)->get();
    }

    public function birthAge(): ?int
    {
        $date = $this->toGregorian($this->profile['birth_date'] ?? '');

        return $date && $date <= now()->toDateString() ? (int) Carbon::parse($date)->age : null;
    }

    private function latinDigits(string $value): string
    {
        return strtr($value, array_combine(
            preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY),
            str_split('01234567890123456789')
        ));
    }

    public function save(): void
    {
        $this->authorizeForm();
        if ($this->step !== 2 || ! $this->resolvedMobile) {
            $this->addError('mobileInput', 'ابتدا مراجع را انتخاب کنید.');

            return;
        }
        $patient = $this->patientId ? User::findOrFail($this->patientId) : null;
        if ($patient) {
            $this->form['patient_name'] = trim($patient->fullName) ?: $patient->mobile;
            $this->form['phone'] = $patient->mobile;
        } else {
            foreach (['first_name', 'last_name', 'father_name', 'national_code', 'birth_date', 'document_number'] as $field) {
                $this->profile[$field] = trim($this->latinDigits((string) ($this->profile[$field] ?? '')));
            }
            $this->validateNewPatient();
            $this->form['patient_name'] = $this->profile['first_name'].' '.$this->profile['last_name'];
            $this->form['phone'] = $this->resolvedMobile;
        }
        foreach (['amount', 'extra_amount'] as $field) {
            $this->form[$field] = preg_replace('/[\s,٬،]/u', '', $this->latinDigits((string) ($this->form[$field] ?? '')));
        }
        $this->form['extra_amount'] = $this->form['extra_amount'] === '' ? '0' : $this->form['extra_amount'];
        $this->form['phone'] = trim($this->latinDigits((string) ($this->form['phone'] ?? '')));
        $this->form['patient_name'] = trim((string) ($this->form['patient_name'] ?? ''));
        $doctorIds = User::doctors_query()?->pluck('users.id')->all() ?? [];
        $validated = $this->validate([
            'form.visit_date' => ['required', function ($attribute, $value, $fail) {
                if (! $this->toGregorian($value)) {
                    $fail('تاریخ مراجعه معتبر نیست.');
                }
            }],
            'form.doctor_id' => ['required', 'integer', Rule::in($doctorIds)],
            'form.service_type' => ['required', Rule::in(array_keys(self::SERVICE_TYPES))],
            'form.patient_name' => 'required|string|max:255',
            'form.amount' => 'required|integer|min:0|max:100000000000',
            'form.extra_amount' => 'required|integer|min:0|max:100000000000',
            'form.phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s()\-]{5,29}$/'],
            'form.payment_method' => ['required', Rule::in(array_keys(FinancePaymentMethod::options()))],
            'form.description' => 'nullable|string|max:2000',
        ], [], [
            'form.visit_date' => 'تاریخ مراجعه', 'form.doctor_id' => 'پزشک',
            'form.service_type' => 'نوع خدمت', 'form.patient_name' => 'نام مراجعه‌کننده',
            'form.amount' => 'مبلغ', 'form.extra_amount' => 'مبلغ اضافه',
            'form.phone' => 'شماره تماس', 'form.payment_method' => 'نحوه پرداخت', 'form.description' => 'توضیحات',
        ])['form'];
        $validated['visit_date'] = $this->toGregorian($validated['visit_date']);

        DB::transaction(function () use ($validated, $patient) {
            $patient ??= $this->createPatient();
            $validated['user_id'] = $patient->id;
            if ($this->editingId) {
                FinanceWorksheetEntry::findOrFail($this->editingId)->update($validated);
            } else {
                FinanceWorksheetEntry::create($validated + ['created_by' => auth()->id()]);
            }
        });
        $this->filter = [
            'from' => $this->form['visit_date'], 'to' => $this->form['visit_date'],
            'doctor_id' => (string) $this->form['doctor_id'],
        ];
        $this->cancel();
        $this->dispatch('worksheet-modal-hide');
        $this->resetPage();
        $this->dispatch('showAlert', message: 'ردیف کاربرگ مالی ذخیره شد');
    }

    private function validateNewPatient(): void
    {
        $this->validate([
            'resolvedMobile' => ['required', 'digits:11', Rule::unique('users', 'mobile')],
            'profile.first_name' => 'required|string|max:100',
            'profile.last_name' => 'required|string|max:100',
            'profile.document_number' => 'nullable|string|max:100',
            'profile.national_code' => ['required', 'digits:10', new NationalCodeRule, Rule::unique('users', 'national_code')],
            'profile.birth_date' => ['required', function ($attribute, $value, $fail) {
                $date = $this->toGregorian($value);
                if (! $date || $date > now()->toDateString() || (int) substr($this->latinDigits($value), 0, 4) < 1300) {
                    $fail('تاریخ تولد شمسی معتبر و قبل از امروز وارد کنید.');
                }
            }],
            'profile.father_name' => 'required|string|max:100',
            'profile.marital_status' => ['required', Rule::in(array_keys(SpecificDayAppointmentRegistrationModal::MARITAL_STATUSES))],
            'profile.acquaintance' => ['required', Rule::in(SpecificDayAppointmentRegistrationModal::ACQUAINTANCE_OPTIONS)],
        ], [], [
            'resolvedMobile' => 'شماره همراه', 'profile.first_name' => 'نام', 'profile.last_name' => 'نام خانوادگی',
            'profile.document_number' => 'شماره پرونده', 'profile.national_code' => 'کد ملی',
            'profile.birth_date' => 'تاریخ تولد', 'profile.father_name' => 'نام پدر',
            'profile.marital_status' => 'وضعیت تأهل', 'profile.acquaintance' => 'نحوه آشنایی با مرکز',
        ]);
    }

    private function createPatient(): User
    {
        $patient = User::create(['mobile' => $this->resolvedMobile, 'password' => Str::random(40)]);
        foreach (['first_name', 'last_name', 'national_code', 'father_name', 'marital_status', 'acquaintance'] as $field) {
            $patient->{$field} = $this->profile[$field];
        }
        $birth = Verta::parse(str_replace('-', '/', $this->profile['birth_date']));
        $patient->birthday = json_encode(['year' => $birth->year, 'month' => $birth->month, 'day' => $birth->day]);
        if (filled($this->profile['document_number'] ?? '')) {
            $patient->document_number = $this->profile['document_number'];
        }

        return $patient;
    }

    public function delete(int $id): void
    {
        $this->authorizeFinance('finance.delete');
        FinanceWorksheetEntry::findOrFail($id)->delete();
        $this->resetPage();
        $this->dispatch('showAlert', message: 'ردیف کاربرگ مالی حذف شد');
    }

    public function render()
    {
        $this->authorizeFinance('finance');
        $query = FinanceWorksheetEntry::query();
        $filterErrors = [];
        foreach (['from' => '>=', 'to' => '<='] as $field => $operator) {
            if (filled($this->filter[$field] ?? null)) {
                $date = $this->toGregorian($this->filter[$field]);
                $date ? $query->whereDate('visit_date', $operator, $date) : $query->whereRaw('1 = 0');
                if (! $date) {
                    $filterErrors[] = 'تاریخ فیلتر معتبر نیست؛ تاریخ را به شکل ۱۴۰۵/۰۱/۰۱ وارد کنید.';
                }
            }
        }
        $from = $this->toGregorian($this->filter['from'] ?? '');
        $to = $this->toGregorian($this->filter['to'] ?? '');
        if ($from && $to && $from > $to) {
            $filterErrors[] = 'تاریخ شروع باید قبل از تاریخ پایان باشد.';
        }
        $ranges = $this->dateRanges();
        $activeRange = null;
        foreach ($ranges as $key => $range) {
            if ($this->toGregorian($range['from']) === $from && $this->toGregorian($range['to']) === $to && ! $filterErrors) {
                $activeRange = $key;
                break;
            }
        }
        $singleDay = $from && $from === $to;
        $dateLabel = fn ($date) => Verta::instance(Carbon::parse($date))->format('j F Y');
        $periodLabel = match (true) {
            (bool) $filterErrors => 'بازهٔ دلخواه',
            (bool) $singleDay => Verta::instance(Carbon::parse($from))->format('l j F Y'),
            (bool) ($from && $to) => $dateLabel($from).' تا '.$dateLabel($to),
            (bool) $from => 'از '.$dateLabel($from),
            (bool) $to => 'تا '.$dateLabel($to),
            default => 'همه تاریخ‌ها',
        };
        $query->when($this->filter['doctor_id'] ?? '', fn ($q, $id) => $q->where('doctor_id', $id));
        $totals = (clone $query)->selectRaw('COALESCE(SUM(amount), 0) as amount, COALESCE(SUM(extra_amount), 0) as extra_amount')->first();

        return view('finance::livewire.financial-worksheet', [
            'entries' => $query->with('doctor')->orderByDesc('visit_date')->orderByDesc('id')->paginate(20),
            'totals' => $totals,
            'filterErrors' => array_unique($filterErrors),
            'dateRanges' => $ranges,
            'activeRange' => $activeRange,
            'singleDay' => $singleDay,
            'periodLabel' => $periodLabel,
            'options' => ['doctors' => User::doctors_query()?->get() ?? collect()],
            'methods' => FinancePaymentMethod::options(),
            'canCreate' => $this->can('finance.create'),
            'canEdit' => $this->can('finance.edit'),
            'canDelete' => $this->can('finance.delete'),
            'patientResults' => $this->patientResults(),
            'dayAppointments' => $this->showForm && $this->pickingAppointment ? $this->dayAppointments() : collect(),
            'serviceTypes' => self::SERVICE_TYPES,
        ]);
    }
}
