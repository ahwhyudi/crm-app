<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\TravelOrder;
use App\Models\TravelOrderDeliveryProof;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TravelOrderController extends Controller
{
    /**
     * Susun query Surat Jalan sesuai filter pencarian, status, prioritas mendesak, dan rentang tanggal.
     */
    private function buildFilteredQuery(Request $request, bool $hasProofsTable, bool $withProofUploader = false)
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $urgentOnly = $request->boolean('urgent');
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $hasItemInfo = Schema::hasColumn('travel_order_items', 'info');

        $relations = ['items.customer', 'staffUser', 'creator'];
        if ($hasProofsTable) {
            $relations[] = $withProofUploader ? 'items.latestDeliveryProof.uploader' : 'items.latestDeliveryProof';
        }

        $query = TravelOrder::with($relations);

        if ($search !== '') {
            $like = '%' . Str::lower($search) . '%';
            $query->where(function ($q) use ($like, $hasItemInfo) {
                $q->whereRaw('LOWER(code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(staff_name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(position) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(purpose) LIKE ?', [$like])
                    ->orWhereRaw("LOWER(COALESCE(division, '')) LIKE ?", [$like])
                    ->orWhereRaw("LOWER(COALESCE(destination, '')) LIKE ?", [$like])
                    ->orWhereHas('items', function ($iq) use ($like, $hasItemInfo) {
                        $iq->whereRaw('LOWER(customer_name) LIKE ?', [$like])
                            ->orWhereRaw("LOWER(COALESCE(division, '')) LIKE ?", [$like])
                            ->orWhereRaw("LOWER(COALESCE(destination, '')) LIKE ?", [$like]);
                        if ($hasItemInfo) {
                            $iq->orWhereRaw("LOWER(COALESCE(info, '')) LIKE ?", [$like]);
                        }
                    });
            });
        }

        if (in_array($statusFilter, ['Dibuat', 'Dalam Perjalanan', 'Selesai', 'Dibatalkan'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($urgentOnly) {
            $query->whereHas('items', fn($iq) => $iq->where('is_urgent', true));
        }

        if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
            $query->whereDate('travel_date', '>=', $dateFrom);
        }

        if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
            $query->whereDate('travel_date', '<=', $dateTo);
        }

        return $query;
    }

    /**
     * Tampilkan daftar Surat Jalan Operasional beserta filter & data popup pembuatan.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $urgentOnly = $request->boolean('urgent');
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        $hasProofsTable = Schema::hasTable('travel_order_delivery_proofs');

        $travelOrders = $this->buildFilteredQuery($request, $hasProofsTable)
            ->orderByDesc('travel_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $totalOrders = TravelOrder::query()->count();
        $inTransitOrders = TravelOrder::query()->where('status', 'Dalam Perjalanan')->count();
        $completedOrders = TravelOrder::query()->where('status', 'Selesai')->count();
        $urgentOrders = TravelOrder::query()
            ->whereHas('items', fn($iq) => $iq->where('is_urgent', true))
            ->count();

        $staffUsers = User::query()
            ->when(Schema::hasColumn('users', 'is_active'), fn($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        $customers = Customer::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('crm.travel-orders.index', compact(
            'travelOrders',
            'totalOrders',
            'inTransitOrders',
            'completedOrders',
            'urgentOrders',
            'staffUsers',
            'customers',
            'search',
            'statusFilter',
            'urgentOnly',
            'dateFrom',
            'dateTo',
            'hasProofsTable'
        ));
    }

    /**
     * Ekspor data progress pekerjaan Surat Jalan ke Excel (.xlsx) atau fallback CSV.
     */
    public function export(Request $request)
    {
        /** @var User|null $actor */
        $actor = Auth::user();
        abort_unless($actor !== null, 401);
        abort_if(method_exists($actor, 'isOpsRole') && $actor->isOpsRole(), 403, 'Anda tidak memiliki izin mengekspor laporan.');

        $hasProofsTable = Schema::hasTable('travel_order_delivery_proofs');
        $orders = $this->buildFilteredQuery($request, $hasProofsTable, true)
            ->orderByDesc('travel_date')
            ->orderByDesc('id')
            ->get();

        $headers = [
            'No',
            'Nomor Surat Jalan',
            'Tanggal Surat Jalan',
            'Status Surat Jalan',
            'Progress Bukti',
            'Persentase Progress',
            'Nama Petugas',
            'Jabatan',
            'Keperluan',
            'Dibuat Oleh',
            'Kode Pelanggan',
            'Nama Pelanggan / Debitur',
            'Divisi',
            'Tujuan',
            'Catatan Tugas',
            'Prioritas',
            'Status Bukti Kirim',
            'Waktu Bukti Terkirim',
            'Diunggah Oleh',
            'Catatan Penerima (Ops)',
        ];

        $rows = [];
        $rowMeta = [];
        $no = 1;

        foreach ($orders as $order) {
            $itemTotal = $order->items->count();
            $proofDone = $hasProofsTable
                ? $order->items->filter(fn($it) => $it->latestDeliveryProof !== null)->count()
                : 0;
            $progressText = $itemTotal > 0 ? "{$proofDone}/{$itemTotal} Bukti" : '0/0 Bukti';
            $progressPct = $itemTotal > 0 ? (int) round(($proofDone / $itemTotal) * 100) . '%' : '0%';
            $travelDate = $order->travel_date
                ? \Carbon\Carbon::parse($order->travel_date)->format('d/m/Y')
                : '-';
            $staffName = $order->staffUser->name ?? $order->staff_name ?? '-';
            $creatorName = $order->creator->name ?? $order->created_by_name ?? '-';

            if ($order->items->isEmpty()) {
                $rows[] = [
                    (string) $no++,
                    $this->sanitizeSpreadsheetCell($order->code),
                    $travelDate,
                    $this->sanitizeSpreadsheetCell($order->status),
                    $progressText,
                    $progressPct,
                    $this->sanitizeSpreadsheetCell($staffName),
                    $this->sanitizeSpreadsheetCell($order->position),
                    $this->sanitizeSpreadsheetCell($order->purpose),
                    $this->sanitizeSpreadsheetCell($creatorName),
                    '-',
                    '-',
                    $this->sanitizeSpreadsheetCell($order->division ?: '-'),
                    $this->sanitizeSpreadsheetCell($order->destination ?: '-'),
                    '-',
                    'Normal',
                    'Belum Diunggah',
                    '-',
                    '-',
                    '-',
                ];
                $rowMeta[] = ['urgent' => false, 'done' => false];
                continue;
            }

            foreach ($order->items as $item) {
                $proof = $hasProofsTable ? $item->latestDeliveryProof : null;
                $customerName = $item->customer->name ?? $item->customer_name ?? '-';
                $customerCode = $item->customer->code ?? '-';
                $division = $item->division ?: ($order->division ?: '-');
                $destination = $item->destination ?: ($order->destination ?: '-');
                $taskNote = !empty($item->info) ? $item->info : '-';
                $priority = $item->is_urgent ? 'Mendesak' : 'Normal';
                $proofStatus = $proof ? 'Sudah Terkirim' : 'Belum Diunggah';
                $proofTime = ($proof && $proof->submitted_at)
                    ? \Carbon\Carbon::parse($proof->submitted_at)->format('d/m/Y H:i')
                    : '-';
                $uploaderName = $proof ? ($proof->uploader->name ?? $proof->uploaded_by_name ?? '-') : '-';
                $proofNotes = ($proof && !empty($proof->notes)) ? $proof->notes : '-';

                $rows[] = [
                    (string) $no++,
                    $this->sanitizeSpreadsheetCell($order->code),
                    $travelDate,
                    $this->sanitizeSpreadsheetCell($order->status),
                    $progressText,
                    $progressPct,
                    $this->sanitizeSpreadsheetCell($staffName),
                    $this->sanitizeSpreadsheetCell($order->position),
                    $this->sanitizeSpreadsheetCell($order->purpose),
                    $this->sanitizeSpreadsheetCell($creatorName),
                    $this->sanitizeSpreadsheetCell($customerCode),
                    $this->sanitizeSpreadsheetCell($customerName),
                    $this->sanitizeSpreadsheetCell($division),
                    $this->sanitizeSpreadsheetCell($destination),
                    $this->sanitizeSpreadsheetCell($taskNote),
                    $priority,
                    $proofStatus,
                    $proofTime,
                    $this->sanitizeSpreadsheetCell($uploaderName),
                    $this->sanitizeSpreadsheetCell($proofNotes),
                ];
                $rowMeta[] = ['urgent' => (bool) $item->is_urgent, 'done' => $proof !== null];
            }
        }

        $stamp = now()->format('Ymd-His');

        // if (class_exists(\ZipArchive::class)) {
        //     $xlsxPath = $this->buildXlsxFile($headers, $rows, $rowMeta);
        //     if ($xlsxPath !== null) {
        //         return response()->download(
        //             $xlsxPath,
        //             "laporan-progress-surat-jalan-{$stamp}.xlsx",
        //             [
        //                 'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        //                 'X-Content-Type-Options' => 'nosniff',
        //             ]
        //         )->deleteFileAfterSend(true);
        //     }
        // }
        if (class_exists(\ZipArchive::class)) {
            $xlsxPath = $this->buildXlsxFile($headers, $rows, $rowMeta);
            if ($xlsxPath !== null) {
                // Buang output nyasar (spasi/warning) biar nggak nempel ke file
                while (ob_get_level() > 0) {
                    ob_end_clean();
                }

                return response()->download(
                    $xlsxPath,
                    "laporan-progress-surat-jalan-{$stamp}.xlsx",
                    [
                        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'X-Content-Type-Options' => 'nosniff',
                    ]
                )->deleteFileAfterSend(true);
            }
        }

        return response()->streamDownload(function () use ($headers, $rows): void {
            $handle = fopen('php://output', 'wb');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, "laporan-progress-surat-jalan-{$stamp}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Amankan nilai sel spreadsheet dari formula injection & karakter kontrol ilegal XML.
     */
    private function sanitizeSpreadsheetCell(?string $value): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', (string) ($value ?? ''));
        $trimmed = ltrim($clean);
        if ($trimmed !== '' && $clean !== '-' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $clean;
        }

        return $clean;
    }

    /**
     * Bangun file .xlsx OOXML native tanpa paket eksternal.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string>>  $rows
     * @param  array<int, array{urgent: bool, done: bool}>  $rowMeta
     */
    private function buildXlsxFile(array $headers, array $rows, array $rowMeta): ?string
    {
        $tmpBase = tempnam(sys_get_temp_dir(), 'sj_xlsx_');
        if ($tmpBase === false) {
            return null;
        }
        $xlsxPath = $tmpBase . '.xlsx';
        @unlink($tmpBase);

        $zip = new \ZipArchive();
        if ($zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return null;
        }

        $colWidths = [6, 18, 16, 18, 16, 16, 22, 18, 34, 20, 16, 26, 20, 26, 28, 13, 18, 18, 22, 28];
        $colsXml = '<cols>';
        foreach ($colWidths as $idx => $width) {
            $colNum = $idx + 1;
            $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$width}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        $xmlEscape = static fn(string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $colLetter = static function (int $index): string {
            $letter = '';
            $n = $index + 1;
            while ($n > 0) {
                $mod = ($n - 1) % 26;
                $letter = chr(65 + $mod) . $letter;
                $n = intdiv($n - 1, 26);
            }

            return $letter;
        };

        $sheetData = '<row r="1" ht="24" customHeight="1">';
        foreach ($headers as $cIdx => $hText) {
            $ref = $colLetter($cIdx) . '1';
            $sheetData .= "<c r=\"{$ref}\" t=\"inlineStr\" s=\"1\"><is><t xml:space=\"preserve\">{$xmlEscape($hText)}</t></is></c>";
        }
        $sheetData .= '</row>';

        foreach ($rows as $rIdx => $row) {
            $excelRow = $rIdx + 2;
            $meta = $rowMeta[$rIdx] ?? ['urgent' => false, 'done' => false];
            $sheetData .= "<row r=\"{$excelRow}\">";
            foreach ($row as $cIdx => $cellVal) {
                $ref = $colLetter($cIdx) . $excelRow;
                $styleId = 0;
                if ($meta['urgent'] && $cIdx === 15) {
                    $styleId = 2;
                } elseif ($meta['done'] && $cIdx === 16) {
                    $styleId = 3;
                }
                $sheetData .= "<c r=\"{$ref}\" t=\"inlineStr\" s=\"{$styleId}\"><is><t xml:space=\"preserve\">{$xmlEscape((string)$cellVal)}</t></is></c>";
            }
            $sheetData .= '</row>';
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . $colsXml
            . '<sheetData>' . $sheetData . '</sheetData>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="10"/><color rgb="FF1F2937"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFB91C1C"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF19365B"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEAF5EF"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="4">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyAlignment="1" applyBorder="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Progress Surat Jalan" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $rootRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return $xlsxPath;
    }

    /**
     * Simpan Surat Jalan baru beserta daftar pelanggan, divisi, tujuan, dan status mendesak per baris.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'staff_user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['required', 'string', 'max:120'],
            'travel_date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.customer_name' => ['required', 'string', 'max:200'],
            'items.*.division' => ['required', 'string', 'max:120'],
            'items.*.destination' => ['required', 'string', 'max:255'],
            'items.*.info' => ['nullable', 'string', 'max:2000'],
            'items.*.is_urgent' => ['nullable', 'boolean'],
        ], [
            'staff_user_id.required' => 'Nama petugas wajib dipilih.',
            'position.required' => 'Jabatan wajib diisi.',
            'travel_date.required' => 'Tanggal surat jalan wajib diisi.',
            'purpose.required' => 'Keperluan wajib diisi.',
            'items.required' => 'Minimal pilih satu pelanggan.',
            'items.*.customer_name' => ['required', 'string', 'max:200'],
            'items.*.division.required' => 'Divisi wajib diisi untuk setiap pelanggan.',
            'items.*.destination.required' => 'Tujuan wajib diisi untuk setiap pelanggan.',
            'items.*.info.max' => 'Catatan pelanggan maksimal 2000 karakter.',
        ]);

        $staffUser = User::findOrFail($validated['staff_user_id']);
        $creator = Auth::user();

        $customerIdMap = $this->mapCustomerIds(collect($validated['items'])->pluck('customer_name'));

        $hasItemDivision = Schema::hasColumn('travel_order_items', 'division');
        $hasItemDestination = Schema::hasColumn('travel_order_items', 'destination');
        $hasItemInfo = Schema::hasColumn('travel_order_items', 'info');

        $travelOrder = DB::transaction(function () use (
            $validated,
            $staffUser,
            $creator,
            $customerIdMap,
            $hasItemDivision,
            $hasItemDestination,
            $hasItemInfo
        ): TravelOrder {
            $lastCode = TravelOrder::query()->lockForUpdate()->orderByDesc('id')->value('code');
            $nextNumber = 1;
            if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
                $nextNumber = ((int) $matches[1]) + 1;
            }
            $code = 'SJ-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $primaryCustomerId = $validated['source_customer_id']
                ?? $customerIdMap->get(Str::lower(trim($validated['items'][0]['customer_name'])));

            $divisionSummary = Str::limit(
                collect($validated['items'])->pluck('division')->map(fn($v) => trim((string) $v))->filter()->unique()->implode(', '),
                117,
                '...'
            );
            $destinationSummary = Str::limit(
                collect($validated['items'])->pluck('destination')->map(fn($v) => trim((string) $v))->filter()->unique()->implode(', '),
                252,
                '...'
            );

            $order = TravelOrder::create([
                'code' => $code,
                'customer_id' => $primaryCustomerId,
                'staff_user_id' => $staffUser->id,
                'staff_name' => $staffUser->name,
                'position' => trim($validated['position']),
                'travel_date' => $validated['travel_date'],
                'purpose' => trim($validated['purpose']),
                'division' => $divisionSummary !== '' ? $divisionSummary : '-',
                'destination' => $destinationSummary !== '' ? $destinationSummary : '-',
                'status' => 'Dibuat',
                'infoyy' => null,
                'created_by' => $creator?->id,
                'created_by_name' => $creator?->name ?? 'Administrator CRM',
            ]);

            $seenRows = [];
            foreach ($validated['items'] as $row) {
                $name = trim($row['customer_name']);
                $cid = $customerIdMap->get(Str::lower($name));
                $division = trim((string) $row['division']);
                $destination = trim((string) $row['destination']);
                $info = trim((string) ($row['info'] ?? ''));
                $dedupKey = Str::lower($name . '|' . $division . '|' . $destination . '|' . $info);

                if (isset($seenRows[$dedupKey])) {
                    continue;
                }
                $seenRows[$dedupKey] = true;

                $itemPayload = [
                    'customer_id' => $cid,
                    'customer_name' => $name,
                    'is_urgent' => (bool) ($row['is_urgent'] ?? false),
                ];

                if ($hasItemDivision) {
                    $itemPayload['division'] = $division;
                }
                if ($hasItemDestination) {
                    $itemPayload['destination'] = $destination;
                }
                if ($hasItemInfo) {
                    $itemPayload['info'] = $info !== '' ? $info : null;
                }

                $order->items()->create($itemPayload);
            }

            return $order;
        });

        return redirect()
            ->route('crm.travel-orders.index')
            ->with('success', "Surat Jalan {$travelOrder->code} berhasil dibuat.");
    }

    /**
     * Tampilkan halaman detail & cetak Surat Jalan.
     */
    public function show(TravelOrder $travelOrder): View
    {
        $hasProofsTable = Schema::hasTable('travel_order_delivery_proofs');
        $relations = ['items.customer', 'staffUser', 'creator', 'customer'];
        if ($hasProofsTable) {
            $relations[] = 'items.latestDeliveryProof.uploader';
        }

        $travelOrder->load($relations);

        return view('crm.travel-orders.show', compact('travelOrder', 'hasProofsTable'));
    }

    /**
     * Tampilkan gambar bukti serah terima berkas secara terautentikasi.
     */
    public function proofImage(TravelOrderDeliveryProof $proof): BinaryFileResponse
    {
        /** @var User|null $actor */
        $actor = Auth::user();
        abort_unless($actor !== null, 401);

        $proof->loadMissing('travelOrder');

        if (method_exists($actor, 'isOpsRole') && $actor->isOpsRole()) {
            abort_unless((int) ($proof->travelOrder?->staff_user_id) === (int) $actor->id, 403);
        }

        $baseDir = realpath(Storage::disk('local')->path('travel-order-proofs'));
        $realFile = realpath(Storage::disk('local')->path((string) $proof->file_path));

        abort_unless(
            $baseDir !== false
                && $realFile !== false
                && str_starts_with($realFile, $baseDir . DIRECTORY_SEPARATOR)
                && is_file($realFile),
            404
        );

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $safeMime = in_array($proof->mime_type, $allowedMimes, true) ? $proof->mime_type : 'image/jpeg';

        return response()->file($realFile, [
            'Content-Type' => $safeMime,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    /**
     * Cetak PDF Surat Jalan Operasional (mendukung DomPDF jika terpasang atau pratinjau cetak A4).
     */
    public function pdf(Request $request, TravelOrder $travelOrder)
    {
        $travelOrder->load(['items.customer', 'staffUser', 'creator', 'customer']);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class) && !$request->boolean('preview')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('crm.travel-orders.pdf', [
                'travelOrder' => $travelOrder,
                'isPdfDownload' => true,
            ])->setPaper('a4', 'portrait');

            return $pdf->stream('Surat-Jalan-Operasional-' . $travelOrder->code . '.pdf');
        }

        return view('crm.travel-orders.pdf', [
            'travelOrder' => $travelOrder,
            'isPdfDownload' => false,
        ]);
    }

    /**
     * Perbarui status atau isi Surat Jalan.
     */
    public function update(Request $request, TravelOrder $travelOrder): RedirectResponse
    {
        if ($request->has('status')) {
            $validated = $request->validate([
                'status' => ['required', 'in:Dibuat,Dalam Perjalanan,Selesai,Dibatalkan'],
            ]);

            $travelOrder->update(['status' => $validated['status']]);

            return back()->with('success', "Status Surat Jalan {$travelOrder->code} diperbarui menjadi {$validated['status']}.");
        }

        $validator = Validator::make($request->all(), [
            'staff_user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['required', 'string', 'max:120'],
            'travel_date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.customer_name' => ['required', 'string', 'max:200'],
            'items.*.division' => ['required', 'string', 'max:120'],
            'items.*.destination' => ['required', 'string', 'max:255'],
            'items.*.info' => ['nullable', 'string', 'max:2000'],
            'items.*.is_urgent' => ['nullable', 'boolean'],
        ]);

        // Error bag dipisah biar modal "Buat" nggak ikut kebuka
        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'editTravelOrder')
                ->with('edit_old', $request->except('_token', '_method'));
        }

        $validated = $validator->validated();
        $staffUser = User::findOrFail($validated['staff_user_id']);

        // Buang baris dobel (pelanggan + divisi + tujuan sama)
        $items = collect($validated['items'])
            ->unique(fn($r) => Str::lower(trim($r['customer_name']) . '|' . trim($r['division']) . '|' . trim($r['destination']) . '|' . trim($r['info'] ?? '')))
            ->values();

        $customerIdMap = $this->mapCustomerIds($items->pluck('customer_name'));
        $hasItemDivision = Schema::hasColumn('travel_order_items', 'division');
        $hasItemDestination = Schema::hasColumn('travel_order_items', 'destination');
        $hasItemInfo = Schema::hasColumn('travel_order_items', 'info');

        DB::transaction(function () use ($travelOrder, $validated, $staffUser, $items, $customerIdMap, $hasItemDivision, $hasItemDestination, $hasItemInfo) {
            $summary = fn(string $key, int $limit) => Str::limit(
                $items->pluck($key)->map(fn($v) => trim((string) $v))->filter()->unique()->implode(', '),
                $limit,
                '...'
            );

            $travelOrder->update([
                'customer_id' => $customerIdMap->contains($travelOrder->customer_id)
                    ? $travelOrder->customer_id
                    : $customerIdMap->get(Str::lower(trim($items->first()['customer_name']))),
                'staff_user_id' => $staffUser->id,
                'staff_name' => $staffUser->name,
                'position' => trim($validated['position']),
                'travel_date' => $validated['travel_date'],
                'purpose' => trim($validated['purpose']),
                'division' => $summary('division', 117),
                'destination' => $summary('destination', 252),
            ]);

            // Item lama dihapus, diganti sama isi form
            $travelOrder->items()->delete();

            foreach ($items as $row) {
                $info = trim((string) ($row['info'] ?? ''));
                $payload = [
                    'customer_id' => $customerIdMap->get(Str::lower(trim($row['customer_name']))),
                    'customer_name' => trim($row['customer_name']),
                    'is_urgent' => (bool) ($row['is_urgent'] ?? false),
                ];

                if ($hasItemDivision) {
                    $payload['division'] = trim($row['division']);
                }
                if ($hasItemDestination) {
                    $payload['destination'] = trim($row['destination']);
                }
                if ($hasItemInfo) {
                    $payload['info'] = $info !== '' ? $info : null;
                }

                $travelOrder->items()->create($payload);
            }
        });

        return back()->with('success', "Surat Jalan {$travelOrder->code} berhasil diperbarui.");
    }

    /**
     * Hapus Surat Jalan.
     */
    public function destroy(TravelOrder $travelOrder): RedirectResponse
    {
        $code = $travelOrder->code;
        $travelOrder->delete();

        return redirect()
            ->route('crm.travel-orders.index')
            ->with('success', "Surat Jalan {$code} berhasil dihapus.");
    }

    // nama (lowercase) => id, cuma kalau namanya cocok ke tepat 1 pelanggan
    private function mapCustomerIds(Collection $names): Collection
    {
        $names = $names->map(fn($n) => Str::lower(trim($n)))->unique()->values();

        return Customer::query()
            ->whereIn(DB::raw('LOWER(name)'), $names)
            ->get(['id', 'name'])
            ->groupBy(fn($c) => Str::lower(trim($c->name)))
            ->filter(fn($group) => $group->count() === 1)
            ->map(fn($group) => $group->first()->id);
    }
}
