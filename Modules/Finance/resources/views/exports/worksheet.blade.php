<div style="font-family:vazirmatn;font-size:10pt" dir="rtl">
<h1 style="color:#24364b;font-family:vazirmatn">کاربرگ مالی</h1>
<p>تاریخ: {{ $report->period }}<br>پزشک: {{ $report->doctors }}<br>تاریخ تهیه: {{ verta()->format('Y/m/d H:i') }} — مبالغ به تومان</p>
<table border="1" cellpadding="5" cellspacing="0" style="border-color:#e6e9ef;font-family:vazirmatn;font-size:10pt">
    <thead><tr style="background-color:#f4f7fb;font-weight:bold">
        @foreach ($report->headings as $heading)<th>{{ $heading }}</th>@endforeach
    </tr></thead>
    <tbody>
        @forelse ($report->rows as $row)
            <tr style="background-color:{{ $loop->even ? '#f4f7fb' : '#ffffff' }}">
                @foreach ($row as $value)<td>{{ is_int($value) ? number_format($value) : $value }}</td>@endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($report->headings) }}">ردیفی برای این بازه ثبت نشده است.</td></tr>
        @endforelse
    </tbody>
</table>
<p><b>جمع مبلغ: {{ number_format($report->totals['amount']) }} تومان<br>جمع مبلغ اضافه: {{ number_format($report->totals['extra']) }} تومان<br>مجموع کل: {{ number_format($report->totals['amount'] + $report->totals['extra']) }} تومان</b></p>
</div>
