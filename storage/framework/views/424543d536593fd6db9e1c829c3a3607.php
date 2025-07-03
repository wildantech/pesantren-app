

<?php $__env->startSection('title', 'Input Nilai: ' . $mapel->nama_mapel); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Input Nilai untuk Mata Pelajaran: <?php echo e($mapel->nama_mapel); ?></h1>
    <p class="mb-4 text-gray-600">
        Tahun Ajaran: <strong><?php echo e($currentTahunAjaran); ?></strong>, Semester: <strong><?php echo e($currentSemester); ?></strong>
    </p>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Santri & Form Penilaian</h6>
            <a href="<?php echo e(route('ustadz.nilai.index')); ?>" class="btn btn-secondary btn-sm">Kembali ke Daftar Mapel</a>
        </div>
        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('ustadz.nilai.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="mata_pelajaran_id" value="<?php echo e($mapel->id); ?>">
                <input type="hidden" name="current_tahun_ajaran" value="<?php echo e($currentTahunAjaran); ?>">
                <input type="hidden" name="current_semester" value="<?php echo e($currentSemester); ?>">

                <p class="text-muted mb-4">Isi nilai Hafalan, Pembacaan, Pemahaman, serta catatan Ustadz. Anda tidak harus mengisi semua kolom untuk menyimpan.</p>

                <?php if($santri->isEmpty()): ?>
                    <div class="alert alert-info text-center">
                        Tidak ada santri yang ditemukan untuk mata pelajaran ini di kelas Anda.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Santri</th>
                                    <th>Kelas</th>
                                    <th>Hafalan</th>
                                    <th>Pembacaan</th>
                                    <th>Pemahaman</th>
                                    <th>Catatan Ustadz</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $santri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        // Ambil data nilai yang sudah ada untuk santri ini
                                        $currentNilai = $existingNilai->get($s->id);
                                    ?>
                                    <tr>
                                        <td><?php echo e($loop->iteration); ?></td>
                                        <td><?php echo e($s->nama_lengkap); ?></td>
                                        <td><?php echo e($s->kelas->nama_kelas ?? 'N/A'); ?></td>
                                        
                                        <td>
                                            <input type="number"
                                                   class="form-control form-control-sm <?php $__errorArgs = ['nilai_santri.' . $s->id . '.nilai_hafalan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                   name="nilai_santri[<?php echo e($s->id); ?>][nilai_hafalan]"
                                                   value="<?php echo e(old('nilai_santri.' . $s->id . '.nilai_hafalan', $currentNilai ? $currentNilai->nilai_hafalan : '')); ?>"
                                                   placeholder="Hafalan"
                                                   min="0" max="100">
                                            <?php $__errorArgs = ['nilai_santri.' . $s->id . '.nilai_hafalan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </td>
                                        
                                        <td>
                                            <input type="number"
                                                   class="form-control form-control-sm <?php $__errorArgs = ['nilai_santri.' . $s->id . '.nilai_pembacaan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                   name="nilai_santri[<?php echo e($s->id); ?>][nilai_pembacaan]"
                                                   value="<?php echo e(old('nilai_santri.' . $s->id . '.nilai_pembacaan', $currentNilai ? $currentNilai->nilai_pembacaan : '')); ?>"
                                                   placeholder="Pembacaan"
                                                   min="0" max="100">
                                            <?php $__errorArgs = ['nilai_santri.' . $s->id . '.nilai_pembacaan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </td>
                                        
                                        <td>
                                            <input type="number"
                                                   class="form-control form-control-sm <?php $__errorArgs = ['nilai_santri.' . $s->id . '.nilai_pemahaman'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                   name="nilai_santri[<?php echo e($s->id); ?>][nilai_pemahaman]"
                                                   value="<?php echo e(old('nilai_santri.' . $s->id . '.nilai_pemahaman', $currentNilai ? $currentNilai->nilai_pemahaman : '')); ?>"
                                                   placeholder="Pemahaman"
                                                   min="0" max="100">
                                            <?php $__errorArgs = ['nilai_santri.' . $s->id . '.nilai_pemahaman'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </td>
                                        
                                        <td>
                                            <textarea class="form-control form-control-sm <?php $__errorArgs = ['nilai_santri.' . $s->id . '.catatan_ustadz'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                      name="nilai_santri[<?php echo e($s->id); ?>][catatan_ustadz]"
                                                      placeholder="Catatan untuk Santri"><?php echo e(old('nilai_santri.' . $s->id . '.catatan_ustadz', $currentNilai ? $currentNilai->catatan_ustadz : '')); ?></textarea>
                                            <?php $__errorArgs = ['nilai_santri.' . $s->id . '.catatan_ustadz'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-save"></i>
                            </span>
                            <span class="text">Simpan Nilai</span>
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/nilai/input_nilai_by_mapel.blade.php ENDPATH**/ ?>