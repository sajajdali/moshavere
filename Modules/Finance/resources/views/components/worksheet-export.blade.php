<div wire:ignore.self id="worksheet-export" class="modal fade" tabindex="-1" aria-labelledby="worksheet-export-title" aria-hidden="true" dir="rtl">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
<div class="modal-content">
    <div class="modal-header">
        <h2 id="worksheet-export-title" class="modal-title fs-5">خروجی کاربرگ مالی</h2>
        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal" aria-label="بستن تنظیمات خروجی">×</button>
    </div>
    <div class="modal-body">
        @if ($showExport)
        <p class="text-muted">پزشکان و بازهٔ خروجی را انتخاب کنید. اگر پزشکی انتخاب نشود، خروجی برای همهٔ پزشکان تهیه می‌شود. تاریخ خالی یعنی بدون محدودیت.</p>
        <div class="fin-filter-grid mb-3">
            <div>
                <label for="worksheet-export-from">از تاریخ</label>
                <input id="worksheet-export-from" class="form-control" type="text" dir="ltr" wire:model="exportFilter.from" data-jdp data-jdp-only-date placeholder="1405/01/01" autocomplete="off">
                @error('exportFilter.from')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
            <div>
                <label for="worksheet-export-to">تا تاریخ</label>
                <input id="worksheet-export-to" class="form-control" type="text" dir="ltr" wire:model="exportFilter.to" data-jdp data-jdp-only-date placeholder="1405/12/29" autocomplete="off">
                @error('exportFilter.to')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        <fieldset class="border p-3 mb-3" style="border-radius:8px">
            <legend class="float-none w-auto fs-6 px-2">انتخاب یک یا چند پزشک</legend>
            <div class="worksheet-export-doctors">
                @foreach ($options['doctors'] as $doctor)
                    <label class="worksheet-export-doctor" wire:key="export-doctor-{{ $doctor->id }}">
                        <input type="checkbox" value="{{ $doctor->id }}" wire:model="exportFilter.doctor_ids">
                        <span>{{ trim($doctor->fullName) ?: $doctor->mobile }}</span>
                    </label>
                @endforeach
            </div>
            @error('exportFilter.doctor_ids')<span class="text-danger">{{ $message }}</span>@enderror
            @error('exportFilter.doctor_ids.*')<span class="text-danger">{{ $message }}</span>@enderror
        </fieldset>
        @endif
    </div>
    <div class="modal-footer gap-2">
            <button type="button" class="btn btn-success" wire:click="exportWorksheet('xlsx')" wire:loading.attr="disabled" wire:target="exportWorksheet">دریافت اکسل</button>
            <button type="button" class="btn btn-primary" wire:click="exportWorksheet('pdf')" wire:loading.attr="disabled" wire:target="exportWorksheet">دریافت PDF</button>
            <span wire:loading wire:target="exportWorksheet" role="status">در حال آماده‌سازی خروجی…</span>
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">بستن</button>
    </div>
</div>
</div>
</div>

@once
    @push('styles')
        <style>
            #worksheet-export .worksheet-export-doctors { display: flex; flex-wrap: wrap; gap: 12px 20px; max-height: 220px; overflow: auto; }
            #worksheet-export .worksheet-export-doctor { display: inline-flex !important; flex-direction: row !important; align-items: center; gap: 8px; margin: 0; max-width: 100%; cursor: pointer; }
            #worksheet-export .worksheet-export-doctor input[type="checkbox"] { position: static !important; display: inline-block !important; flex: 0 0 16px; width: 16px; height: 16px; margin: 0 !important; float: none !important; }
            #worksheet-export .worksheet-export-doctor span { min-width: 0; line-height: 1.6; overflow-wrap: anywhere; }
        </style>
    @endpush
@endonce

@script
<script>
    const exportModalEl = document.getElementById('worksheet-export');
    const exportModal = bootstrap.Modal.getOrCreateInstance(exportModalEl);
    $wire.on('worksheet-export-show', () => exportModal.show());
    exportModalEl.addEventListener('hidden.bs.modal', () => $wire.set('showExport', false));
</script>
@endscript
