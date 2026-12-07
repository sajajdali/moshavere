<section class="worksheet-filters" aria-labelledby="worksheet-filter-title">
    <div class="worksheet-filter-top">
        <div class="worksheet-period">
            <span class="worksheet-calendar-mark"><i class="fa fa-calendar-alt" aria-hidden="true"></i></span>
            <div>
                <h2 id="worksheet-filter-title">بازهٔ مراجعه</h2>
                <strong>{{ $periodLabel }}</strong>
            </div>
        </div>
        @if ($singleDay)
            <div class="worksheet-day-nav" aria-label="جابه‌جایی روز مراجعه">
                <button type="button" wire:click="shiftDay(-1)" wire:loading.attr="disabled" wire:target="shiftDay" aria-label="روز قبل" title="روز قبل"><i class="fa fa-angle-right" aria-hidden="true"></i></button>
                <span>روز قبل / روز بعد</span>
                <button type="button" wire:click="shiftDay(1)" wire:loading.attr="disabled" wire:target="shiftDay" aria-label="روز بعد" title="روز بعد"><i class="fa fa-angle-left" aria-hidden="true"></i></button>
            </div>
        @endif
    </div>

    <div class="worksheet-period-presets" aria-label="انتخاب سریع بازهٔ زمانی">
        @foreach ($dateRanges as $key => $range)
            <button type="button" @class(['worksheet-period-preset', 'is-active' => $activeRange === $key])
                wire:click="setRange('{{ $key }}')" wire:loading.attr="disabled" wire:target="setRange"
                aria-pressed="{{ $activeRange === $key ? 'true' : 'false' }}">{{ $range['label'] }}</button>
        @endforeach
    </div>

    <div class="worksheet-filter-fields">
        <div class="worksheet-range-fields" x-data>
            <div class="worksheet-filter-field">
                <label for="worksheet-filter-from">از تاریخ</label>
                <div class="worksheet-date-input">
                    <input id="worksheet-filter-from" x-ref="from" type="text" inputmode="numeric" dir="ltr"
                        data-jdp data-jdp-only-date wire:model.change="filter.from" placeholder="تاریخ شروع" autocomplete="off" maxlength="10">
                    <button type="button" x-on:click="$refs.from.focus(); window.jalaliDatepicker?.show($refs.from)" aria-label="باز کردن تقویم تاریخ شروع"><i class="fa fa-calendar-alt" aria-hidden="true"></i></button>
                </div>
            </div>
            <span class="worksheet-range-separator" aria-hidden="true"><i class="fa fa-long-arrow-alt-left"></i></span>
            <div class="worksheet-filter-field">
                <label for="worksheet-filter-to">تا تاریخ</label>
                <div class="worksheet-date-input">
                    <input id="worksheet-filter-to" x-ref="to" type="text" inputmode="numeric" dir="ltr"
                        data-jdp data-jdp-only-date wire:model.change="filter.to" placeholder="تاریخ پایان" autocomplete="off" maxlength="10">
                    <button type="button" x-on:click="$refs.to.focus(); window.jalaliDatepicker?.show($refs.to)" aria-label="باز کردن تقویم تاریخ پایان"><i class="fa fa-calendar-alt" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
        <div class="worksheet-filter-field worksheet-filter-doctor">
            <label for="worksheet-filter-doctor">پزشک</label>
            <div wire:ignore class="worksheet-filter-doctor-select" x-data="{
                init() {
                    this.$nextTick(() => {
                        if (!this.$el.isConnected) return;
                        const doctor = $(this.$el.querySelector('select'));
                        doctor.select2({
                            dir: 'rtl',
                            width: '100%',
                            minimumResultsForSearch: 0,
                            placeholder: 'همه پزشکان',
                            allowClear: true,
                            dropdownParent: $(this.$el),
                            language: { noResults: () => 'پزشکی یافت نشد' }
                        });
                        doctor.val(String(this.$wire.filter.doctor_id || '')).trigger('change.select2');
                        doctor.on('change.worksheetDoctorFilter', () => {
                            this.$wire.set('filter.doctor_id', doctor.val() || '');
                        });
                        this.$watch('$wire.filter.doctor_id', (value) => {
                            const selected = String(value || '');
                            if ((doctor.val() || '') !== selected) {
                                doctor.val(selected).trigger('change.select2');
                            }
                        });
                    });
                },
                destroy() {
                    const doctor = $(this.$el.querySelector('select'));
                    doctor.off('.worksheetDoctorFilter');
                    if (doctor.data('select2')) doctor.select2('destroy');
                }
            }">
                <select id="worksheet-filter-doctor" class="form-select">
                    <option value=""></option>
                    @foreach ($options['doctors'] as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->fullName }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="button" class="worksheet-filter-reset" wire:click="resetFilters" title="بازگشت به امروز و همه پزشکان"><i class="fa fa-undo" aria-hidden="true"></i>بازنشانی</button>
    </div>
    @foreach ($filterErrors as $filterError)
        <div class="worksheet-filter-error" role="alert"><i class="fa fa-exclamation-circle" aria-hidden="true"></i>{{ $filterError }}</div>
    @endforeach
</section>
