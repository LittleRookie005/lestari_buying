<div class="card-body">
    <button id="tam-user" name="tam-user" class="btn btn-primary mb-2 ">Tambah Baru</button>
    <form id="traspcb">
        <div class="table-responsive text-nowrap" style="height:calc(100vh - 397px);">
            <table class="table table-border table-hover table-sm" id="tabel1">
                <thead class="table-secondary sticky-top zindex-2">
                    <tr>
                        <th>User</th>
                        <th>Status </th>
                        <th>Level</th>

                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data1): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="klikuser" id="<?php echo e($data1->id); ?>">
                            <td><?php echo e($data1->name); ?> </td>
                            <td><?php echo e($data1->status); ?></td>
                            <td><?php echo e($data1->Nama_level); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="alert alert-danger">
                            Data Blog belum Tersedia.
                        </div>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>
    </form>
</div>

</body>

</html>

<?php echo $__env->make('Setting.UserModall', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
    // $('#tabel1').DataTable({
    //     "paging": false,
    //     "lengthChange": true,
    //     "searching": true,
    //     "ordering": true,
    //     "info": false,
    //     "autoWidth": true,
    //     "responsive": true,
    // });

    $(".klikuser").on('click', function(e) {
        var id = $(this).attr('id');
        edituser(id);
    });
</script>
<?php /**PATH /var/www/lestari_buying/resources/views/Setting/user.blade.php ENDPATH**/ ?>