<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan Operasional — {{ $travelOrder->code }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 16mm 17mm;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            color: #243247;
            background: #eef1f5;
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 10.5px;
            line-height: 1.55;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .no-print {
            width: 100%;
            max-width: 794px;
            margin: 0 auto 14px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #fff;
            border: 1px solid #dce2e9;
            border-radius: 7px;
        }

        .no-print-actions { display: flex; gap: 8px; }

        .btn-toolbar {
            display: inline-block;
            padding: 7px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: #fff;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-toolbar-primary {
            color: #fff;
            background: #1d3557;
            border-color: #1d3557;
        }

        .sheet {
            width: 100%;
            max-width: 794px;
            min-height: 1050px;
            margin: 0 auto;
            padding: 38px 42px;
            background: #fff;
            border: 1px solid #e1e6ed;
        }

        .top-rule {
            height: 5px;
            margin: -38px -42px 30px;
            background: #1d3557;
        }

        .document-header {
            padding-bottom: 17px;
            margin-bottom: 22px;
            text-align: center;
            border-bottom: 1px solid #cbd5e1;
        }

        .document-kicker {
            margin-bottom: 6px;
            color: #64748b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .document-title {
            margin: 0;
            color: #172b4d;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .document-number {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 12px;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .3px;
        }

        .section-title {
            margin: 0 0 10px;
            color: #1d3557;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 24px;
            border-collapse: collapse;
        }

        .meta-table td {
            padding: 5px 4px;
            vertical-align: top;
            font-size: 10.5px;
        }

        .meta-label {
            width: 105px;
            color: #475569;
            font-weight: 600;
        }

        .meta-colon {
            width: 15px;
            color: #94a3b8;
            text-align: center;
        }

        .meta-value {
            color: #1e293b;
            font-weight: 500;
        }

        .items-table {
            width: 100%;
            margin-bottom: 9px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .items-table th {
            padding: 9px 8px;
            color: #fff;
            background: #1d3557;
            border: 1px solid #1d3557;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .45px;
            text-align: left;
            text-transform: uppercase;
        }

        .items-table td {
            padding: 9px 8px;
            color: #334155;
            border: 1px solid #d7dee8;
            font-size: 9.5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .items-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        .items-table .col-no { width: 34px; text-align: center; }
        .items-table .col-customer { width: 27%; }
        .items-table .col-division { width: 19%; }
        .items-table .col-destination { width: 22%; }
        .items-table .col-info { width: 25%; }

        .customer-name {
            color: #1e293b;
            font-weight: 700;
        }

        .row-urgent td {
            color: #a61b1b !important;
            background: #fff1f1 !important;
            border-color: #f1caca;
        }

        .row-urgent .customer-name { color: #a61b1b; }

        .urgent-note {
            margin: 8px 0 20px;
            color: #b42318;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .35px;
        }

        .urgent-mark {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 5px;
            background: #c62828;
            border-radius: 50%;
        }

        .assignment {
            margin: 0 0 23px;
            padding: 12px 14px;
            color: #475569;
            background: #f8fafc;
            border-left: 3px solid #1d3557;
            text-align: justify;
            font-size: 10px;
        }

        .issued-table {
            margin: 0 0 28px auto;
            border-collapse: collapse;
        }

        .issued-table td {
            padding: 2px 4px;
            color: #475569;
            font-size: 10px;
        }

        .issued-label { width: 90px; font-weight: 600; }
        .issued-colon { width: 12px; text-align: center; }

        .signature-table {
            width: 100%;
            margin-top: 8px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .signature-table td {
            width: 50%;
            padding: 0 18px;
            text-align: center;
            vertical-align: top;
            color: #334155;
            font-size: 10px;
        }

        .signature-role { margin-bottom: 66px; }

        .signature-name {
            display: inline-block;
            min-width: 175px;
            padding-top: 6px;
            border-top: 1px solid #64748b;
            color: #1e293b;
            font-weight: 700;
        }

        @media print {
            body { padding: 0; background: #fff; }
            .no-print { display: none !important; }
            .sheet {
                width: auto;
                max-width: none;
                min-height: 0;
                margin: 0;
                padding: 0;
                border: 0;
            }
            .top-rule { margin: 0 0 30px; }
        }
    </style>
</head>
<body>
    @php
        $staffName = $travelOrder->staffUser->name ?? $travelOrder->staff_name ?? '-';
        $creatorName = $travelOrder->creator->name ?? $travelOrder->created_by_name ?? '-';
        $formattedDate = $travelOrder->travel_date
            ? \Carbon\Carbon::parse($travelOrder->travel_date)->locale('id')->translatedFormat('d F Y')
            : '-';
        $issuedDate = $travelOrder->created_at
            ? \Carbon\Carbon::parse($travelOrder->created_at)->locale('id')->translatedFormat('d F Y')
            : ($formattedDate !== '-' ? $formattedDate : '-');
    @endphp

    @if (empty($isPdfDownload))
        <div class="no-print">
            <span style="font-size: 11px; color: #64748b;">
                Pratinjau dokumen <strong>{{ $travelOrder->code }}</strong>
            </span>
            <div class="no-print-actions">
                @if (\Illuminate\Support\Facades\Route::has('crm.travel-orders.show'))
                    <a href="{{ route('crm.travel-orders.show', $travelOrder) }}" class="btn-toolbar">Kembali</a>
                @endif
                <button type="button" class="btn-toolbar btn-toolbar-primary" onclick="window.print()">Cetak / Simpan PDF</button>
            </div>
        </div>
    @endif

    <main class="sheet">
        <div class="top-rule"></div>

        <header class="document-header">
            <div class="document-kicker">Dokumen Penugasan Operasional</div>
            <h1 class="document-title">Surat Jalan Operasional</h1>
            <div class="document-number">Nomor: {{ $travelOrder->code }}</div>
        </header>

        <section>
            <h2 class="section-title">A. Informasi Penugasan</h2>
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Nama Petugas</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $staffName }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Jabatan</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $travelOrder->position ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Tanggal Tugas</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $formattedDate }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Keperluan</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $travelOrder->purpose ?? '-' }}</td>
                </tr>
            </table>
        </section>

        <section>
            <h2 class="section-title">B. Daftar Berkas yang Diantar</h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th class="col-no">No.</th>
                        <th class="col-customer">Debitur / Pelanggan</th>
                        <th class="col-division">Divisi</th>
                        <th class="col-destination">Tujuan</th>
                        <th class="col-info">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($travelOrder->items as $index => $item)
                        <tr class="{{ $item->is_urgent ? 'row-urgent' : '' }}">
                            <td class="col-no">{{ $index + 1 }}</td>
                            <td><span class="customer-name">{{ $item->customer->name ?? $item->customer_name ?? '-' }}</span></td>
                            <td>{{ $item->division ?: ($travelOrder->division ?: '-') }}</td>
                            <td>{{ $item->destination ?: ($travelOrder->destination ?: '-') }}</td>
                            <td>{{ filled($item->info) ? $item->info : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b;">Belum ada daftar berkas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="urgent-note"><span class="urgent-mark"></span>Baris berwarna merah menandakan berkas bersifat mendesak (urgent).</div>
        </section>

        <p class="assignment">
            Petugas yang tercantum di atas diberikan tugas untuk mengantarkan dokumen atau berkas sebagaimana tertera dalam daftar kepada pihak tujuan, sesuai dengan penugasan dan ketentuan perusahaan.
        </p>

        <table class="issued-table">
            <tr>
                <td class="issued-label">Dikeluarkan di</td>
                <td class="issued-colon">:</td>
                <td>Tangerang Selatan</td>
            </tr>
            <tr>
                <td class="issued-label">Tanggal</td>
                <td class="issued-colon">:</td>
                <td>{{ $issuedDate }}</td>
            </tr>
        </table>

        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-role">Dikirim oleh,</div>
                    <div class="signature-name">{{ $staffName }}</div>
                </td>
                <td>
                    <div class="signature-role">Diserahkan oleh,</div>
                    <div class="signature-name">{{ $creatorName }}</div>
                </td>
            </tr>
        </table>
    </main>

    @if (request()->boolean('autoprint'))
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @endif
</body>
</html>
