

 

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Manajemen Data Kelas</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('admin.kelas.create')); ?>" class="btn btn-primary mb-3">Tambah Kelas Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Tahun Ajaran</th>
                <th>Mustahiq</th> 
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($k->nama_kelas); ?></td>
                <td><?php echo e($k->tahun_ajaran); ?></td>
                
                <td><?php echo e($k->ustadz->nama_lengkap ?? 'Belum Ditentukan'); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.kelas.show', ['kelas' => $k->id])); ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="<?php echo e(route('admin.kelas.edit', ['kelas' => $k->id])); ?>" class="btn btn-sm btn-warning">Edit</a>
                    
                    <a href="<?php echo e(route('admin.kelas.atur_hafalan_form', $k->id)); ?>" class="btn btn-primary btn-sm">Atur Hafalan</a> 
                    <form action="<?php echo e(route('admin.kelas.destroy', ['kelas' => $k->id])); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5">Tidak ada data kelas.</td> 
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php echo e($kelas->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/admin/kelas/index.blade.php ENDPATH**/ ?>