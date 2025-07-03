

<?php
    function warnaKartu($namaMapel) {
        $warnaList = ['primary', 'success', 'info', 'warning', 'danger', 'secondary', 'dark'];
        $index = crc32(strtolower($namaMapel)) % count($warnaList);
        return $warnaList[$index];
    }
?>

<?php $__env->startSection('title', 'Pengajuan & Riwayat Perizinan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Pengajuan dan Riwayat Perizinan Saya</h1>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Ajukan Perizinan Per Mapel</h6>
        </div>
        <div class="card-body">
            <?php if($santri): ?>
                <form method="GET" action="<?php echo e(route('santri.perizinan')); ?>" class="mb-4">
                    <div class="form-row">
                        <div class="col">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai_izin" class="form-control" value="<?php echo e(request('tanggal_mulai_izin')); ?>" required>
                        </div>
                        <div class="col">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai_izin" class="form-control" value="<?php echo e(request('tanggal_selesai_izin')); ?>" required>
                        </div>
                        <div class="col d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Tampilkan Jadwal</button>
                        </div>
                    </div>
                </form>

                <?php if($jadwalDalamRentang->isNotEmpty()): ?>
                <form method="POST" action="<?php echo e(route('santri.perizinan.storeMapel')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="tanggal_mulai_izin" value="<?php echo e(request('tanggal_mulai_izin')); ?>">
                    <input type="hidden" name="tanggal_selesai_izin" value="<?php echo e(request('tanggal_selesai_izin')); ?>">

                    <div class="form-group">
                        <label>Alasan Izin:</label>
                        <textarea name="alasan_izin" class="form-control" rows="3" required><?php echo e(old('alasan_izin')); ?></textarea>
                        <?php $__errorArgs = ['alasan_izin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <?php $__currentLoopData = $jadwalDalamRentang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tanggal => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="mb-4">
                            <h5 class="font-weight-bold">
                                <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('l, d M Y')); ?>

                            </h5>
                            <div class="row">
                                <?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $warna = warnaKartu($jadwal->mataPelajaran->nama_mapel); ?>
                                    <div class="col-md-6">
                                        <div class="card bg-<?php echo e($warna); ?> text-white shadow-sm h-100 mb-3">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="custom-control custom-checkbox mr-3">
                                                        <input type="checkbox" name="jadwal_ids[]" value="<?php echo e($jadwal->id); ?>" class="custom-control-input" id="jadwal_<?php echo e($jadwal->id); ?>">
                                                        <label class="custom-control-label" for="jadwal_<?php echo e($jadwal->id); ?>"></label>
                                                    </div>
                                                    <div>
                                                        <h6 class="font-weight-bold mb-1">
                                                            <?php echo e($jadwal->mataPelajaran->nama_mapel); ?>

                                                        </h6>
                                                        <p class="mb-0">
                                                            <span class="badge badge-light">Jam ke-<?php echo e($jadwal->jam_ke); ?></span><br>
                                                            <small>Pengampu: <?php echo e($jadwal->ustadz->nama_lengkap ?? '-'); ?></small>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <button type="submit" class="btn btn-success mt-3">Ajukan Izin Mapel</button>
                </form>
                <?php elseif(request()->filled(['tanggal_mulai_izin', 'tanggal_selesai_izin'])): ?>
                    <div class="alert alert-warning mt-3">Tidak ada jadwal ditemukan dalam rentang tanggal tersebut.</div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-warning">Data santri tidak ditemukan untuk akun ini.</div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Perizinan</h6>
        </div>
        <div class="card-body">
            <?php if($semuaPerizinan->isEmpty()): ?>
                <div class="alert alert-info text-center">Belum ada riwayat perizinan.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal Pengajuan</th>
                                <th>Jenis Izin</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Alasan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $semuaPerizinan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $izin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e(\Carbon\Carbon::parse($izin->tanggal_pengajuan)->format('d-m-Y')); ?></td>
                                    <td><?php echo e($izin->jenis_izin); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($izin->tanggal_mulai_izin)->format('d-m-Y')); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($izin->tanggal_selesai_izin)->format('d-m-Y')); ?></td>
                                    <td><?php echo e($izin->alasan_izin); ?></td>
                                    <td><?php echo e($izin->status_persetujuan); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="<?php echo e(route('santri.dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<style>
    .custom-control-input ~ .custom-control-label::before {
        height: 1.5rem;
        width: 1.5rem;
        border-radius: 0.3rem;
        border: 2px solid rgba(255,255,255,0.8);
        background-color: rgba(255,255,255,0.1);
    }

    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #ffffff;
        border-color: #28a745;
    }

    .card .badge-light {
        color: #333;
    }
</style>

<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/santri/perizinan.blade.php ENDPATH**/ ?>