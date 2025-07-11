 

<?php $__env->startSection('title', 'Daftar Pengajuan Izin Santri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">
    <h3 class="text-3xl font-bold text-gray-800 mb-6 text-center">Daftar Pengajuan Izin Santri</h3>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-md rounded-lg p-6">
        <?php if($perizinan->count()): ?>
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tl-lg">Nama Santri</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kelas</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tanggal Pengajuan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Alasan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__currentLoopData = $perizinan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800"><?php echo e($p->santri->nama_lengkap ?? '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e($p->santri->kelas->nama_kelas ?? '-'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo e(\Carbon\Carbon::parse($p->tanggal_pengajuan)->translatedFormat('d M Y')); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($p->alasan_izin); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <?php
                                        $statusClass = '';
                                        switch($p->status_persetujuan) {
                                            case 'Disetujui':
                                                $statusClass = 'bg-green-100 text-green-800';
                                                break;
                                            case 'Ditolak':
                                                $statusClass = 'bg-red-100 text-red-800';
                                                break;
                                            case 'Pending':
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                break;
                                        }
                                    ?>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo e($statusClass); ?>">
                                        <?php echo e($p->status_persetujuan); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        
                                        <button type="button"
                                                class="btn-action bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition duration-300 ease-in-out transform hover:scale-105"
                                                data-id="<?php echo e($p->id); ?>"
                                                data-status="Disetujui"
                                                data-action="<?php echo e(route('ustadz.perizinan.setujui', $p->id)); ?>"
                                                data-message="Setujui izin ini?">
                                            Setujui
                                        </button>

                                        
                                        <button type="button"
                                                class="btn-action bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg text-xs transition duration-300 ease-in-out transform hover:scale-105"
                                                data-id="<?php echo e($p->id); ?>"
                                                data-status="Ditolak"
                                                data-action="<?php echo e(route('ustadz.perizinan.setujui', $p->id)); ?>"
                                                data-message="Tolak izin ini?">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative text-center" role="alert">
                Tidak ada pengajuan izin yang menunggu persetujuan.
            </div>
        <?php endif; ?>
    </div>
</div>


<div id="confirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h4 class="text-lg font-bold text-gray-800 mb-4" id="modalTitle">Konfirmasi Aksi</h4>
        <p class="text-gray-700 mb-6" id="modalMessage">Apakah Anda yakin ingin melakukan aksi ini?</p>
        <form id="modalForm" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_method" value="POST"> 
            <input type="hidden" name="status_persetujuan" id="modalStatusInput">
            <div class="flex justify-end space-x-3">
                <button type="button" id="cancelButton" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400 transition">Batal</button>
                <button type="submit" id="confirmButton" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">Konfirmasi</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('confirmationModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalForm = document.getElementById('modalForm');
        const modalStatusInput = document.getElementById('modalStatusInput');
        const cancelButton = document.getElementById('cancelButton');
        const actionButtons = document.querySelectorAll('.btn-action');

        actionButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const status = this.dataset.status;
                const actionUrl = this.dataset.action;
                const message = this.dataset.message;

                modalTitle.textContent = `Konfirmasi ${status === 'Disetujui' ? 'Persetujuan' : 'Penolakan'}`;
                modalMessage.textContent = message;
                modalForm.action = actionUrl;
                modalStatusInput.value = status;
                modal.classList.remove('hidden');
            });
        });

        cancelButton.addEventListener('click', function() {
            modal.classList.add('hidden');
        });

        // Optional: Close modal if clicking outside
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tailwind', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pesantren-app\resources\views/ustadz/perizinan/index.blade.php ENDPATH**/ ?>