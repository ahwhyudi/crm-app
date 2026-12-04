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
                <?php $__empty_1 = true; $__currentLoopData = $customer->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="font-mono-code small"><?php echo e($doc->file_number ?? ('BERKAS-' . str_pad((string) $doc->id, 4, '0', STR_PAD_LEFT))); ?></td>
                        <td class="fw-medium"><?php echo e($doc->title); ?></td>
                        <td><?php echo e($doc->category ?? $doc->document_type ?? '—'); ?></td>
                        <td class="small text-secondary"><?php echo e($doc->uploaded_at ? \Carbon\Carbon::parse($doc->uploaded_at)->translatedFormat('d F Y') : '—'); ?></td>
                        <td><span class="sn-badge sn-badge-info"><?php echo e($doc->status ?? 'Tersedia'); ?></span></td>
                        <td class="text-end">
                            <?php if(!empty($doc->file_path)): ?>
                                <a href="<?php echo e(asset('storage/' . $doc->file_path)); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-file-text me-1"></i> Lihat Berkas
                                </a>
                            <?php else: ?>
                                <span class="text-secondary small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada dokumen tersimpan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\Users\Lenovo\Desktop\New folder\crm-app\resources\views/crm/customers/partials/documents-table.blade.php ENDPATH**/ ?>