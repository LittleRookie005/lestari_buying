<?php $title = 'Setting'; ?>
<?php $menu = '1'; ?>

<?php $__env->startSection('title', '$title'); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e($title); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home </a></li>
        <li class="breadcrumb-item active"><?php echo e($title); ?> </li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item">
                    <a class="nav-link btn-menu1 <?php echo e($menu === '1' ? 'active' : ' '); ?>" id="idmenu1" data-bs-toggle="tab"
                        href="javascript:void(0);"><i class="fas fa-user-tie"></i> User</a>
                </li>
            </ul>
            <div class="card" id="menu1">
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <?php echo $__env->yieldContent('scriptMenu'); ?>
    <script>
        $(document).ready(function() {
            var token = $("meta[name='csrf-token']").attr("content");
            menuuser();
        });

        function menuuser() {
            $.get("<?php echo e(url('user')); ?>", function(data) {
                $("#menu1").html(data);
            });
        }

        $(document).ready(function($) {

            ////----- Open the modal to CREATE a link -----////
            $('body').on('click', '#tam-user', function() {
                $('#save-user').val("add");
                $('#modalFormData').trigger("reset");
                $("#reset-psw").hide();
                $('#modaluser').modal('show');
                var modlastid = $('#modlastid').val();
                $('#ID_Modul').val(modlastid);
            });

            // Clicking the save button on the open modal for both CREATE and UPDATE
            $('body').on('click', '#save-user', function(e) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                e.preventDefault();

                var formData = {
                    Name: $('#Name').val(),
                    level: $('#Level').val(),
                    status: $('#status').val(),
                };

                var state = $('#save-user').val();
                var link_id = $('#id').val();

                if (state == "add") {
                    var type = "POST";
                    var ajaxurl = 'user';
                }

                if (state == "update") {
                    type = "PUT";
                    ajaxurl = 'user/' + link_id;
                }

                $.ajax({
                    type: type,
                    url: ajaxurl,
                    data: formData,
                    dataType: 'json',
                    success: function(data) {

                        if (state == "add") {
                            Swal.fire({
                                icon: 'success',
                                title: 'success',
                                text: 'Register Berhasil!',
                                showConfirmButton: false,
                                timer: 1200
                            });

                            $('#modalFormData').trigger("reset");
                            $('#modaluser').modal('hide');

                            menuuser();

                        } else {
                            Swal.fire({
                                icon: 'success',
                                title: 'success',
                                text: 'Edit Berhasil!',
                                showConfirmButton: false,
                                timer: 1200
                            });
                            $('#modalFormData').trigger("reset");
                            $('#modaluser').modal('hide');

                            menuuser();
                        }
                    },
                    error: function(data) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Gagal!',
                            text: 'Datat sudah ada'
                        });
                        $('#modaluser').modal('hide');
                        console.log('Error:', data);
                    }
                });
            });

            // Clicking the save button on the open modal for both CREATE and UPDATE
            $('body').on('click', '#reset-psw', function(e) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                e.preventDefault();
                var link_id = $('#id').val();
                var type = "POST";
                var ajaxurl = '/UserUpdatePSW';
                var formData = {
                    id: link_id,
                    Name: $('#Name').val(),
                };

                $.ajax({
                    type: type,
                    url: ajaxurl,
                    data: formData,
                    dataType: 'json',
                    success: function(data) {

                        Swal.fire({
                            icon: 'success',
                            title: 'success',
                            text: 'Edit Berhasil!',
                            showConfirmButton: false,
                            timer: 1200
                        });
                        $('#modalFormData').trigger("reset");
                        $('#modaluser').modal('hide');
                        menuuser();

                    },
                    error: function(data) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Gagal!',
                            text: 'Datat sudah ada'
                        });
                        $('#modaluser').modal('hide');
                        console.log('Error:', data);
                    }
                });
            });

        });

        function edituser(id) {
            var dataklik = id;
            const myArray = dataklik.split("+");
            var link_user = myArray[0];

            $('#t1').val(myArray[1]);
            $('#t2').val(myArray[2]);
            $('#t3').val(myArray[3]);
            $('#t4').val(myArray[4]);
            $('#t5').val(myArray[5]);
            $('#t6').val(myArray[6]);

            if (myArray[3] == '') {
                $('#t7').val(1);
            } else if (myArray[4] == '') {
                $('#t7').val(2);
            } else if (myArray[5] == '') {
                $('#t7').val(3);
            } else {
                $('#t7').val(4);
            }

            // $('#t1').val(link_id);
            $.get('user/' + link_user, function(data) {
                $('#id').val(data.id);
                $('#Name').val(data.name);
                $('#Level').val(data.level);
                $('#status').val(data.status);

                $('#reset-psw').val(data.id);
                $('#save-user').val("update");
                $("#reset-psw").show();
                $('#modaluser').modal('show');
            });
        }        
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Setting/Setting.blade.php ENDPATH**/ ?>