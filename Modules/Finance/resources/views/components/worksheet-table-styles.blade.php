@once
    @push('styles')
        <style>
            .worksheet-page { color: #172533; }
            .worksheet-page > .page-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
            .worksheet-header-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; margin-inline-start: auto; }
            .worksheet-header-actions > .btn { margin: 0 !important; }
            .worksheet-filters { background: #fff; border: 1px solid #e6e9ef; border-radius: 16px; padding: 20px 22px; margin-bottom: 20px; }
            .worksheet-filter-top { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
            .worksheet-period { display: flex; align-items: center; gap: 12px; min-width: 0; }
            .worksheet-calendar-mark { display: grid; place-items: center; width: 42px; height: 42px; flex: none; border-radius: 12px; background: #eff8f6; color: #0f766e; font-size: 17px; }
            .worksheet-period h2 { margin: 0 0 5px; font-size: 11px; font-weight: 400; color: #8492a1; }
            .worksheet-period strong { font-size: 14px; font-weight: 600; color: #2b4053; line-height: 1.8; }
            .worksheet-day-nav { display: flex; align-items: center; gap: 10px; flex: none; direction: ltr; }
            .worksheet-day-nav > span { font-size: 11px; color: #8492a1; direction: rtl; }
            .worksheet-day-nav button { display: grid; place-items: center; width: 34px; height: 34px; border: 1px solid #e4e9ef; border-radius: 9px; background: #fff; color: #607789; font-size: 17px; cursor: pointer; }
            .worksheet-day-nav button:hover { color: #0f766e; background: #eff8f6; border-color: #cfe7e1; }
            .worksheet-period-presets { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; padding: 16px 0; }
            .worksheet-period-preset { border: 1px solid #e6ebf0; border-radius: 8px; padding: 7px 13px; font-family: inherit; font-size: 11.5px; color: #708194; background: #fff; cursor: pointer; transition: background .15s, color .15s; }
            .worksheet-period-preset:hover { border-color: #b6dacf; color: #0f766e; background: #f5faf8; }
            .worksheet-period-preset.is-active { color: #0f766e; background: #eaf6f2; border-color: #b6dacf; font-weight: 600; }
            .worksheet-filter-fields { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(190px, 1fr) auto; gap: 18px; align-items: end; padding-top: 16px; border-top: 1px solid #eef1f5; }
            .worksheet-range-fields { display: grid; grid-template-columns: minmax(0,1fr) 18px minmax(0,1fr); align-items: end; gap: 8px; }
            .worksheet-range-separator { display: grid; place-items: center; height: 44px; color: #b4bfc9; font-size: 13px; }
            .worksheet-filter-field { display: flex; flex-direction: column; gap: 7px; min-width: 0; }
            .worksheet-filter-field > label { margin: 0; font-size: 11px; color: #778697; }
            .worksheet-date-input { display: flex; align-items: center; min-width: 0; height: 44px; border: 1px solid #dfe6ed; border-radius: 10px; background: #fbfcfe; overflow: hidden; }
            .worksheet-date-input:focus-within { border-color: #70afa1; box-shadow: 0 0 0 3px #eff8f6; background: #fff; }
            .worksheet-date-input input { min-width: 0; width: 100%; padding: 10px 12px; border: 0; outline: 0; background: transparent; color: #314b60; font-family: inherit; font-size: 13px; text-align: center; font-variant-numeric: tabular-nums; cursor: pointer; }
            .worksheet-date-input input::placeholder { font-size: 11px; color: #a4afba; }
            .worksheet-date-input button { align-self: stretch; width: 38px; flex: none; padding: 0; border: 0; background: transparent; color: #8ba0b1; cursor: pointer; }
            .worksheet-date-input button:hover { background: #edf5f2; color: #0f766e; }
            .worksheet-filter-doctor .form-select { height: 44px; border: 1px solid #dfe6ed; border-radius: 10px; background-color: #fbfcfe; font-size: 12px; color: #526b80; }
            .worksheet-filter-doctor-select { position: relative; }
            .worksheet-filter-doctor .select2-container { width: 100% !important; }
            .worksheet-filter-doctor .select2-container .select2-selection--single { min-height: 44px; border: 1px solid #dfe6ed; border-radius: 10px; background: #fbfcfe; }
            .worksheet-filter-doctor .select2-container .select2-selection__rendered { line-height: 42px; padding-inline: 12px 30px; color: #526b80; font-size: 12px; }
            .worksheet-filter-doctor .select2-selection__arrow { height: 42px; }
            .worksheet-filter-doctor .select2-container--focus .select2-selection--single,
            .worksheet-filter-doctor .select2-container--open .select2-selection--single { border-color: #70afa1; background: #fff; box-shadow: 0 0 0 3px #eff8f6; }
            .worksheet-filter-doctor .select2-dropdown { border-color: #dfe6ed; box-shadow: 0 8px 20px rgba(30,55,75,.1); }
            .worksheet-filter-doctor .select2-results > .select2-results__options { max-height: 220px; overflow-y: auto; overscroll-behavior: contain; }
            .worksheet-filter-reset { height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 0 12px; background: transparent; border: 0; border-radius: 9px; color: #8b99a7; font-size: 11px; cursor: pointer; }
            .worksheet-filter-reset:hover { color: #526b80; background: #f5f7fa; }
            .worksheet-day-nav button:disabled, .worksheet-period-preset:disabled { opacity: .5; cursor: wait; }
            .worksheet-filter-error { display: flex; align-items: center; gap: 7px; padding: 10px 12px; margin-top: 14px; border-radius: 9px; color: #a46a25; background: #fff8eb; font-size: 12px; }
            .worksheet-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
            .worksheet-summary-item { display: flex; flex-direction: column; gap: 10px; padding: 18px 22px; background: #fff; border: 1px solid #e6e9ef; border-radius: 14px; }
            .worksheet-summary-item > span { font-size: 12px; color: #667789; }
            .worksheet-summary-item strong { display: flex; flex-wrap: wrap; align-items: baseline; gap: 8px; font-size: 23px; font-weight: 700; font-variant-numeric: tabular-nums; }
            .worksheet-summary-item small { color: #7a8795; font-size: 11px; font-weight: 400; }
            .worksheet-summary-total { background: #eff8f6; border-color: #cfe7e1; }
            .worksheet-summary-total strong { color: #0f766e; }
            .worksheet-ledger { background: #fff; border: 1px solid #e6e9ef; border-radius: 16px; overflow: hidden; margin-bottom: 24px; transition: opacity .15s; }
            .worksheet-loading { opacity: .5; }
            .worksheet-ledger-head, .worksheet-ledger-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 18px 22px; }
            .worksheet-ledger-head { border-bottom: 1px solid #e9edf2; }
            .worksheet-ledger-title { display: flex; align-items: center; gap: 10px; }
            .worksheet-ledger-title h2 { font-size: 15px; font-weight: 700; margin: 0; }
            .worksheet-count { padding: 4px 9px; background: #f0f3f7; border-radius: 7px; color: #667789; font-size: 11px; white-space: nowrap; }
            .worksheet-hint { font-size: 11.5px; color: #778697; }
            .worksheet-table-wrap { overflow-x: auto; }
            .worksheet-table { width: 100%; min-width: 1050px; border-collapse: collapse; text-align: right; }
            .worksheet-table th { padding: 13px 18px; background: #f7f9fc; border-bottom: 1px solid #e9edf2; color: #6c7a8a; font-size: 11.5px; font-weight: 600; white-space: nowrap; }
            .worksheet-table td { padding: 17px 18px; vertical-align: middle; border-bottom: 1px solid #edf0f4; font-size: 13px; }
            .worksheet-table tbody tr:last-child td { border-bottom: 0; }
            .worksheet-table tbody tr:nth-child(even) { background: #fcfdff; }
            .worksheet-table tbody tr:hover { background: #f6fafc; }
            .worksheet-table .worksheet-numeric { text-align: left; white-space: nowrap; }
            .worksheet-amount { font-size: 14px; font-weight: 700; color: #25384a; font-variant-numeric: tabular-nums; }
            .worksheet-extra { color: #657789; font-weight: 500; }
            .worksheet-dash { color: #a4afba; }
            .worksheet-service { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 7px; color: #2563a0; background: #edf5fd; font-size: 11px; font-weight: 600; white-space: nowrap; text-decoration: none !important; cursor: help; }
            .worksheet-service.is-qeeg { color: #7a55a5; background: #f4effa; }
            .worksheet-service.is-combined { color: #0f766e; background: #eaf6f2; }
            .worksheet-patient-cell { min-width: 235px; }
            .worksheet-patient-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
            .worksheet-patient-name { color: #243648; font-size: 13px; font-weight: 600; line-height: 1.8; }
            .worksheet-patient-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 12px; margin-top: 5px; font-size: 11px; color: #8190a0; }
            .worksheet-date { white-space: nowrap; font-variant-numeric: tabular-nums; }
            .worksheet-row-actions { display: flex; flex: none; gap: 3px; }
            .worksheet-actions-heading { width: 90px; }
            .worksheet-actions-cell { width: 90px; white-space: nowrap; }
            .worksheet-action { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border: 1px solid transparent; background: transparent; color: #8b99a7; border-radius: 7px; cursor: pointer; font-size: 13px; }
            .worksheet-action:hover, .worksheet-action:focus-visible { color: #2563a0; background: #eaf2fa; border-color: #d3e2f2; }
            .worksheet-action.is-delete:hover, .worksheet-action.is-delete:focus-visible { color: #bc4149; background: #fdf0f0; border-color: #f4d7da; }
            .worksheet-action:disabled { opacity: .5; cursor: wait; }
            .worksheet-phone { display: inline-block; color: #52677b; font-size: 12px; white-space: nowrap; font-variant-numeric: tabular-nums; text-decoration: none; }
            .worksheet-phone:hover { color: #2563a0; text-decoration: underline; }
            .worksheet-method { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; font-size: 11.5px; color: #607285; }
            .worksheet-method i { color: #92a1af; font-size: 12px; }
            .worksheet-description-cell { min-width: 160px; max-width: 300px; }
            .worksheet-description { margin: 0; color: #657789; font-size: 12px; line-height: 1.9; white-space: pre-wrap; overflow-wrap: anywhere; }
            .worksheet-ledger-foot { border-top: 1px solid #e9edf2; background: #fbfcfe; }
            .worksheet-ledger-foot nav, .worksheet-ledger-foot .pagination { margin: 0; }
            .worksheet-empty { display: flex; align-items: center; flex-direction: column; gap: 10px; padding: 42px 12px; color: #8794a2; font-size: 12px; text-align: center; }
            .worksheet-empty strong { font-size: 14px; color: #52677b; }
            .worksheet-empty-icon { display: grid; place-items: center; width: 54px; height: 54px; border-radius: 16px; background: #f0f4f8; color: #8aa0b5; font-size: 23px; margin-bottom: 4px; }
            .worksheet-empty .btn { margin-top: 8px; }
            @media (max-width: 767px) {
                .worksheet-filters { padding: 16px; border-radius: 14px; }
                .worksheet-filter-top { gap: 10px; }
                .worksheet-calendar-mark { width: 36px; height: 36px; border-radius: 10px; font-size: 15px; }
                .worksheet-period { gap: 9px; }
                .worksheet-period strong { font-size: 12px; }
                .worksheet-day-nav { gap: 5px; }
                .worksheet-day-nav > span { display: none; }
                .worksheet-day-nav button { width: 30px; height: 32px; }
                .worksheet-period-presets { gap: 6px; padding: 14px 0; }
                .worksheet-period-preset { flex: 1 0 auto; padding: 7px 10px; text-align: center; font-size: 11px; }
                .worksheet-filter-fields { grid-template-columns: minmax(0, 1fr) auto; gap: 14px 8px; padding-top: 14px; }
                .worksheet-range-fields { grid-column: 1 / -1; gap: 5px; grid-template-columns: minmax(0,1fr) 15px minmax(0,1fr); }
                .worksheet-date-input input { font-size: 14px; padding: 8px 4px; }
                .worksheet-date-input button { width: 30px; }
                .worksheet-filter-reset { padding-inline: 8px; }
                .worksheet-filter-doctor .select2-search__field { font-size: 16px; }
                .worksheet-summary { gap: 8px; }
                .worksheet-summary-item { padding: 13px 11px; gap: 8px; border-radius: 11px; }
                .worksheet-summary-item > span { font-size: 10px; }
                .worksheet-summary-item strong { font-size: 17px; gap: 4px; }
                .worksheet-summary-item small { font-size: 9px; }
                .worksheet-ledger { background: transparent; border: 0; border-radius: 0; }
                .worksheet-ledger-head { padding: 4px 0 14px; border: 0; }
                .worksheet-ledger-title h2 { font-size: 14px; }
                .worksheet-ledger-head .worksheet-hint { font-size: 10px; }
                .worksheet-table-wrap { overflow: visible; }
                .worksheet-table, .worksheet-table tbody { display: block; min-width: 0; width: 100%; }
                .worksheet-table thead { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; }
                .worksheet-table tbody tr { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); grid-template-areas: 'patient patient' 'service method' 'amount extra' 'phone phone' 'description description'; gap: 14px 18px; padding: 16px; margin-bottom: 12px; background: #fff !important; border: 1px solid #e3e9f0; border-radius: 14px; }
                .worksheet-table tbody tr.worksheet-has-actions { grid-template-areas: 'patient patient' 'service method' 'amount extra' 'phone phone' 'description description' 'actions actions'; }
                .worksheet-table td { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; padding: 0; min-width: 0; max-width: none; border: 0; text-align: right; }
                .worksheet-table td::before { content: attr(data-label); color: #95a0ad; font-size: 10px; }
                .worksheet-table .worksheet-patient-cell { grid-area: patient; padding-bottom: 12px; border-bottom: 1px solid #eef1f5; }
                .worksheet-patient-cell::before { display: none; }
                .worksheet-patient-head, .worksheet-patient-meta { width: 100%; }
                .worksheet-patient-name { font-size: 14px; }
                .worksheet-action { width: 34px; height: 34px; background: #f8fafc; }
                .worksheet-service-cell { grid-area: service; }
                .worksheet-method-cell { grid-area: method; }
                .worksheet-amount-cell { grid-area: amount; }
                .worksheet-extra-cell { grid-area: extra; }
                .worksheet-phone-cell { grid-area: phone; }
                .worksheet-description-cell { grid-area: description; padding-top: 12px !important; border-top: 1px solid #eef1f5 !important; }
                .worksheet-table .worksheet-actions-cell { grid-area: actions; width: 100%; align-items: flex-end; padding-top: 10px; border-top: 1px solid #eef1f5; }
                .worksheet-actions-cell::before { display: none; }
                .worksheet-table .worksheet-empty-row { display: block; padding: 0; }
                .worksheet-empty { width: 100%; padding: 30px 10px; }
                .worksheet-ledger-foot { padding: 14px; background: #fff; border: 1px solid #e3e9f0; border-radius: 12px; }
            }
            @media (max-width: 380px) {
                .worksheet-summary { grid-template-columns: 1fr 1fr; }
                .worksheet-summary-total { grid-column: 1 / -1; flex-direction: row; align-items: center; justify-content: space-between; }
            }
        </style>
    @endpush
@endonce
