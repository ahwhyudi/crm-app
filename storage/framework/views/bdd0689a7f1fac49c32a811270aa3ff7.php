<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan Operasional</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 4cm 3cm 3cm 3cm;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            color: #1e293b;
            background: #ffffff;
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.5;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 4cm 3cm 3cm 3cm;
            background: #ffffff;
            /* border: 1px solid #dbe2ea; */
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        }

        /* Header Dokumen Formal */
        .document-header {
            padding-bottom: 14px;
            margin-bottom: 20px;
            text-align: center;
            border-bottom: 3px double #172b4d;
        }

        .document-kicker {
            margin: 0 0 4px;
            color: #475569;
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .document-title {
            margin: 0;
            color: #0f172a;
            font-size: 15.5pt;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .document-number {
            display: inline-block;
            margin-top: 7px;
            padding: 3px 12px;
            color: #1e293b;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 2px;
            font-size: 9pt;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Judul Bagian */
        .section {
            margin-bottom: 18px;
        }

        .section-title {
            margin: 0 0 8px;
            padding-bottom: 4px;
            color: #172b4d;
            border-bottom: 1px solid #cbd5e1;
            font-size: 9.5pt;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        /* Tabel Informasi Penugasan */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-table td {
            padding: 4px 2px;
            vertical-align: top;
            font-size: 9.5pt;
        }

        .meta-label {
            width: 118px;
            color: #334155;
            font-weight: 600;
        }

        .meta-colon {
            width: 14px;
            color: #64748b;
            text-align: center;
        }

        .meta-value {
            color: #0f172a;
            font-weight: 500;
        }

        /* Tabel Daftar Berkas */
        .items-table {
            width: 100%;
            margin-bottom: 8px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .items-table th {
            padding: 8px 7px;
            color: #ffffff;
            background: #172b4d;
            border: 1px solid #172b4d;
            font-size: 8.5pt;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-align: left;
            text-transform: uppercase;
        }

        .items-table td {
            padding: 7.5px 7px;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            font-size: 9pt;
            line-height: 1.45;
            vertical-align: top;
            word-wrap: break-word;
        }

        .items-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        .items-table .col-no {
            width: 32px;
            text-align: center;
        }

        .items-table .col-customer {
            width: 28%;
        }

        .items-table .col-division {
            width: 18%;
        }

        .items-table .col-destination {
            width: 22%;
        }

        .items-table .col-info {
            width: 25%;
        }

        .customer-name {
            color: #0f172a;
            font-weight: 700;
        }

        .row-urgent td {
            color: #991b1b !important;
            background: #fef2f2 !important;
            border-color: #fecaca;
        }

        .row-urgent .customer-name {
            color: #991b1b;
        }

        .urgent-note {
            margin: 6px 0 0;
            color: #991b1b;
            font-size: 8.5pt;
            font-weight: 600;
        }

        .urgent-mark {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 6px;
            vertical-align: middle;
            background: #dc2626;
            border-radius: 50%;
        }

        /* Pernyataan Penugasan */
        .assignment {
            margin: 18px 0 22px;
            padding: 10px 13px;
            color: #334155;
            background: #f8fafc;
            border-left: 3px solid #172b4d;
            text-align: justify;
            font-size: 9.25pt;
            line-height: 1.55;
        }

        /* Blok Penerbitan & Tanda Tangan */
        .signoff-wrapper {
            page-break-inside: avoid;
        }

        .issued-table {
            margin: 0 0 22px auto;
            border-collapse: collapse;
        }

        .issued-table td {
            padding: 2px 3px;
            color: #334155;
            font-size: 9.5pt;
        }

        .issued-label {
            width: 92px;
            font-weight: 600;
        }

        .issued-colon {
            width: 12px;
            text-align: center;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-table td {
            width: 50%;
            padding: 0 16px;
            text-align: center;
            vertical-align: top;
            color: #334155;
            font-size: 9.5pt;
        }

        .signature-role {
            margin-bottom: 58px;
        }

        .signature-name {
            display: inline-block;
            min-width: 170px;
            padding-top: 5px;
            border-top: 1px solid #475569;
            color: #0f172a;
            font-weight: 700;
        }

        @media print {

            html,
            body {
                margin: 0;
                padding: 0;
                background: #ffffff;
            }

            .sheet {
                width: auto;
                min-height: 0;
                margin: 0;
                padding: 0;
                border: 0;
                box-shadow: none;
            }
        }

        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        .sheet {
            width: auto;
            max-width: 210mm;
            min-height: 0;
            padding: 15mm;
        }

        .items-table {
            width: 100%;
            max-width: 100%;
        }

        @media screen and (max-width: 760px) {
            .sheet {
                padding: 20px 14px;
            }
        }

        @media print {

            html,
            body {
                width: auto;
                background: #fff;
            }

            .sheet {
                width: auto;
                max-width: 100%;
                margin: 0;
                padding: 0;
                border: 0;
                box-shadow: none;
            }
        }

        .items-table .col-no {
            width: 6%;
        }

        .items-table .col-customer {
            width: 27%;
        }

        .items-table .col-division {
            width: 18%;
        }

        .items-table .col-destination {
            width: 24%;
        }

        .items-table .col-info {
            width: 25%;
        }

        .items-table th.col-no,
        .items-table td.col-no {
            padding-left: 3px;
            padding-right: 3px;
            text-align: center;
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <?php
        $staffName = $travelOrder->staffUser->name ?? ($travelOrder->staff_name ?? '-');
        $creatorName = $travelOrder->creator->name ?? ($travelOrder->created_by_name ?? '-');
        $formattedDate = $travelOrder->travel_date
            ? \Carbon\Carbon::parse($travelOrder->travel_date)->locale('id')->translatedFormat('d F Y')
            : '-';
        $issuedDate = $travelOrder->created_at
            ? \Carbon\Carbon::parse($travelOrder->created_at)->locale('id')->translatedFormat('d F Y')
            : ($formattedDate !== '-'
                ? $formattedDate
                : '-');
    ?>

    <?php if(empty($isPdfDownload)): ?>
        <div class="no-print">
            <span style="font-size: 11px; color: #64748b;">
                Pratinjau dokumen <strong><?php echo e($travelOrder->code); ?></strong>
            </span>
            <div class="no-print-actions">
                <?php if(\Illuminate\Support\Facades\Route::has('crm.travel-orders.show')): ?>
                    <a href="<?php echo e(route('crm.travel-orders.show', $travelOrder)); ?>" class="btn-toolbar">Kembali</a>
                <?php endif; ?>
                <button type="button" class="btn-toolbar btn-toolbar-primary" onclick="window.print()">Cetak / Simpan
                    PDF</button>
            </div>
        </div>
    <?php endif; ?>

    <main class="sheet">
        <header class="document-header">
            <div class="document-kicker">Dokumen Penugasan Operasional</div>
            <h1 class="document-title">Surat Jalan Operasional</h1>
            <div class="document-number">Nomor: <?php echo e($travelOrder->code); ?></div>
        </header>

        <section class="section">
            <h2 class="section-title">A. Informasi Penugasan</h2>
            <table class="meta-table">
                <tbody>
                    <tr>
                        <td class="meta-label">Nama Petugas</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value"><?php echo e(strtoupper($staffName)); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label">Jabatan</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value"><?php echo e(strtoupper($travelOrder->position ?? '-')); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label">Tanggal Tugas</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value"><?php echo e($formattedDate); ?>

                    </tr>
                    <tr>
                        <td class="meta-label">Keperluan</td>
                        <td class="meta-colon">:</td>
                        <td class="meta-value"><?php echo e($travelOrder->purpose ?? '-'); ?></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section class="section">
            <h2 class="section-title">B. Daftar Berkas yang Diantar</h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th class="col-no">No.</th>
                        <th class="col-customer">Debitur / Pelanggan</th>
                        <th class="col-info">Jenis Dokumen</th>
                        <th class="col-division">Divisi</th>
                        <th class="col-destination">Tujuan</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $travelOrder->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="<?php echo e($item->is_urgent ? 'row-urgent' : ''); ?>">
                            <td class="col-no"><?php echo e($index + 1); ?></td>
                            <td><span
                                    class="customer-name"><?php echo e(strtoupper($item->customer->name ?? ($item->customer_name ?? '-'))); ?></span>
                            </td>
                            <td>
                                <?php echo e(strtoupper($item->info ?? '-')); ?>

                            </td>
                            <td><?php echo e(strtoupper($item->division ?: ($travelOrder->division ?: '-'))); ?></td>
                            <td><?php echo e(strtoupper($item->destination ?: ($travelOrder->destination ?: '-'))); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b;">Belum ada daftar berkas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="urgent-note"><span class="urgent-mark"></span>Baris berwarna merah menandakan berkas bersifat
                mendesak (urgent).</div>
        </section>

        <p class="assignment">
            Petugas yang tercantum di atas diberikan tugas untuk mengantarkan dokumen atau berkas sebagaimana tertera
            dalam daftar kepada pihak tujuan, sesuai dengan penugasan dan ketentuan perusahaan.
        </p>

        <div class="signoff-wrapper">
            <table class="issued-table">
                <tbody>

                    <tr>
                        <td class="issued-label">Dikeluarkan di</td>
                        <td class="issued-colon">:</td>
                        <td>Tangerang Selatan</td>
                    </tr>
                    <tr>
                        <td class="issued-label">Tanggal</td>
                        <td class="issued-colon">:</td>
                        <td><?php echo e($issuedDate); ?></td>
                    </tr>
                </tbody>
            </table>

            <table class="signature-table">
                <tbody>

                    <tr>
                        <td>
                            <div class="signature-role">Dikirim oleh,</div>
                            <div class="signature-name"><?php echo e(strtoupper($staffName)); ?></div>
                        </td>
                        <td>
                            <div class="signature-role">Diserahkan oleh,</div>
                            <div class="signature-name"><?php echo e(strtoupper($creatorName)); ?></div>
                        </td>
                </tbody>
                </tr>
            </table>
        </div>
    </main>

    <?php if(request()->boolean('autoprint')): ?>
        <script>
            window.addEventListener('load', function() {
                window.print();
            });
        </script>
    <?php endif; ?>
</body>

</html>
<?php /**PATH C:\Users\Lenovo\Desktop\dnw crm\crm-app\resources\views/crm/travel-orders/pdf.blade.php ENDPATH**/ ?>