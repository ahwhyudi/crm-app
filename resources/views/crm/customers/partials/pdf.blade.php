<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan Operasional — {{ $travelOrder->code }}</title>
    <style>
        @page { size: A4 portrait; margin: 16mm; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 11.5px;
            line-height: 1.5;
            color: #1f2937;
            background: #eef0f4;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        table { width: 100%; border-collapse: collapse; }

        /* Toolbar (hanya di layar) */
        .no-print {
            max-width: 794px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: #fff;
            border: 1px solid #dbe0e8;
            border-radius: 8px;
            padding: 10px 14px;
        }

        .btn-toolbar {
            display: inline-block;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #1f2937;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-toolbar-primary { background: #19365B; border-color: #19365B; color: #fff; }

        .sheet {
            max-width: 794px;
            margin: 0 auto;
            background: #fff;
            padding: 36px 40px;
            border: 1px solid #e2e8f0;
        }

        /* Kop */
        .doc-header {
            text-align: center;
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 3px double #19365B;
        }

        .doc-title {
            margin: 0;
            font-size: 18px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #19365B;
        }

        .doc-code { margin-top: 4px; font-size: 11px; color: #64748b; }

        /* Info petugas */
        .meta-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #19365B;
            padding: 10px 14px;
            margin-bottom: 20px;
        }

        .meta-table td { padding: 3px 0; vertical-align: top; }
        .meta-label { width: 100px; color: #64748b; }
        .meta-colon { width: 14px; color: #64748b; }
        .meta-value { font-weight: 600; }

        .section-heading {
            margin: 0 0 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #19365B;
        }

        /* Daftar berkas */
        .items-table { margin-bottom: 8px; }

        .items-table th,
        .items-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            vertical-align: top;
            text-align: left;
        }

        .items-table th {
            background: #19365B;
            border-color: #19365B;
            color: #fff;
            font-size: 10px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .items-table .col-no { width: 36px; text-align: center; }
        .items-table tr { page-break-inside: avoid; }

        .debtor-name { font-weight: 700; }
        .item-note { margin-top: 2px; font-size: 10px; color: #64748b; }

        .row-urgent td { background: #fef2f2; color: #b91c1c; }
        .row-urgent .item-note { color: #b91c1c; }

        .urgent-tag { font-size: 9px; font-weight: 700; letter-spacing: 0.5px; }

        .urgent-note { font-size: 10px; color: #b91c1c; margin-bottom: 18px; }

        .legend-box {
            display: inline-block;
            width: 9px;
            height: 9px;
            margin-right: 5px;
            background: #fef2f2;
            border: 1px solid #b91c1c;
        }

        .assignment-text { margin: 0 0 22px; text-align: justify; }

        /* Tanda tangan */
        .closing { page-break-inside: avoid; }
        .issued { text-align: right; margin-bottom: 14px; }

        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .signature-role { margin-bottom: 64px; }

        .signature-name {
            display: inline-block;
            min-width: 190px;
            padding-top: 5px;
            border-top: 1px solid #1f2937;
            font-weight: 700;
        }

        @media print {
            body { padding: 0; background: #fff; }
            .no-print { display: none; }
            .sheet { max-width: none; border: none; padding: 0; }
        }

        @if (!empty($isPdfDownload))
            body { padding: 0; background: #fff; }
            .sheet { max-width: none; border: none; padding: 0; }
        @endif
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
            : $formattedDate;
    @endphp

    @if (empty($isPdfDownload))
        <div class="no-print">
            <span>Pratinjau Cetak — <strong>{{ $travelOrder->code }}</strong></span>
            <div>
                @if (\Illuminate\Support\Facades\Route::has('crm.travel-orders.show'))
                    <a href="{{ route('crm.travel-orders.show', $travelOrder) }}" class="btn-toolbar">Kembali</a>
                @endif
                <button type="button" class="btn-toolbar btn-toolbar-primary" onclick="window.print()">Cetak / Simpan PDF</button>
            </div>
        </div>
    @endif

    <div class="sheet">
        <div class="doc-header">
            <h1 class="doc-title">Surat Jalan Operasional</h1>
            <div class="doc-code">No. {{ $travelOrder->code }}</div>
        </div>

        <div class="meta-box">
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Nama</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $staffName }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Jabatan</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $travelOrder->position ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Tanggal</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $formattedDate }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Keperluan</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $travelOrder->purpose ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section-heading">Daftar Berkas yang Diantar</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th style="width: 40%;">Debitur</th>
                    <th style="width: 22%;">Divisi</th>
                    <th>Tujuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($travelOrder->items as $item)
                    <tr class="{{ $item->is_urgent ? 'row-urgent' : '' }}">
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td>
                            <div class="debtor-name">{{ $item->customer->name ?? $item->customer_name }}</div>
                            @if (filled($item->info))
                                <div class="item-note">Catatan: {{ $item->info }}</div>
                            @endif
                            @if ($item->is_urgent)
                                <div class="urgent-tag">URGENT</div>
                            @endif
                        </td>
                        <td>{{ $item->division ?: ($travelOrder->division ?: '-') }}</td>
                        <td>{{ $item->destination ?: ($travelOrder->destination ?: '-') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b;">Belum ada daftar debitur.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="urgent-note"><span class="legend-box"></span>Baris berwarna merah bersifat URGENT</div>

        <p class="assignment-text">
            Petugas di atas ditugaskan untuk mengantar dokumen/berkas sebagaimana tercantum dalam daftar di atas kepada pihak tujuan sesuai penugasan perusahaan.
        </p>

        <div class="closing">
            <div class="issued">Tangerang Selatan, {{ $issuedDate }}</div>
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
        </div>
    </div>

    @if (request()->boolean('autoprint'))
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @endif
</body>
</html>
