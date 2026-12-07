<?php

namespace Modules\Finance\Exports;

use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/** one row per patient (see FinanceReportService::patientsQuery) */
class PatientsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return ['مراجع', 'موبایل', 'تعداد پرداخت', 'پرداخت سیستمی (تومان)', 'پرداخت دستی (تومان)', 'کاربرگ مالی (تومان)', 'بازگشت وجه (تومان)', 'خالص پرداخت (تومان)', 'آخرین پرداخت'];
    }

    public function map($row): array
    {
        return [
            $row->name,
            $row->mobile,
            (int) $row->payments_count,
            0 + $row->system_total,
            0 + $row->manual_total,
            0 + $row->worksheet_total,
            0 + $row->refund_total,
            0 + $row->net,
            $row->last_paid_at ? verta($row->last_paid_at)->format('Y/m/d') : '',
        ];
    }
}
