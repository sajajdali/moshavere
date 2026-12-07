<div class="pf-page" x-data="{ tab: (location.hash || '#{{ $appointmentUserId ? 'media' : 'appointments' }}').replace('#', '') }"
    x-init="if (!['appointments','feedbacks','payments','finance','notes','media'].includes(tab)) tab = 'appointments'">
    @php
        $patientName = trim((string) $user->fullName) !== '' ? $user->fullName : $user->mobile;
        $initial = mb_substr(trim((string) $patientName), 0, 1);
        $patientFile = \Modules\User\Support\PatientProfile::load($user);
        $patientAge = \Modules\User\Support\PatientProfile::age((string) $patientFile['birth_date']);
        $maritalLabel = \Modules\User\Support\PatientProfile::MARITAL_STATUSES[$patientFile['marital_status']] ?? $patientFile['marital_status'];
        $feedbackCount = $answeredForms->count() + $legacyFeedbacks->count();
        $allFeedbacks = $answeredForms->map(fn ($item) => $item + ['title' => $item['form']])
            ->concat($legacyFeedbacks->map(fn ($item) => $item + ['title' => 'نظرسنجی پس از ویزیت']))
            ->sortByDesc('answered_at')->values();
    @endphp

    @once
        @push('styles')
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
            <style>
                .pf-page { --pf-border: #e6e9ef; --pf-muted: #6b7a8c; --pf-soft: #f4f7fb; --pf-accent: #2f80c9; }
                .pf-card { background: #fff; border: 1px solid var(--pf-border); border-radius: 14px; box-shadow: 0 1px 3px rgba(16, 24, 40, .05); margin-bottom: 20px; }
                .pf-hero { padding: 22px 24px; }
                .pf-hero-top { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
                .pf-avatar { flex: 0 0 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #2f80c9, #5ab0e8); color: #fff;
                    display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: 700; }
                .pf-hero-main { flex: 1; min-width: 220px; }
                .pf-name { font-size: 20px; font-weight: 700; margin: 0 0 4px; color: inherit; }
                .pf-sub { color: var(--pf-muted); font-size: 13px; }
                .pf-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
                .pf-chip { display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; font-size: 13px; border-radius: 8px;
                    background: var(--pf-soft); border: 1px solid var(--pf-border); }
                .pf-chip i { color: var(--pf-muted); }
                .pf-chip .pf-chip-label { color: var(--pf-muted); }
                .pf-chip.is-empty { opacity: .6; }
                .pf-ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
                .pf-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px dashed var(--pf-border); }
                .pf-stat { display: flex; align-items: center; gap: 12px; }
                .pf-stat-icon { flex: 0 0 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; }
                .pf-stat-icon.blue { background: #e3f0fb; color: #2f80c9; }
                .pf-stat-icon.amber { background: #fdf0d3; color: #c98a0c; }
                .pf-stat-icon.green { background: #dcf3e6; color: #1f9d55; }
                .pf-stat-value { font-size: 20px; font-weight: 700; line-height: 1.2; }
                .pf-stat-label { font-size: 12px; color: var(--pf-muted); }
                .pf-form { margin-top: 22px; padding-top: 22px; border-top: 1px dashed var(--pf-border); }
                .pf-form-section { background: var(--pf-soft); border: 1px solid var(--pf-border); border-radius: 12px; padding: 16px 18px 18px; margin-bottom: 14px; }
                .pf-form-section-title { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px; margin-bottom: 14px; color: var(--pf-accent); }
                .pf-form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
                .pf-media-card { min-width: 0; overflow-wrap: anywhere; }
                .pf-media-group-title { padding-bottom: 12px; margin-bottom: 18px; border-bottom: 2px solid var(--pf-accent); }
                .pf-media-description { white-space: pre-line; overflow-wrap: anywhere; }
                .pf-upload-previews { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }
                .pf-upload-preview { min-width: 0; padding: 10px; border: 1px solid var(--pf-border); border-radius: 10px; background: #fff; overflow-wrap: anywhere; }
                .pf-upload-preview img { width: 100%; height: 130px; object-fit: contain; }
                .patient-media-lightbox .fancybox-caption__body { overflow-wrap: anywhere; }
                #media-appointment-wrap { width: 100%; min-width: 0; }
                #media-appointment-wrap > .select2-container { display: block; width: 100% !important; max-width: 100%; }
                #media-appointment-wrap .select2-selection { width: 100%; }
                .pf-input .input-group-text { background: #fff; color: var(--pf-muted); border-color: var(--pf-border); }
                .pf-input .form-control { border-color: var(--pf-border); }
                .pf-input:focus-within .input-group-text, .pf-input:focus-within .form-control { border-color: var(--pf-accent); }
                .pf-input.is-invalid .input-group-text, .pf-input.is-invalid .form-control { border-color: #dc3545; }
                .pf-form-actions { display: flex; gap: 8px; margin-top: 18px; }
                .pf-tabs-nav { display: flex; align-items: center; gap: 4px; padding: 0 8px; border-bottom: 1px solid var(--pf-border); }
                .pf-tabs { display: flex; flex: 1; min-width: 0; gap: 4px; padding: 8px 4px 0; overflow-x: auto; overflow-y: hidden;
                    -webkit-overflow-scrolling: touch; scrollbar-width: thin; scrollbar-color: #9aafc4 var(--pf-soft); }
                .pf-tabs::-webkit-scrollbar { height: 7px; }
                .pf-tabs::-webkit-scrollbar-track { background: var(--pf-soft); }
                .pf-tabs::-webkit-scrollbar-thumb { background: #9aafc4; border-radius: 8px; }
                .pf-tabs-scroll { display: flex; align-items: center; justify-content: center; flex: 0 0 34px; width: 34px; height: 36px;
                    border: 1px solid var(--pf-border); border-radius: 8px; background: var(--pf-soft); color: var(--pf-accent); cursor: pointer; }
                .pf-tabs-scroll:hover { background: #e3f0fb; }
                .pf-tabs-scroll i { transform: rotate(180deg); }
                .pf-tabs-scroll:focus-visible { outline: 2px solid var(--pf-accent); outline-offset: 2px; }
                .pf-tab { display: inline-flex; align-items: center; gap: 8px; padding: 12px 16px; border: 0; background: none; color: var(--pf-muted);
                    font-weight: 600; font-size: 14px; white-space: nowrap; border-bottom: 3px solid transparent; margin-bottom: -1px; cursor: pointer; }
                .pf-tab:hover { color: var(--pf-accent); }
                .pf-tab.is-active { color: var(--pf-accent); border-bottom-color: var(--pf-accent); }
                .pf-tab-count { font-size: 11px; font-weight: 700; padding: 1px 8px; border-radius: 20px; background: var(--pf-soft); color: var(--pf-muted); }
                .pf-tab.is-active .pf-tab-count { background: #e3f0fb; color: var(--pf-accent); }
                .pf-panel { padding: 20px 22px; }
                .pf-table th { font-size: 12px; font-weight: 600; color: var(--pf-muted); background: var(--pf-soft); white-space: nowrap; }
                .pf-table td { vertical-align: middle; font-size: 13.5px; }
                .pf-table .pf-id { color: var(--pf-muted); font-size: 12px; }
                .pf-empty { text-align: center; padding: 40px 10px; color: var(--pf-muted); }
                .pf-empty i { font-size: 34px; opacity: .5; display: block; margin-bottom: 10px; }
                .pf-feedback { border: 1px solid var(--pf-border); border-radius: 12px; margin-bottom: 10px; background: #fff; }
                .pf-feedback > summary { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 14px 16px; cursor: pointer; list-style: none; }
                .pf-feedback > summary::-webkit-details-marker { display: none; }
                .pf-feedback[open] > summary { border-bottom: 1px solid var(--pf-border); background: var(--pf-soft); border-radius: 12px 12px 0 0; }
                .pf-feedback-body { padding: 14px 16px; display: grid; gap: 12px; }
                .pf-qa-q { font-size: 12px; color: var(--pf-muted); margin-bottom: 2px; }
                .pf-qa-a { font-weight: 600; }
                .pf-note { display: flex; gap: 12px; align-items: flex-start; justify-content: space-between; padding: 14px 16px; border: 1px solid var(--pf-border);
                    border-radius: 12px; margin-bottom: 10px; background: #fffdf5; }
                .pf-note-date { font-size: 12px; color: var(--pf-muted); margin-top: 6px; }
                .pf-soon { text-align: center; padding: 48px 10px; color: var(--pf-muted); }
                .pf-soon i { font-size: 38px; opacity: .45; display: block; margin-bottom: 12px; }
                .dark-mode .pf-page { --pf-border: #2f3f55; --pf-muted: #a9b6c6; --pf-soft: #1f2a3a; }
                .dark-mode .pf-card, .dark-mode .pf-feedback { background: #17202e; }
                .dark-mode .pf-input .input-group-text { background: #1f2a3a; }
                .dark-mode .pf-note { background: #2e2818; }
                @media (max-width: 640px) { .pf-stats { grid-template-columns: 1fr; } .pf-hero { padding: 18px 16px; } }
            </style>
        @endpush
    @endonce

    <div class="page-header">
        <div>
            <h1 class="page-title">پرونده مراجع</h1>
        </div>
        <div class="ms-auto pageheader-btn d-flex gap-2">
            <a href="{{ route('admin.user.report', $user) }}" class="btn btn-secondary">
                <i class="fa fa-bar-chart me-1" aria-hidden="true"></i> گزارش جامع کاربر
            </a>
        </div>
    </div>

    @include('admin::layouts.components.alert')

    {{-- patient header --}}
    <div class="pf-card pf-hero">
        <div class="pf-hero-top">
            <div class="pf-avatar" aria-hidden="true">{{ $initial }}</div>
            <div class="pf-hero-main">
                <h2 class="pf-name">{{ $patientName }}</h2>
                <div class="pf-sub">
                    @if (filled($user->document_number))
                        شماره پرونده {{ $user->document_number }}
                    @else
                        شماره پرونده ثبت نشده
                    @endif
                </div>
            </div>
            @can('update', $user)
                @if (!$editingProfile)
                    <button type="button" class="btn btn-primary" wire:click="editProfile">
                        <i class="fa fa-pencil me-1" aria-hidden="true"></i> ویرایش اطلاعات
                    </button>
                @endif
            @endcan
        </div>

        @if ($editingProfile)
            <form class="pf-form" wire:submit.prevent="saveProfile">
                @foreach ([
                    ['اطلاعات هویتی', 'fa-id-card-o', [
                        ['first_name', 'نام', 'text', 'fa-user-o', null, false],
                        ['last_name', 'نام خانوادگی', 'text', 'fa-user-o', null, false],
                        ['national_code', 'کد ملی', 'text', 'fa-id-card-o', 'ده رقم، بدون فاصله', false],
                    ]],
                    ['اطلاعات تماس', 'fa-phone', [
                        ['mobile', 'موبایل', 'tel', 'fa-mobile', 'مثال: 09123456789', true],
                        ['email', 'ایمیل', 'email', 'fa-envelope-o', 'اختیاری', false],
                    ]],
                    ['اطلاعات پرونده', 'fa-folder-open-o', [
                        ['document_number', 'شماره پرونده', 'text', 'fa-hashtag', 'اختیاری', false],
                    ]],
                ] as [$groupTitle, $groupIcon, $groupFields])
                    <div class="pf-form-section">
                        <div class="pf-form-section-title"><i class="fa {{ $groupIcon }}" aria-hidden="true"></i>{{ $groupTitle }}</div>
                        <div class="pf-form-grid">
                            @foreach ($groupFields as [$field, $label, $type, $icon, $hint, $required])
                                <div>
                                    <label class="form-label" for="profile-{{ $field }}">{{ $label }}@if ($required)<span class="text-danger"> *</span>@endif</label>
                                    <div class="input-group pf-input @error('profile.' . $field) is-invalid @enderror">
                                        <span class="input-group-text"><i class="fa {{ $icon }}" aria-hidden="true"></i></span>
                                        <input id="profile-{{ $field }}" type="{{ $type }}" wire:model="profile.{{ $field }}"
                                            class="form-control @error('profile.' . $field) is-invalid @enderror"
                                            @if (in_array($field, ['mobile', 'national_code', 'email'])) dir="ltr" style="text-align: left" @endif
                                            @if ($hint) placeholder="{{ $hint }}" @endif>
                                    </div>
                                    @error('profile.' . $field)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div class="pf-form-section">
                    <div class="pf-form-section-title"><i class="fa fa-address-book-o" aria-hidden="true"></i>اطلاعات تکمیلی مراجع</div>
                    <div class="pf-form-grid">
                        <div>
                            <label class="form-label" for="profile-father_name">نام پدر</label>
                            <div class="input-group pf-input @error('profile.father_name') is-invalid @enderror">
                                <span class="input-group-text"><i class="fa fa-male" aria-hidden="true"></i></span>
                                <input id="profile-father_name" type="text" wire:model="profile.father_name"
                                    class="form-control @error('profile.father_name') is-invalid @enderror" placeholder="اختیاری">
                            </div>
                            @error('profile.father_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="profile-birth_date">تاریخ تولد (شمسی)
                                @if ($this->profileAge() !== null)<span class="badge bg-success ms-1">{{ $this->profileAge() }} سال</span>@endif
                            </label>
                            <div class="input-group pf-input @error('profile.birth_date') is-invalid @enderror">
                                <span class="input-group-text"><i class="fa fa-birthday-cake" aria-hidden="true"></i></span>
                                <input id="profile-birth_date" type="text" wire:model.live.debounce.500ms="profile.birth_date"
                                    data-jdp data-jdp-only-date data-jdp-min-date="1300/01/01" data-jdp-max-date="today"
                                    inputmode="numeric" maxlength="10" autocomplete="off" dir="ltr" style="text-align: left" placeholder="1370/05/21"
                                    class="form-control @error('profile.birth_date') is-invalid @enderror">
                            </div>
                            @error('profile.birth_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="profile-marital_status">وضعیت تأهل</label>
                            <div class="input-group pf-input @error('profile.marital_status') is-invalid @enderror">
                                <span class="input-group-text"><i class="fa fa-heart-o" aria-hidden="true"></i></span>
                                <select id="profile-marital_status" wire:model="profile.marital_status" class="form-select @error('profile.marital_status') is-invalid @enderror">
                                    <option value="">انتخاب نشده</option>
                                    @foreach (\Modules\User\Support\PatientProfile::MARITAL_STATUSES as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('profile.marital_status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="profile-acquaintance">نحوه آشنایی با مرکز</label>
                            <div class="input-group pf-input @error('profile.acquaintance') is-invalid @enderror">
                                <span class="input-group-text"><i class="fa fa-bullhorn" aria-hidden="true"></i></span>
                                <select id="profile-acquaintance" wire:model="profile.acquaintance" class="form-select @error('profile.acquaintance') is-invalid @enderror">
                                    <option value="">انتخاب نشده</option>
                                    @foreach (\Modules\User\Support\PatientProfile::ACQUAINTANCE_OPTIONS as $label)
                                        <option value="{{ $label }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('profile.acquaintance')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="pf-form-actions">
                    <button type="submit" class="btn btn-success" wire:loading.attr="disabled" wire:target="saveProfile">
                        <span wire:loading.remove wire:target="saveProfile"><i class="fa fa-check me-1" aria-hidden="true"></i> ذخیره تغییرات</span>
                        <span wire:loading wire:target="saveProfile"><span class="spinner-border spinner-border-sm me-1" role="status"></span> در حال ذخیره...</span>
                    </button>
                    <button type="button" class="btn btn-light" wire:click="cancelEditProfile">انصراف</button>
                </div>
            </form>
        @else
            <div class="pf-chips">
                @foreach ([
                    ['fa-mobile', 'موبایل', $user->mobile, true],
                    ['fa-id-card-o', 'کد ملی', $user->national_code, true],
                    ['fa-envelope-o', 'ایمیل', $user->email, true],
                    ['fa-male', 'نام پدر', $patientFile['father_name'], false],
                    ['fa-birthday-cake', 'تاریخ تولد', filled($patientFile['birth_date']) ? $patientFile['birth_date'] . ($patientAge !== null ? ' (' . $patientAge . ' سال)' : '') : null, false],
                    ['fa-heart-o', 'وضعیت تأهل', $maritalLabel, false],
                    ['fa-bullhorn', 'نحوه آشنایی', $patientFile['acquaintance'], false],
                ] as [$icon, $label, $value, $ltr])
                    <span class="pf-chip {{ filled($value) ? '' : 'is-empty' }}">
                        <i class="fa {{ $icon }}" aria-hidden="true"></i>
                        <span class="pf-chip-label">{{ $label }}:</span>
                        <strong @class(['pf-ltr' => $ltr && filled($value)])>{{ filled($value) ? $value : 'ثبت نشده' }}</strong>
                    </span>
                @endforeach
            </div>
        @endif

        <div class="pf-stats">
            <div class="pf-stat">
                <span class="pf-stat-icon blue"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></span>
                <div>
                    <div class="pf-stat-value">{{ number_format($appointmentCount) }}</div>
                    <div class="pf-stat-label">تعداد نوبت ها</div>
                </div>
            </div>
            <div class="pf-stat">
                <span class="pf-stat-icon amber"><i class="fa fa-star-o" aria-hidden="true"></i></span>
                <div>
                    <div class="pf-stat-value">{{ number_format($feedbackCount) }}</div>
                    <div class="pf-stat-label">نظرسنجی های انجام شده</div>
                </div>
            </div>
            <div class="pf-stat">
                <span class="pf-stat-icon green"><i class="fa fa-credit-card" aria-hidden="true"></i></span>
                <div>
                    <div class="pf-stat-value">{{ \App\Support\Toman::format($paidTotal) }} تومان</div>
                    <div class="pf-stat-label">مجموع پرداخت های موفق</div>
                </div>
            </div>
        </div>
    </div>

    {{-- tabs --}}
    <div class="pf-card">
        <div class="pf-tabs-nav" dir="rtl" x-data="{ tabsOverflow: false }"
            x-init="$nextTick(() => tabsOverflow = $refs.patientTabs.scrollWidth > $refs.patientTabs.clientWidth)"
            @resize.window.debounce.150ms="tabsOverflow = $refs.patientTabs.scrollWidth > $refs.patientTabs.clientWidth">
            <button type="button" class="pf-tabs-scroll" x-show="tabsOverflow" x-cloak aria-label="پیمایش تب‌ها به راست"
                @click="$refs.patientTabs.scrollBy({ left: 240, behavior: 'smooth' })">
                <i class="fa fa-angle-left" aria-hidden="true"></i>
            </button>
        <div class="pf-tabs" role="tablist" x-ref="patientTabs"
            @wheel="if (!$event.ctrlKey && !$event.shiftKey && Math.abs($event.deltaY) > Math.abs($event.deltaX) && $el.scrollWidth > $el.clientWidth) {
                const previous = $el.scrollLeft;
                const delta = $event.deltaY * ($event.deltaMode === 1 ? 32 : ($event.deltaMode === 2 ? $el.clientWidth : 1));
                $el.scrollLeft -= delta;
                if ($el.scrollLeft !== previous) $event.preventDefault();
            }">
            <button type="button" class="pf-tab" :class="{ 'is-active': tab === 'appointments' }"
                @click="tab = 'appointments'; location.hash = 'appointments'">
                <i class="fa fa-bookmark" aria-hidden="true"></i> نوبت ها
                <span class="pf-tab-count">{{ number_format($appointmentCount) }}</span>
            </button>
            <button type="button" class="pf-tab" :class="{ 'is-active': tab === 'feedbacks' }"
                @click="tab = 'feedbacks'; location.hash = 'feedbacks'">
                <i class="fa fa-star-o" aria-hidden="true"></i> نظرسنجی ها
                <span class="pf-tab-count">{{ number_format($feedbackCount) }}</span>
            </button>
            <button type="button" class="pf-tab" :class="{ 'is-active': tab === 'payments' }"
                @click="tab = 'payments'; location.hash = 'payments'">
                <i class="fa fa-credit-card" aria-hidden="true"></i> پرداخت ها
                <span class="pf-tab-count">{{ number_format($payments->total()) }}</span>
            </button>
            <button type="button" class="pf-tab" :class="{ 'is-active': tab === 'finance' }"
                @click="tab = 'finance'; location.hash = 'finance'">
                <i class="fa fa-line-chart" aria-hidden="true"></i> گزارش های مالی
            </button>
            <button type="button" class="pf-tab" :class="{ 'is-active': tab === 'notes' }"
                @click="tab = 'notes'; location.hash = 'notes'">
                <i class="fa fa-comment-o" aria-hidden="true"></i> یادداشت ها
                <span class="pf-tab-count">{{ number_format($notes->count()) }}</span>
            </button>
            <button type="button" class="pf-tab" :class="{ 'is-active': tab === 'media' }"
                @click="tab = 'media'; location.hash = 'media'">
                <i class="fa fa-picture-o" aria-hidden="true"></i> تصاویر پرونده
                <span class="pf-tab-count">{{ number_format($patientMedia->total()) }}</span>
            </button>
        </div>
            <button type="button" class="pf-tabs-scroll" x-show="tabsOverflow" x-cloak aria-label="پیمایش تب‌ها به چپ"
                @click="$refs.patientTabs.scrollBy({ left: -240, behavior: 'smooth' })">
                <i class="fa fa-angle-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="pf-panel" x-show="tab === 'media'" x-cloak>
            @can('update', $user)
                <form x-data="patientMediaUpload()" @submit.prevent="saveImages()"
                    @patient-media-saved.window="clearSelection()"
                    class="pf-form-section" enctype="multipart/form-data" :aria-busy="busy">
                    <div class="pf-form-section-title">افزودن تصاویر به پرونده بیمار</div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="patient-images">تصاویر (حداکثر ۱۰ فایل، هر فایل ۱۰ مگابایت)</label>
                            <input id="patient-images" type="file" x-ref="filesInput" @change="selectFiles($event)" :disabled="busy"
                                wire:ignore accept="image/jpeg,image/png,image/webp" multiple class="form-control">
                            <small class="text-muted">فرمت‌های مجاز: JPG، PNG و WebP. تصاویر بزرگ‌تر از ۱ مگابایت پیش از آپلود فشرده می‌شوند.</small>
                            @error('images') <div class="text-danger">{{ $message }}</div> @enderror
                            @foreach ($errors->get('images.*') as $messages)
                                @foreach ($messages as $message) <div class="text-danger">{{ $message }}</div> @endforeach
                            @endforeach
                            <div wire:ignore class="mt-3">
                                <div x-show="busy" x-cloak role="status" aria-live="polite" class="mb-3">
                                    <i class="fa fa-circle-o-notch fa-spin me-1" aria-hidden="true"></i>
                                    <span x-show="preparing">در حال آماده‌سازی و فشرده‌سازی تصاویر… <span x-text="preparedCount + ' / ' + totalFiles"></span></span>
                                    <span x-show="uploading">در حال آپلود تصاویر… <span x-text="progress + '%'"></span></span>
                                    <span x-show="saving">در حال ذخیره تصاویر در پرونده…</span>
                                    <div x-show="uploading" class="progress mt-2" role="progressbar" aria-label="پیشرفت آپلود تصاویر" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" :style="{ width: progress + '%' }"></div>
                                    </div>
                                </div>
                                <div x-show="error" x-text="error" x-cloak role="alert" class="alert alert-danger"></div>
                                <div x-show="previews.length" x-cloak>
                                    <div class="fw-bold mb-2">پیش‌نمایش تصاویر انتخاب‌شده</div>
                                    <p x-show="ready" class="text-success">آپلود انجام شد. تصاویر را بررسی کنید و برای ثبت نهایی، «ذخیره تصاویر» را بزنید.</p>
                                    <div class="pf-upload-previews">
                                        <template x-for="(preview, index) in previews" :key="preview.url">
                                            <div class="pf-upload-preview">
                                                <a :href="preview.url" data-patient-media-gallery data-fancybox="patient-media-preview" data-type="image" :data-media-title="preview.name">
                                                    <img :src="preview.url" :alt="preview.name">
                                                </a>
                                                <div x-text="preview.name" class="mt-2"></div>
                                                <small class="pf-ltr" x-text="formatSize(preview.size)"></small>
                                                <small x-show="preview.size < preview.originalSize" class="text-success" style="display:block">فشرده‌شده از <bdi x-text="formatSize(preview.originalSize)"></bdi></small>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="media-title">عنوان (اختیاری)</label>
                            <input id="media-title" wire:model="mediaTitle" maxlength="255" class="form-control">
                            @error('mediaTitle') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label for="media-appointment">نوبت مرتبط (اختیاری)</label>
                            <div id="media-appointment-wrap" wire:ignore>
                                <select id="media-appointment" class="form-control form-select" style="width: 100%;">
                                    <option value="" @selected($appointmentUserId === null)>بدون نوبت مرتبط</option>
                                    @foreach ($mediaAppointments as $appointment)
                                        <option value="{{ $appointment->id }}" @selected($appointmentUserId === $appointment->id)>#{{ $appointment->id }} - {{ $appointment->service?->title ?? 'بخش' }} - {{ verta($appointment->date_visit)->format('Y/m/d') }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('appointmentUserId') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <label for="media-description" class="mt-3">توضیحات (اختیاری)</label>
                    <textarea id="media-description" wire:model="mediaDescription" maxlength="5000" rows="2" class="form-control"></textarea>
                    @error('mediaDescription') <div class="text-danger">{{ $message }}</div> @enderror
                    <button class="btn btn-success mt-3" type="submit" :disabled="busy || !ready">
                        <i x-show="saving" x-cloak class="fa fa-circle-o-notch fa-spin me-1" aria-hidden="true"></i>
                        ذخیره تصاویر
                    </button>
                </form>
            @endcan
            @forelse ($patientMediaGroups as $groupKey => $group)
                <section class="mb-4" wire:key="patient-gallery-{{ $groupKey }}">
                    <h3 class="pf-form-section-title pf-media-group-title">
                        @if ($group['appointment'])
                            <span>نوبت <bdi>#{{ $group['appointment']->id }}</bdi> - {{ $group['appointment']->service?->title ?? 'بخش حذف شده' }} - {{ verta($group['appointment']->date_visit)->format('Y/m/d') }}</span>
                        @else
                            <span>تصاویر عمومی پرونده (بدون نوبت مرتبط)</span>
                        @endif
                    </h3>
                    <div class="pf-form-grid">
                    @foreach ($group['images'] as $image)
                    <article class="pf-form-section pf-media-card" wire:key="patient-media-{{ $groupKey }}-{{ $image->id }}">
                        <a href="{{ route('admin.user.media.show', [$user, $image->id]) }}"
                            data-patient-media-gallery data-fancybox="patient-media-{{ $groupKey }}" data-type="image"
                            data-media-title="{{ $image->title ?: $image->original_name }}">
                            <img src="{{ route('admin.user.media.show', [$user, $image->id]) }}" alt="{{ $image->title ?: $image->original_name }}" loading="lazy" style="width:100%;height:180px;object-fit:contain">
                        </a>
                        <div class="mt-2 fw-bold">{{ $image->title ?: $image->original_name }}</div>
                        <div class="pf-media-description">{{ $image->description }}</div>
                        <div class="pf-sub mt-2">{{ verta($image->created_at)->format('Y/m/d ساعت H:i') }} · {{ $image->uploader?->full_name }}</div>
                        @can('update', $user)
                            <button type="button" class="btn btn-sm btn-outline-danger mt-2" wire:click="deleteMedia({{ $image->id }})"
                                wire:confirm="این تصویر از پرونده حذف شود؟" wire:loading.attr="disabled" wire:target="deleteMedia({{ $image->id }})">حذف تصویر</button>
                        @endcan
                    </article>
                    @endforeach
                    </div>
                </section>
            @empty
                <div class="pf-empty">هنوز تصویری در پرونده ثبت نشده است.</div>
            @endforelse
            <div class="mt-3 d-flex justify-content-center">{{ $patientMedia->links() }}</div>
        </div>

        {{-- appointments --}}
        <div class="pf-panel" x-show="tab === 'appointments'" wire:loading.class="op-0-3" wire:target="appointments_page">
            @if ($appointments->isEmpty())
                <div class="pf-empty"><i class="fa fa-calendar-o" aria-hidden="true"></i>برای این مراجع نوبتی ثبت نشده است</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover pf-table text-nowrap text-center mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>تاریخ</th>
                                <th>ساعت</th>
                                <th>پزشک</th>
                                <th>بخش</th>
                                <th>مطب</th>
                                <th>نوع</th>
                                <th>وضعیت</th>
                                <th>پرداخت</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appointments as $appointment)
                                <tr wire:key="appointment-{{ $appointment->id }}">
                                    <td class="pf-id">{{ $appointment->id }}</td>
                                    <td class="fw-semibold">{{ verta($appointment->date_visit)->format('Y/m/d') }}</td>
                                    <td dir="ltr">
                                        @if ($appointment->start_time)
                                            {{ substr($appointment->start_time, 0, 5) }}@if ($appointment->end_time) – {{ substr($appointment->end_time, 0, 5) }}@endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $appointment->doctor?->fullName ?: '-' }}</td>
                                    <td>{{ $appointment->service?->title ?? '-' }}</td>
                                    <td>{{ $appointment->place?->title ?? '-' }}</td>
                                    <td>
                                        {{ $appointment->kind->getName() }}
                                        @if ($appointment->isOnline() && $appointment->online->first())
                                            <a class="badge bg-warning text-dark ms-1"
                                                href="{{ route('admin.appointment_user.message.detail', ['onlineAppId' => $appointment->online->first()->id]) }}">چت</a>
                                        @endif
                                    </td>
                                    <td><span class="badge {{ $appointment->status->getBadgeColor() }}">{{ $appointment->status->getName() }}</span></td>
                                    <td>
                                        @if ($appointment->transaction)
                                            @if ($appointment->transaction->paid_by === \Modules\Transaction\Enum\TransactionPaidEnum::NO_NEED_TO_PAY)
                                                <span class="text-muted">بدون نیاز به پرداخت</span>
                                            @else
                                                <span class="badge {{ $appointment->transaction->status->badgeClass() }}">{{ $appointment->transaction->status->getName() }}</span>
                                                <span class="ms-1">{{ \App\Support\Toman::format(\App\Support\Toman::fromRials((int) $appointment->transaction->total_cost)) }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 d-flex justify-content-center">{{ $appointments->links() }}</div>
            @endif
        </div>

        {{-- feedbacks --}}
        <div class="pf-panel" x-show="tab === 'feedbacks'" x-cloak>
            @forelse ($allFeedbacks as $feedback)
                <details class="pf-feedback" wire:key="feedback-{{ $loop->index }}">
                    <summary>
                        <span class="fw-semibold"><i class="fa fa-star-o me-1 text-warning" aria-hidden="true"></i>{{ $feedback['title'] }}</span>
                        <span class="pf-sub">
                            نوبت <bdi>#{{ $feedback['appointment_id'] }}</bdi>
                            · <bdi>{{ verta($feedback['answered_at'])->format('Y/m/d H:i') }}</bdi>
                        </span>
                    </summary>
                    <div class="pf-feedback-body">
                        @foreach ($feedback['answers'] as $item)
                            <div>
                                <div class="pf-qa-q">{{ $item['question'] }}</div>
                                <div class="pf-qa-a">{{ filled($item['answer']) ? $item['answer'] : '-' }}</div>
                            </div>
                        @endforeach
                    </div>
                </details>
            @empty
                <div class="pf-empty"><i class="fa fa-star-o" aria-hidden="true"></i>این مراجع هنوز به نظرسنجی ای پاسخ نداده است</div>
            @endforelse
        </div>

        {{-- payments --}}
        <div class="pf-panel" x-show="tab === 'payments'" x-cloak wire:loading.class="op-0-3" wire:target="payments_page">
            @if ($payments->isEmpty())
                <div class="pf-empty"><i class="fa fa-credit-card" aria-hidden="true"></i>پرداختی برای این مراجع ثبت نشده است</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover pf-table text-nowrap text-center mb-0">
                        <thead>
                            <tr>
                                <th>تاریخ</th>
                                <th>کد تراکنش</th>
                                <th>مربوط به</th>
                                <th>روش پرداخت</th>
                                <th>مبلغ (تومان)</th>
                                <th>تخفیف (تومان)</th>
                                <th>مبلغ نهایی (تومان)</th>
                                <th>وضعیت</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr wire:key="payment-{{ $payment->id }}">
                                    <td>{{ verta($payment->listing_date)->format('Y/m/d') }}
                                        <span class="pf-id" dir="ltr">{{ verta($payment->listing_date)->format('H:i') }}</span></td>
                                    <td class="pf-id" dir="ltr">{{ $payment->transaction_code ?? '-' }}</td>
                                    <td>
                                        @if ($payment->transactionable instanceof \Modules\AppointmentUser\app\Models\AppointmentUser)
                                            نوبت <bdi>#{{ $payment->transactionable->id }}</bdi>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $payment->paid_by?->getName() ?: '-' }}</td>
                                    <td>{{ \App\Support\Toman::format(\App\Support\Toman::fromRials((int) $payment->cost)) }}</td>
                                    <td>{{ \App\Support\Toman::format(\App\Support\Toman::fromRials((int) $payment->discount_amount)) }}</td>
                                    <td class="fw-bold">{{ \App\Support\Toman::format(\App\Support\Toman::fromRials((int) $payment->total_cost)) }}</td>
                                    <td><span class="badge {{ $payment->status->badgeClass() }}">{{ $payment->status->getName() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 d-flex justify-content-center">{{ $payments->links() }}</div>
            @endif
        </div>

        {{-- financial management of the patient (Finance module): the whole page lives inside this tab --}}
        <div class="pf-panel" x-show="tab === 'finance'" x-cloak>
            @if ($finance)
                @livewire(\Modules\Finance\Livewire\PatientFinance::class, ['user' => $user, 'embedded' => true], key('patient-finance-' . $user->id))
            @else
                <div class="pf-soon">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                    برای مشاهدهٔ گزارش مالی مراجع به دسترسی «مدیریت مالی» نیاز دارید.
                </div>
            @endif
        </div>

        {{-- notes --}}
        <div class="pf-panel" x-show="tab === 'notes'" x-cloak>
            <div class="mb-4">
                <label class="form-label" for="validationTextarea">افزودن یادداشت</label>
                <textarea class="form-control @error('form.comment') is-invalid @enderror" rows="3" wire:model='form.comment'
                    id="validationTextarea" placeholder="متن یادداشت را وارد کنید"></textarea>
                @error('form.comment')
                    <div class="invalid-feedback d-block">وارد کردن متن الزامی میباشد!</div>
                @enderror
                <button wire:click='addComment' wire:target='addComment' wire:loading.class='btn-loading btn-gray'
                    class="btn btn-success mt-3"><i class="fa fa-plus me-1" aria-hidden="true"></i> افزودن یادداشت</button>
            </div>
            @forelse ($notes as $comment)
                <div class="pf-note">
                    <div>
                        <div style="white-space: pre-line">{{ trim($comment->body) }}</div>
                        <div class="pf-note-date"><i class="fa fa-clock-o me-1" aria-hidden="true"></i>{{ verta($comment->created_at)->format('Y/m/d ساعت H:i') }}@if ($comment->author)
                                · <i class="fa fa-user-o me-1" aria-hidden="true"></i>{{ $comment->author->fullName ?: $comment->author->mobile }}@endif</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger delete_confirm_alert" data-id="{{ $comment->id }}"
                        data-label="یادداشت"><i class="fa fa-trash" aria-hidden="true"></i></button>
                </div>
            @empty
                <div class="pf-empty"><i class="fa fa-comment-o" aria-hidden="true"></i>هنوز یادداشتی ثبت نشده است</div>
            @endforelse
        </div>
    </div>
</div>
@push('scripts')
    <script src="{{ admin_default_asset('plugins/compressorjs/compressor.min.js') }}"></script>
    <script src="{{ admin_default_asset('js/patient-media-upload.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
    <script src="{{ admin_asset('plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ admin_asset('plugins/sweet-alert/sweetalert.min.js') }}"></script>
    <script src="{{ admin_asset('plugins/sweet-alert/admin.sweetalert.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Delegation also covers images added or paginated by Livewire.
            $('body').off('click.patientMediaGallery', '[data-patient-media-gallery]')
                .on('click.patientMediaGallery', '[data-patient-media-gallery]', function(event) {
                event.preventDefault();
                event.stopPropagation();
                const gallery = $(this).attr('data-fancybox');
                const images = $('[data-patient-media-gallery]').filter(function() {
                    return $(this).attr('data-fancybox') === gallery;
                });
                $.fancybox.open(images, {
                    loop: true,
                    baseClass: 'patient-media-lightbox',
                    caption: function(instance, item) {
                        return $('<div>').text(item.opts.$orig.attr('data-media-title') || '').html();
                    },
                }, images.index(this));
            });
            const appointmentSelect = $('#media-appointment');
            if (appointmentSelect.length) {
                appointmentSelect.select2({
                    dir: 'rtl',
                    width: '100%',
                    placeholder: 'بدون نوبت مرتبط',
                    allowClear: true,
                    dropdownParent: $('#media-appointment-wrap'),
                }).on('change.patientMedia', function() {
                    const value = $(this).val();
                    @this.set('appointmentUserId', value ? Number(value) : null, false);
                });
                // Keep Select2 in sync with server-side changes to the selection.
                @this.$watch('appointmentUserId', value => {
                    appointmentSelect.val(value ?? '').trigger('change.select2');
                });
            }
            Livewire.on('showAlert', param => {
                showSwalSuccess(param.message)
            });
            Livewire.on('error', param => {
                showSwalError(param.message)
            });
        });
        (function initBirthDatePicker() {
            if (!window.jalaliDatepicker) { return setTimeout(initBirthDatePicker, 100); }
            jalaliDatepicker.startWatch({ zIndex: 99999, autoHide: true, hideAfterChange: true });
        })();
    </script>
@endpush
