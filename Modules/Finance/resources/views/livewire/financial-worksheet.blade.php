<div class="fin-page worksheet-page" dir="rtl">
    @include('finance::components.assets')
    @include('finance::components.worksheet-table-styles')
    <div class="page-header">
        <h1 class="page-title">کاربرگ مالی</h1>
        <div class="worksheet-header-actions">
            <button type="button" class="btn btn-outline-primary" wire:click="openExport" aria-expanded="{{ $showExport ? 'true' : 'false' }}" aria-controls="worksheet-export"><i class="fa fa-download" aria-hidden="true"></i> خروجی کاربرگ</button>
            @if ($canCreate)
                <button type="button" class="btn btn-primary" wire:click="create">افزودن ردیف</button>
            @endif
        </div>
    </div>
    @include('admin::layouts.components.alert')
    @include('finance::components.worksheet-filters')
    @include('finance::components.worksheet-export')

    @include('finance::components.worksheet-modal')

    <div class="worksheet-summary" aria-label="خلاصه مالی نتایج">
        <div class="worksheet-summary-item">
            <span>جمع مبلغ</span>
            <strong><bdi>{{ number_format($totals->amount) }}</bdi><small>تومان</small></strong>
        </div>
        <div class="worksheet-summary-item">
            <span>جمع مبلغ اضافه</span>
            <strong><bdi>{{ $totals->extra_amount ? number_format($totals->extra_amount) : '—' }}</bdi><small>تومان</small></strong>
        </div>
        <div class="worksheet-summary-item worksheet-summary-total">
            <span>مجموع کل</span>
            <strong><bdi>{{ number_format($totals->amount + $totals->extra_amount) }}</bdi><small>تومان</small></strong>
        </div>
    </div>

    <div class="worksheet-ledger" wire:loading.class="worksheet-loading" wire:target="filter,setRange,resetFilters,gotoPage,nextPage,previousPage">
        <div class="worksheet-ledger-head">
            <div class="worksheet-ledger-title">
                <h2>ردیف‌های کاربرگ مالی</h2>
                <span class="worksheet-count">{{ number_format($entries->total()) }} ردیف</span>
            </div>
            <span class="worksheet-hint">مبالغ به تومان · براساس فیلتر تاریخ و پزشک</span>
        </div>
            <div class="worksheet-table-wrap">
                <table class="worksheet-table">
                    <caption class="visually-hidden">کاربرگ مالی مراجعین براساس تاریخ و پزشک؛ مبالغ به تومان</caption>
                    <thead><tr>
                        <th scope="col">نوع خدمت</th><th scope="col">مراجعه‌کننده / پزشک</th><th scope="col" class="worksheet-numeric">مبلغ</th><th scope="col" class="worksheet-numeric">مبلغ اضافه</th><th scope="col">شماره تماس</th><th scope="col">نحوه پرداخت</th><th scope="col">توضیحات</th>
                        @if ($canEdit || $canDelete) <th scope="col" class="worksheet-actions-heading">عملیات</th> @endif
                    </tr></thead>
                    <tbody>
                        @forelse ($entries as $entry)
                            <tr wire:key="worksheet-row-{{ $entry->id }}" @class(['worksheet-has-actions' => $canEdit || $canDelete])>
                                <td class="worksheet-service-cell" data-label="نوع خدمت">
                                    <abbr class="worksheet-service {{ $entry->service_type === 'QEEG' ? 'is-qeeg' : ($entry->service_type === 'QEEG_TMS' ? 'is-combined' : '') }}" title="{{ $entry->service_type === 'TMS' ? 'Transcranial Magnetic Stimulation' : ($entry->service_type === 'QEEG' ? 'Quantitative Electroencephalography' : 'Quantitative Electroencephalography + Transcranial Magnetic Stimulation') }}">{{ $serviceTypes[$entry->service_type] ?? $entry->service_type }}</abbr>
                                </td>
                                <td class="worksheet-patient-cell" data-label="مراجعه‌کننده">
                                    <div class="worksheet-patient-head">
                                    <strong class="worksheet-patient-name">{{ $entry->patient_name }}</strong>
                                    </div>
                                    <div class="worksheet-patient-meta">
                                        <span>پزشک: {{ trim((string) $entry->doctor?->fullName) ?: '—' }}</span>
                                        <span class="worksheet-date"><bdi>{{ verta($entry->visit_date)->format('Y/m/d') }}</bdi></span>
                                    </div>
                                </td>
                                <td class="worksheet-numeric worksheet-amount-cell" data-label="مبلغ"><bdi class="worksheet-amount">{{ number_format($entry->amount) }}</bdi></td>
                                <td class="worksheet-numeric worksheet-extra-cell" data-label="مبلغ اضافه"><bdi class="{{ $entry->extra_amount ? 'worksheet-amount worksheet-extra' : 'worksheet-dash' }}">{{ $entry->extra_amount ? number_format($entry->extra_amount) : '—' }}</bdi></td>
                                <td class="worksheet-phone-cell" data-label="شماره تماس"><a class="worksheet-phone" href="tel:{{ $entry->phone }}" dir="ltr">{{ $entry->phone }}</a></td>
                                <td class="worksheet-method-cell" data-label="نحوه پرداخت"><span class="worksheet-method"><i class="fa {{ $entry->payment_method->value === 'cash' ? 'fa-money-bill' : $entry->payment_method->icon() }}" aria-hidden="true"></i>{{ $entry->payment_method->label() }}</span></td>
                                <td class="worksheet-description-cell" data-label="توضیحات">
                                    @if ($entry->description)
                                        <p class="worksheet-description">{{ $entry->description }}</p>
                                    @else
                                        <span class="worksheet-dash">—</span>
                                    @endif
                                </td>
                                @if ($canEdit || $canDelete)
                                    <td class="worksheet-actions-cell" data-label="عملیات">
                                        <div class="worksheet-row-actions">
                                            @if ($canEdit)
                                                <button type="button" class="worksheet-action" wire:click="edit({{ $entry->id }})" wire:loading.attr="disabled" wire:target="edit({{ $entry->id }})" title="ویرایش ردیف" aria-label="ویرایش ردیف {{ $entry->patient_name }}"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                                            @endif
                                            @if ($canDelete)
                                                <button type="button" class="worksheet-action is-delete" wire:click="delete({{ $entry->id }})" wire:loading.attr="disabled" wire:target="delete({{ $entry->id }})" wire:confirm="ردیف کاربرگ مالی {{ $entry->patient_name }} حذف شود؟" title="حذف ردیف" aria-label="حذف ردیف {{ $entry->patient_name }}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr class="worksheet-empty-row"><td colspan="{{ $canEdit || $canDelete ? 8 : 7 }}">
                                <div class="worksheet-empty">
                                    <span class="worksheet-empty-icon"><i class="fa fa-file-alt" aria-hidden="true"></i></span>
                                    <strong>ردیفی برای این بازه ثبت نشده است</strong>
                                    <span>تاریخ یا پزشک را تغییر دهید{{ $canCreate ? ' یا اولین ردیف را ثبت کنید.' : '.' }}</span>
                                    @if ($canCreate) <button type="button" class="btn btn-primary" wire:click="create">افزودن ردیف</button> @endif
                                </div>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @if ($entries->total())
        <div class="worksheet-ledger-foot">
            <span class="worksheet-hint">نمایش {{ number_format($entries->firstItem()) }} تا {{ number_format($entries->lastItem()) }} از {{ number_format($entries->total()) }} ردیف</span>
            {{ $entries->links() }}
        </div>
        @endif
    </div>
</div>
