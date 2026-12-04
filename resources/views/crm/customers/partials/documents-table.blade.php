<div class="card">
    <div class="card-header">
        <h2 class="card-title mb-0">Arsip Dokumen &amp; Berkas Akta</h2>
    </div>
    <div class="table-responsive">
        <table class="table sn-table">
            <thead>
                <tr>
                    <th>Nomor Berkas</th>
                    <th>Nama Dokumen</th>
                    <th>Kategori</th>
                    <th>Tanggal Unggah</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customer->documents as $doc)
                    <tr>
                        <td class="font-mono-code small">{{ $doc->file_number ?? ('BERKAS-' . str_pad((string) $doc->id, 4, '0', STR_PAD_LEFT)) }}</td>
                        <td class="fw-medium">{{ $doc->title }}</td>
                        <td>{{ $doc->category ?? $doc->document_type ?? '—' }}</td>
                        <td class="small text-secondary">{{ $doc->uploaded_at ? \Carbon\Carbon::parse($doc->uploaded_at)->translatedFormat('d F Y') : '—' }}</td>
                        <td><span class="sn-badge sn-badge-info">{{ $doc->status ?? 'Tersedia' }}</span></td>
                        <td class="text-end">
                            @if (!empty($doc->file_path))
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-file-text me-1"></i> Lihat Berkas
                                </a>
                            @else
                                <span class="text-secondary small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada dokumen tersimpan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
