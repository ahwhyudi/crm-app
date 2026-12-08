
<div class="modal fade" id="modalEditTravelOrder" tabindex="-1" aria-labelledby="modalEditTravelOrderTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="" id="formEditTravelOrder" class="modal-content">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="_edit_id" id="sjEditId">

            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="modalEditTravelOrderTitle">Edit Surat Jalan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body bg-light-subtle">
                <?php if($errors->editTravelOrder->any()): ?>
                    <div class="alert alert-danger small" id="sjEditErrors">
                        <ul class="mb-0 ps-3">
                            <?php $__currentLoopData = $errors->editTravelOrder->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card mb-3">
                    <div class="card-header py-2.5">
                        <h3 class="card-title h6 mb-0">1. Informasi Petugas &amp; Keperluan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="sjEditStaff" class="form-label small fw-semibold">Nama Petugas <span
                                        class="text-danger">*</span></label>
                                <select name="staff_user_id" id="sjEditStaff" class="form-select" required>
                                    <?php $__currentLoopData = $staffUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($usr->id); ?>"
                                            data-role="<?php echo e($usr->role ?? 'Staf Notaris'); ?>"><?php echo e($usr->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="sjEditPosition" class="form-label small fw-semibold">Jabatan <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="position" id="sjEditPosition" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="sjEditDate" class="form-label small fw-semibold">Tanggal <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="travel_date" id="sjEditDate" class="form-control" required>
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="sjEditPurpose" class="form-label small fw-semibold">Keperluan <span
                                        class="text-danger">*</span></label>
                                <textarea name="purpose" id="sjEditPurpose" rows="2" class="form-control" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-0">
                    <div class="card-header py-2.5 d-flex align-items-center justify-content-between gap-2">
                        <h3 class="card-title h6 mb-0">2. Pelanggan, Divisi &amp; Tujuan Pengantaran</h3>
                        <button type="button" id="btnAddSjEditRow" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Tambah Pelanggan
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="sjEditRows" class="d-flex flex-column gap-2"></div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('modalEditTravelOrder');
            const form = document.getElementById('formEditTravelOrder');
            const rowsWrap = document.getElementById('sjEditRows');
            const tpl = document.getElementById('sjCustomerRowTemplate');
            const staff = document.getElementById('sjEditStaff');
            const position = document.getElementById('sjEditPosition');
            if (!modalEl || !form || !rowsWrap || !tpl) return;

            let nextIndex = 0;

            function refreshRemoveButtons() {
                const rows = rowsWrap.querySelectorAll('.js-sj-customer-row');
                rows.forEach(function(row) {
                    row.querySelector('.js-remove-sj-row').classList.toggle('d-none', rows.length <= 1);
                });
            }

            function addRow(item) {
                const idx = nextIndex++;
                const row = tpl.content.firstElementChild.cloneNode(true);

                row.querySelectorAll('[name]').forEach(function(el) {
                    el.name = el.name.replace('__INDEX__', idx);
                });

                // ID dibedain biar nggak bentrok sama modal create
                const urgent = row.querySelector('input[type="checkbox"]');
                urgent.id = 'sjEditUrgent_' + idx;
                row.querySelector('.form-check-label').htmlFor = urgent.id;

                if (item) {
                    const field = function(key) {
                        return row.querySelector('[name="items[' + idx + '][' + key + ']"]:not([type="hidden"])');
                    };
                    field('customer_name').value = item.customer_name ?? '';
                    field('division').value = item.division ?? '';
                    field('destination').value = item.destination ?? '';
                    field('info').value = item.info ?? '';
                    urgent.checked = String(item.is_urgent) === '1' || item.is_urgent === true;
                }

                rowsWrap.appendChild(row);
                refreshRemoveButtons();
            }

            function fillForm(data) {
                form.action = data.action;
                document.getElementById('sjEditId').value = data.id;
                document.getElementById('modalEditTravelOrderTitle').textContent = 'Edit Surat Jalan ' + data.code;

                // Petugas lama yang sudah nonaktif tetap dimunculkan
                if (!staff.querySelector('option[value="' + Number(data.staff_user_id) + '"]')) {
                    staff.add(new Option(data.staff_name, data.staff_user_id));
                }
                staff.value = data.staff_user_id;
                position.value = data.position ?? '';
                document.getElementById('sjEditDate').value = data.travel_date ?? '';
                document.getElementById('sjEditPurpose').value = data.purpose ?? '';

                rowsWrap.innerHTML = '';
                nextIndex = 0;
                const items = Object.values(data.items || {});
                if (items.length) {
                    items.forEach(addRow);
                } else {
                    addRow();
                }
            }

            document.querySelectorAll('.js-edit-sj').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    document.getElementById('sjEditErrors')?.remove();
                    fillForm(JSON.parse(btn.dataset.order));
                });
            });

            document.getElementById('btnAddSjEditRow').addEventListener('click', function() {
                addRow();
            });

            rowsWrap.addEventListener('click', function(e) {
                const btn = e.target.closest('.js-remove-sj-row');
                if (!btn || rowsWrap.children.length <= 1) return;
                btn.closest('.js-sj-customer-row').remove();
                refreshRemoveButtons();
            });

            staff.addEventListener('change', function() {
                const role = staff.selectedOptions[0]?.dataset.role;
                if (role) position.value = role;
            });

            // Kalau validasi gagal, buka lagi modalnya dengan input terakhir
            const failed = <?php echo json_encode(session('edit_old'), 15, 512) ?>;
            if (failed && window.bootstrap) {
                const btn = Array.from(document.querySelectorAll('.js-edit-sj')).find(function(el) {
                    return String(JSON.parse(el.dataset.order).id) === String(failed._edit_id);
                });
                if (btn) {
                    fillForm(Object.assign(JSON.parse(btn.dataset.order), failed));
                    window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            }
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\Users\Lenovo\Desktop\dnw crm\crm-app\resources\views/crm/travel-orders/components/modal-edit-surat-jalan.blade.php ENDPATH**/ ?>