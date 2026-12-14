<div class="sar-root" dir="rtl">
<div wire:ignore.self class="modal fade" id="financialWorksheetModal" tabindex="-1"
    data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="worksheetModalTitle" aria-hidden="true">
    <div @class(['modal-dialog', 'modal-dialog-centered', 'modal-lg' => $pickingAppointment])>
        <form @if ($pickingAppointment) onsubmit="return false" @else wire:submit="{{ $step === 1 ? 'findPatient' : 'save' }}" @endif class="modal-content">
            <div class="sar-head">
                <div class="sar-head-top">
                    <div class="sar-heading">
                        <span class="sar-title" id="worksheetModalTitle">
                            @if ($editingId)
                                ویرایش ردیف کاربرگ مالی
                            @elseif ($pickingAppointment)
                                انتخاب نوبت روز
                            @else
                                ثبت ردیف کاربرگ مالی
                            @endif
                        </span>
                        <span class="sar-when">
                            @if ($pickingAppointment)
                                نوبت‌های {{ $form['visit_date'] ?? '' }} را انتخاب کنید یا با شماره همراه ادامه دهید
                            @else
                                {{ $form['visit_date'] ?? 'اطلاعات مراجع و کاربرگ را تکمیل کنید' }}
                            @endif
                        </span>
                    </div>
                    <button type="button" class="sar-close" data-bs-dismiss="modal" aria-label="بستن">×</button>
                </div>
                @unless ($pickingAppointment)
                <div class="sar-steps" aria-label="مراحل ثبت کاربرگ">
                    <span class="sar-step-dot active">۱</span><span class="sar-step-label {{ $step === 1 ? 'active' : '' }}">شماره همراه مراجع</span>
                    <span class="sar-step-line"></span>
                    <span class="sar-step-dot {{ $step > 1 ? 'active' : '' }}">۲</span><span class="sar-step-label {{ $step === 2 ? 'active' : '' }}">اطلاعات کاربرگ</span>
                </div>
                @endunless
            </div>
            @if ($showForm)
                    <div class="sar-body">
                        @if ($pickingAppointment)
                            <div class="sar-field" wire:key="worksheet-appointment-lookup">
                                <label for="worksheet-appointment-search" class="sar-label">جستجو در نوبت‌های روز</label>
                                <input id="worksheet-appointment-search" type="search" class="sar-input" autocomplete="off"
                                    wire:model.live.debounce.300ms="appointmentSearch" placeholder="نام، نام خانوادگی یا شماره همراه...">
                            </div>
                            <div class="worksheet-appointment-table-wrap" wire:loading.class="op-0-3" wire:target="appointmentSearch,selectAppointment">
                                <table class="worksheet-appointment-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">ساعت</th>
                                            <th scope="col">مراجع</th>
                                            <th scope="col">موبایل</th>
                                            <th scope="col">پزشک</th>
                                            <th scope="col">خدمت</th>
                                            <th scope="col" class="worksheet-appointment-action-col">انتخاب</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($dayAppointments as $appointment)
                                            @php
                                                $patient = $appointment->user;
                                                $patientName = trim((string) ($patient?->fullName ?? '')) ?: 'بدون نام';
                                                $time = $appointment->start_time
                                                    ?: ($appointment->date_visit ? verta($appointment->date_visit)->format('H:i') : '—');
                                            @endphp
                                            <tr wire:key="worksheet-appointment-{{ $appointment->id }}">
                                                <td data-label="ساعت"><bdi dir="ltr">{{ $time }}</bdi></td>
                                                <td data-label="مراجع"><strong>{{ $patientName }}</strong></td>
                                                <td data-label="موبایل"><span dir="ltr">{{ $patient?->mobile ?: '—' }}</span></td>
                                                <td data-label="پزشک">{{ trim((string) ($appointment->doctor?->fullName ?? '')) ?: '—' }}</td>
                                                <td data-label="خدمت">{{ $appointment->service?->title ?? '—' }}</td>
                                                <td data-label="انتخاب" class="worksheet-appointment-action-col">
                                                    <button type="button" class="sar-button sar-primary worksheet-appointment-pick"
                                                        wire:click="selectAppointment({{ $appointment->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="selectAppointment({{ $appointment->id }})">
                                                        انتخاب
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="worksheet-appointment-empty">
                                                    نوبتی با این جستجو پیدا نشد. می‌توانید با شماره همراه ادامه دهید.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @elseif ($step === 1)
                            <div class="sar-field" style="position:relative" wire:key="worksheet-patient-lookup">
                                <label for="worksheet-patient-search" class="sar-label">جستجوی مراجع با نام، نام خانوادگی یا شماره همراه</label>
                                <input id="worksheet-patient-search" type="search" class="sar-input" autocomplete="off"
                                    wire:model.live.debounce.300ms="patientSearch" placeholder="جستجوی مراجع...">
                                @if ($patientResults->isNotEmpty())
                                <div class="list-group shadow-sm" style="position:absolute;top:100%;inset-inline:0;z-index:20">
                                    @foreach ($patientResults as $result)
                                        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between gap-2"
                                            wire:key="worksheet-patient-{{ $result->id }}" wire:click="selectPatient({{ $result->id }})" wire:loading.attr="disabled">
                                            <span>{{ trim($result->fullName) ?: 'بدون نام' }}</span><span dir="ltr">{{ $result->mobile }}</span>
                                        </button>
                                    @endforeach
                                </div>
                                @elseif (mb_strlen(trim($patientSearch)) >= 2)
                                    <span class="sar-error" style="color:inherit;opacity:.7">مراجعی یافت نشد. برای ثبت مراجع جدید، شماره همراه را وارد کنید.</span>
                                @endif
                            </div>
                            <div class="sar-divider"></div>
                            <label class="sar-field" for="worksheet-mobile-input">
                                <span class="sar-label">ثبت کاربرگ با شماره همراه</span>
                                <input id="worksheet-mobile-input" type="tel" inputmode="numeric" dir="ltr" class="sar-input @error('mobileInput') is-invalid @enderror"
                                    wire:model="mobileInput" placeholder="09123456789" autocomplete="tel" maxlength="20">
                                @error('mobileInput') <span class="sar-error">{{ $message }}</span> @enderror
                            </label>
                        @else
                            @if ($patientId)
                                <div class="sar-user-card" wire:key="worksheet-existing-patient">
                                    <span class="sar-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                                    <div class="sar-user-data"><strong>{{ $form['patient_name'] }}</strong><span dir="ltr">{{ $resolvedMobile }}</span></div>
                                </div>
                            @else
                                <section class="sar-section" wire:key="worksheet-new-patient">
                                    <div class="sar-section-title"><strong>مشخصات کاربری</strong><span></span></div>
                                    @error('resolvedMobile') <div class="sar-notice sar-danger">{{ $message }} برای انتخاب مراجع موجود به مرحله قبل برگردید.</div> @enderror
                                    <div class="sar-grid">
                                        @foreach (['first_name' => 'نام', 'last_name' => 'نام خانوادگی', 'document_number' => 'شماره پرونده (اختیاری)', 'father_name' => 'نام پدر', 'national_code' => 'کد ملی'] as $field => $label)
                                            @if ($field === 'document_number')
                                                <label class="sar-field" for="worksheet-profile-mobile"><span class="sar-label">شماره موبایل</span><input id="worksheet-profile-mobile" type="text" class="sar-input" dir="ltr" value="{{ $resolvedMobile }}" disabled></label>
                                            @endif
                                            <label class="sar-field" for="worksheet-profile-{{ $field }}"><span class="sar-label">{{ $label }} @if ($field !== 'document_number') <span class="text-danger">*</span> @endif</span>
                                                <input id="worksheet-profile-{{ $field }}" type="text" class="sar-input @error('profile.'.$field) is-invalid @enderror"
                                                    wire:model="profile.{{ $field }}" maxlength="{{ $field === 'national_code' ? 10 : 100 }}"
                                                    @if ($field === 'national_code') inputmode="numeric" dir="ltr" @endif>
                                                @error('profile.'.$field) <span class="sar-error">{{ $message }}</span> @enderror
                                            </label>
                                        @endforeach
                                        <label class="sar-field" for="worksheet-birth"><span class="sar-label">تاریخ تولد (شمسی) <span class="text-danger">*</span></span>
                                            <input id="worksheet-birth" type="text" class="sar-input" data-jdp data-jdp-only-date data-jdp-min-date="1300/01/01" data-jdp-max-date="today"
                                                wire:model.live.debounce.500ms="profile.birth_date" dir="ltr" placeholder="1370/05/21" autocomplete="off">
                                            @error('profile.birth_date') <span class="sar-error">{{ $message }}</span> @enderror
                                        </label>
                                        <label class="sar-field" for="worksheet-age"><span class="sar-label">سن</span>
                                            <input id="worksheet-age" type="text" class="sar-input" value="{{ $this->birthAge() !== null ? $this->birthAge().' سال' : '' }}" placeholder="محاسبه از تاریخ تولد" disabled>
                                        </label>
                                        <label class="sar-field" for="worksheet-marital"><span class="sar-label">وضعیت تأهل <span class="text-danger">*</span></span>
                                            <select id="worksheet-marital" class="sar-select" wire:model="profile.marital_status">
                                                <option value="">انتخاب کنید...</option>
                                                @foreach (\Modules\AppointmentUser\Livewire\Admin\AddAppointment\Modal\SpecificDayAppointmentRegistrationModal::MARITAL_STATUSES as $value => $label)
                                                    <option value="{{ $value }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('profile.marital_status') <span class="sar-error">{{ $message }}</span> @enderror
                                        </label>
                                        <label class="sar-field" for="worksheet-acquaintance"><span class="sar-label">نحوه آشنایی با مرکز <span class="text-danger">*</span></span>
                                            <select id="worksheet-acquaintance" class="sar-select" wire:model="profile.acquaintance">
                                                <option value="">انتخاب کنید...</option>
                                                @foreach (\Modules\AppointmentUser\Livewire\Admin\AddAppointment\Modal\SpecificDayAppointmentRegistrationModal::ACQUAINTANCE_OPTIONS as $label)
                                                    <option value="{{ $label }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('profile.acquaintance') <span class="sar-error">{{ $message }}</span> @enderror
                                        </label>
                                    </div>
                                </section>
                            @endif

                            <section class="sar-section">
                            <div class="sar-section-title"><strong>اطلاعات کاربرگ مالی</strong><span></span></div>
                            <div class="sar-grid">
                                <label class="sar-field" for="worksheet-date"><span class="sar-label">تاریخ مراجعه</span>
                                    <input id="worksheet-date" type="text" class="sar-input" data-jdp wire:model="form.visit_date" placeholder="1405/01/01" autocomplete="off">
                                    @error('form.visit_date') <span class="sar-error">{{ $message }}</span> @enderror
                                </label>
                                <div class="sar-field">
                                    <label class="sar-label mb-0" for="worksheet-doctor">پزشک</label>
                                    <div wire:ignore x-data="{
                                        init() {
                                            this.$nextTick(() => {
                                            if (!this.$el.isConnected) return;
                                            const doctor = $(this.$el.querySelector('select'));
                                            doctor.select2({
                                                dir: 'rtl',
                                                width: '100%',
                                                minimumResultsForSearch: 0,
                                                placeholder: 'انتخاب پزشک',
                                                dropdownParent: $(this.$el.closest('.modal')),
                                                language: { noResults: () => 'پزشکی یافت نشد' }
                                            });
                                            doctor.val(String(this.$wire.form.doctor_id || '')).trigger('change.select2');
                                            doctor.on('select2:opening.worksheetDoctor', () => {
                                                const modal = this.$el.closest('.modal');
                                                const body = this.$el.closest('.sar-body');
                                                const selection = this.$el.querySelector('.select2-selection');
                                                if (!body || !selection) return;
                                                const bodyBounds = body.getBoundingClientRect();
                                                const selectionBounds = selection.getBoundingClientRect();
                                                const topGap = Math.min(64, body.clientHeight * 0.15);
                                                const below = bodyBounds.bottom - selectionBounds.bottom;
                                                if (below < 220) {
                                                    body.scrollTop += selectionBounds.top - bodyBounds.top - topGap;
                                                }
                                                const bottom = Math.min(body.getBoundingClientRect().bottom, window.innerHeight - 12);
                                                const available = bottom - selection.getBoundingClientRect().bottom - 48;
                                                modal.style.setProperty('--worksheet-doctor-results-height', Math.max(40, Math.min(240, available)) + 'px');
                                            });
                                            doctor.on('change.worksheetDoctor', () => {
                                                this.$wire.set('form.doctor_id', doctor.val() || '');
                                            });
                                            this.$watch('$wire.form.doctor_id', (value) => {
                                                const selected = String(value || '');
                                                if ((doctor.val() || '') !== selected) {
                                                    doctor.val(selected).trigger('change.select2');
                                                }
                                            });
                                            });
                                        },
                                        destroy() {
                                            const doctor = $(this.$el.querySelector('select'));
                                            doctor.off('.worksheetDoctor');
                                            if (doctor.data('select2')) doctor.select2('destroy');
                                        }
                                    }">
                                        <select id="worksheet-doctor" class="sar-select" x-ref="doctor">
                                            <option value="">انتخاب پزشک</option>
                                            @foreach ($options['doctors'] as $doctor)
                                                <option value="{{ $doctor->id }}">{{ $doctor->fullName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('form.doctor_id') <span class="sar-error">{{ $message }}</span> @enderror
                                </div>
                                <label class="sar-field" for="worksheet-service"><span class="sar-label">نوع خدمت</span>
                                    <select id="worksheet-service" class="sar-select" wire:model="form.service_type">
                                        @foreach ($serviceTypes as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('form.service_type') <span class="sar-error">{{ $message }}</span> @enderror
                                </label>
                                @foreach (['amount' => 'مبلغ (تومان)', 'extra_amount' => 'مبلغ اضافه (تومان)'] as $field => $label)
                                    <label class="sar-field" for="worksheet-{{ $field }}"><span class="sar-label">{{ $label }}</span>
                                        <input id="worksheet-{{ $field }}" type="text" inputmode="numeric" dir="ltr" class="sar-input" autocomplete="off"
                                            placeholder="{{ $field === 'extra_amount' ? 'اختیاری' : 'مثلاً 500,000' }}"
                                            x-data="{
                                                format(el, value = el.value) {
                                                    const toLatin = (text) => text
                                                        .replace(/[۰-۹]/g, digit => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit))
                                                        .replace(/[٠-٩]/g, digit => '٠١٢٣٤٥٦٧٨٩'.indexOf(digit));
                                                    const digitsBefore = toLatin(el.value.slice(0, el.selectionStart ?? el.value.length)).replace(/\D/g, '').length;
                                                    const digits = toLatin(String(value)).replace(/\D/g, '').replace(/^0+(?=\d)/, '');
                                                    const formatted = digits.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                                                    if (el.value === formatted) return;
                                                    el.value = formatted;
                                                    if (document.activeElement === el) {
                                                        let position = 0, seen = 0;
                                                        while (position < formatted.length && seen < digitsBefore) {
                                                            if (formatted[position] !== ',') seen++;
                                                            position++;
                                                        }
                                                        el.setSelectionRange(position, position);
                                                    }
                                                }
                                            }"
                                            x-effect="format($el, $wire.form.{{ $field }} ?? '')"
                                            x-on:input.capture="format($el)"
                                            wire:model="form.{{ $field }}">
                                        @error('form.'.$field) <span class="sar-error">{{ $message }}</span> @enderror
                                    </label>
                                @endforeach
                                <label class="sar-field" for="worksheet-method"><span class="sar-label">نحوه پرداخت</span>
                                    <select id="worksheet-method" class="sar-select" wire:model="form.payment_method">
                                        @foreach ($methods as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('form.payment_method') <span class="sar-error">{{ $message }}</span> @enderror
                                </label>
                                <label class="sar-field sar-span-2" for="worksheet-description"><span class="sar-label">توضیحات</span>
                                    <textarea id="worksheet-description" class="sar-textarea" rows="2" maxlength="2000" wire:model="form.description"></textarea>
                                    @error('form.description') <span class="sar-error">{{ $message }}</span> @enderror
                                </label>
                            </div>
                            </section>
                        @endif
                    </div>
                    <div class="sar-foot">
                        @if ($pickingAppointment)
                            <div class="sar-foot-actions">
                                <button type="button" class="sar-button sar-secondary" wire:click="continueWithoutAppointment" wire:loading.attr="disabled">
                                    ثبت با شماره همراه
                                </button>
                                <button type="button" class="sar-button sar-secondary" data-bs-dismiss="modal">بی‌خیال</button>
                            </div>
                        @else
                            @if ($step === 2)
                                <button type="button" class="sar-button sar-secondary sar-back" wire:click="previousStep" wire:loading.attr="disabled"><i class="fa fa-angle-right" aria-hidden="true"></i><span>مرحله قبل</span></button>
                            @endif
                            <div class="sar-foot-actions">
                            <button type="submit" class="sar-button sar-primary" wire:loading.attr="disabled">
                                {{ $step === 1 ? 'ادامه' : 'ذخیره ردیف' }}
                                <span wire:loading wire:target="findPatient,save" class="spinner-border spinner-border-sm sar-loading" aria-hidden="true"></span>
                            </button>
                            <button type="button" class="sar-button sar-secondary" data-bs-dismiss="modal">بی‌خیال</button>
                            </div>
                        @endif
                    </div>
            @endif
        </form>
    </div>
</div>
</div>

@once
    @push('styles')
        <link href="{{ admin_asset('css/specific-day-appointment.css') }}" rel="stylesheet">
        <style>
            #financialWorksheetModal .select2-container { width: 100% !important; }
            #financialWorksheetModal .select2-selection--single { min-height: 43px; border: 1px solid #e0e3e8; border-radius: 11px; background: #fbfbfc; }
            #financialWorksheetModal .select2-selection__rendered { line-height: 41px; padding-inline: 14px 28px; font-size: 14px; color: #14171c; }
            #financialWorksheetModal .select2-selection__arrow { height: 41px; }
            #financialWorksheetModal .select2-results > .select2-results__options {
                max-height: var(--worksheet-doctor-results-height, 240px);
                overflow-y: auto;
                overscroll-behavior: contain;
            }
            #financialWorksheetModal .select2-container--focus .select2-selection--single,
            #financialWorksheetModal .select2-container--open .select2-selection--single { border-color: #0d9488; background: #fff; box-shadow: 0 0 0 2px rgba(13,148,136,.1); }
            #financialWorksheetModal .worksheet-appointment-table-wrap { margin-top: 12px; max-height: min(52vh, 420px); overflow-x: hidden; overflow-y: auto; border: 1px solid #e6e9ef; border-radius: 12px; }
            #financialWorksheetModal .worksheet-appointment-table { width: 100%; table-layout: fixed; border-collapse: collapse; text-align: right; font-size: 13px; }
            #financialWorksheetModal .worksheet-appointment-table td, #financialWorksheetModal .worksheet-appointment-table th { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            #financialWorksheetModal .worksheet-appointment-table th { position: sticky; top: 0; z-index: 1; padding: 10px 12px; background: #f7f9fc; border-bottom: 1px solid #e9edf2; color: #6c7a8a; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
            #financialWorksheetModal .worksheet-appointment-table td { padding: 12px; border-bottom: 1px solid #edf0f4; vertical-align: middle; }
            #financialWorksheetModal .worksheet-appointment-table tbody tr:last-child td { border-bottom: 0; }
            #financialWorksheetModal .worksheet-appointment-table tbody tr:hover { background: #f6fafc; }
            #financialWorksheetModal .worksheet-appointment-action-col { width: 96px; text-align: center; white-space: nowrap; }
            #financialWorksheetModal .worksheet-appointment-pick { padding: 7px 12px; font-size: 12px; min-height: 0; }
            #financialWorksheetModal .worksheet-appointment-empty { padding: 28px 16px !important; text-align: center; color: #8492a1; }
            @media (max-width: 575px) {
                #financialWorksheetModal .select2-selection--single { min-height: 46px; }
                #financialWorksheetModal .select2-selection__rendered { line-height: 44px; font-size: 16px; }
                #financialWorksheetModal .select2-selection__arrow { height: 44px; }
                #financialWorksheetModal .worksheet-appointment-table, #financialWorksheetModal .worksheet-appointment-table tbody { display: block; width: 100%; }
                #financialWorksheetModal .worksheet-appointment-table thead { display: none; }
                #financialWorksheetModal .worksheet-appointment-table tbody tr { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; padding: 14px; border-bottom: 1px solid #edf0f4; }
                #financialWorksheetModal .worksheet-appointment-table td { display: flex; flex-direction: column; gap: 4px; padding: 0; border: 0; }
                #financialWorksheetModal .worksheet-appointment-table td::before { content: attr(data-label); color: #95a0ad; font-size: 10px; }
                #financialWorksheetModal .worksheet-appointment-action-col { grid-column: 1 / -1; align-items: stretch; }
                #financialWorksheetModal .worksheet-appointment-action-col::before { display: none; }
                #financialWorksheetModal .worksheet-appointment-pick { width: 100%; }
            }
        </style>
    @endpush
    @push('scripts')
        <script src="{{ admin_asset('plugins/select2/select2.full.min.js') }}"></script>
    @endpush
@endonce

@script
<script>
    const modalEl = document.getElementById('financialWorksheetModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    $wire.on('worksheet-modal-show', () => modal.show());
    $wire.on('worksheet-modal-hide', () => modal.hide());
    modalEl.addEventListener('shown.bs.modal', () => {
        modalEl.querySelector('input:not([disabled])')?.focus();
    });
    modalEl.addEventListener('hidden.bs.modal', () => $wire.cancel());
</script>
@endscript
