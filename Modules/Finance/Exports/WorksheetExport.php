<?php

namespace Modules\Finance\Exports;

use Hekmatinasser\Verta\Verta;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Modules\Finance\app\Models\FinanceWorksheetEntry;
use Modules\Finance\Livewire\FinancialWorksheet;
use Modules\User\Entities\User;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorksheetExport extends DefaultValueBinder implements FromArray, WithColumnWidths, WithStyles, WithColumnFormatting, WithCustomValueBinder, WithStrictNullComparison
{
    public readonly array $headings;
    public readonly array $rows;
    public readonly string $period;
    public readonly string $doctors;
    public readonly array $totals;

    public function __construct(?string $from, ?string $to, array $doctorIds)
    {
        $date = fn ($value) => $value ? Verta::instance(new \DateTime($value))->format('Y/m/d') : null;
        $this->period = $from && $from === $to ? $date($from) : 'از '.($date($from) ?? 'ابتدا').' تا '.($date($to) ?? 'انتها');
        $this->doctors = $doctorIds ? User::whereIn('id', $doctorIds)->get()->map(fn ($doctor) => trim($doctor->fullName) ?: $doctor->mobile)->implode('، ') : 'همه پزشکان';
        $details = count($doctorIds) !== 1 || ! $from || $from !== $to;
        $this->headings = array_merge(['نوع خدمت', 'مراجعه‌کننده'], $details ? ['نام پزشک', 'تاریخ ثبت'] : [], ['مبلغ', 'مبلغ اضافه', 'شماره تماس', 'نحوه پرداخت', 'توضیحات']);
        $entries = FinanceWorksheetEntry::query()->with('doctor')
            ->when($from, fn ($q) => $q->whereDate('visit_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('visit_date', '<=', $to))
            ->when($doctorIds, fn ($q) => $q->whereIn('doctor_id', $doctorIds))
            ->orderByDesc('visit_date')->orderByDesc('id')->get();
        $this->rows = $entries->map(fn ($entry) => array_merge([
            FinancialWorksheet::SERVICE_TYPES[$entry->service_type] ?? $entry->service_type,
            $entry->patient_name,
        ], $details ? [trim((string) $entry->doctor?->fullName) ?: '—', $date($entry->visit_date->format('Y-m-d'))] : [], [
            $entry->amount, $entry->extra_amount, $entry->phone, $entry->payment_method->label(), $entry->description ?? '',
        ]))->all();
        $this->totals = ['amount' => $entries->sum('amount'), 'extra' => $entries->sum('extra_amount')];
    }

    public function array(): array
    {
        $metadata = array_fill(0, count($this->headings), '');
        $metadata[0] = 'تاریخ تهیه: '.Verta::now()->format('Y/m/d H:i');
        $metadata[count($this->headings) - 2] = 'واحد مبالغ: تومان';

        return array_merge([
            ['کاربرگ مالی'], ['بازهٔ گزارش: '.$this->period], ['پزشکان: '.$this->doctors],
            $metadata,
            $this->headings,
        ], $this->rows, [[''], ['جمع مبلغ', '', $this->totals['amount']], ['جمع مبلغ اضافه', '', $this->totals['extra']], ['مجموع کل', '', $this->totals['amount'] + $this->totals['extra']]]);
    }

    public function bindValue(Cell $cell, $value): bool
    {
        // Keep phone numbers intact and user text literal, including leading '='.
        $cell->setValueExplicit($value, is_int($value) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);

        return true;
    }

    public function columnFormats(): array
    {
        return count($this->headings) === 9 ? ['E' => '#,##0', 'F' => '#,##0'] : ['C' => '#,##0', 'D' => '#,##0'];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->setRightToLeft(true);
        $last = $sheet->getHighestColumn();
        $end = 5 + count($this->rows);
        $bottom = $end + 4;
        $sheet->setShowGridlines(false);
        $sheet->getStyle('A1:'.$last.$bottom)->getFont()->setName('Tahoma')->setSize(11);
        $sheet->getStyle('A1:'.$last.$bottom)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER)
            ->setReadOrder(Alignment::READORDER_RTL)->setWrapText(true);
        foreach (range(1, 3) as $row) {
            $sheet->mergeCells("A{$row}:{$last}{$row}");
        }
        $metadataEnd = Coordinate::stringFromColumnIndex(count($this->headings) - 2);
        $unitStart = Coordinate::stringFromColumnIndex(count($this->headings) - 1);
        $sheet->mergeCells('A4:'.$metadataEnd.'4');
        $sheet->mergeCells($unitStart.'4:'.$last.'4');
        $sheet->getRowDimension(1)->setRowHeight(38);
        $sheet->getRowDimension(2)->setRowHeight(30);
        $sheet->getRowDimension(3)->setRowHeight(12 + 20 * max(1, (int) ceil(mb_strlen($this->doctors) / (array_sum($this->columnWidths()) * 0.9))));
        $sheet->getRowDimension(4)->setRowHeight(30);
        $sheet->getRowDimension(5)->setRowHeight(36);
        $sheet->getStyle('A1:'.$last.'1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:'.$last.'1')->getFont()->setBold(true)->setSize(18)->getColor()->setARGB('FF24364B');
        $sheet->getStyle('A2:'.$last.'4')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFF4F7FB');
        $sheet->getStyle('A4:'.$last.'4')->getFont()->setSize(10)->getColor()->setARGB('FF526477');
        $sheet->freezePane('A6');
        $sheet->setAutoFilter('A5:'.$last.$end);
        $sheet->getStyle('A5:'.$last.$end)->getBorders()->getAllBorders()->setBorderStyle('thin')->getColor()->setARGB('FFE6E9EF');
        $sheet->getStyle('A5:'.$last.'5')->getFill()->setFillType('solid')->getStartColor()->setARGB('FF24364B');
        $sheet->getStyle('A5:'.$last.'5')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A5:'.$last.'5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        foreach ($this->rows as $index => $values) {
            $row = $index + 6;
            $lines = 1;
            foreach ($values as $column => $value) {
                $letter = Coordinate::stringFromColumnIndex($column + 1);
                foreach (explode("\n", (string) $value) as $line) {
                    $lines = max($lines, (int) ceil(mb_strlen($line) / max(1, $this->columnWidths()[$letter] * 0.9)));
                }
            }
            $sheet->getRowDimension($row)->setRowHeight(min(409, 12 + $lines * 20));
            if ($index % 2 === 1) {
                $sheet->getStyle('A'.$row.':'.$last.$row)->getFill()->setFillType('solid')->getStartColor()->setARGB('FFF8FAFC');
            }
        }
        foreach ($this->headings as $index => $heading) {
            if (in_array($heading, ['نوع خدمت', 'تاریخ ثبت', 'شماره تماس', 'مبلغ', 'مبلغ اضافه'], true) && $this->rows) {
                $column = Coordinate::stringFromColumnIndex($index + 1);
                $sheet->getStyle($column.'6:'.$column.$end)->getAlignment()->setReadOrder(Alignment::READORDER_LTR)->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        }
        $sheet->getRowDimension($end + 1)->setRowHeight(14);
        foreach (range($end + 2, $bottom) as $row) {
            $sheet->mergeCells('A'.$row.':B'.$row);
            $sheet->mergeCells('C'.$row.':'.$last.$row);
            $sheet->getRowDimension($row)->setRowHeight(30);
            $sheet->getStyle('C'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('C'.$row)->getAlignment()->setReadOrder(Alignment::READORDER_LTR);
        }
        $sheet->getStyle('A'.$bottom.':'.$last.$bottom)->getFont()->setBold(true);
        $sheet->getStyle('A'.$bottom.':'.$last.$bottom)->getFill()->setFillType('solid')->getStartColor()->setARGB('FFE3F0FB');
        $sheet->getPageSetup()->setOrientation('landscape')->setPaperSize(9)->setFitToWidth(1)->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd(5, 5)->setPrintArea('A1:'.$last.$bottom);
    }

    public function columnWidths(): array
    {
        $widths = ['نوع خدمت' => 16, 'مراجعه‌کننده' => 26, 'نام پزشک' => 26, 'تاریخ ثبت' => 16, 'مبلغ' => 20, 'مبلغ اضافه' => 20, 'شماره تماس' => 19, 'نحوه پرداخت' => 20, 'توضیحات' => 48];
        $columns = [];
        foreach ($this->headings as $index => $heading) {
            $columns[Coordinate::stringFromColumnIndex($index + 1)] = $widths[$heading];
        }

        return $columns;
    }

    public function pdf(): string
    {
        return \Modules\Finance\Services\WorksheetPdf::render(
            view('finance::exports.worksheet', ['report' => $this])->render()
        );
    }
}
