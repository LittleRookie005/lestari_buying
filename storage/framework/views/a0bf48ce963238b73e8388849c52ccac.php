<?php $title = 'Purchase Inquiry (RFQ)'; ?>

<?php $__env->startSection('title', '$title'); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e($title); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home </a></li>
        <li class="breadcrumb-item">Buying </li>
        <li class="breadcrumb-item active"><?php echo e($title); ?> </li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>

    .bootstrap-select .dropdown-menu {
        z-index: 2055 !important;
    }

    .bootstrap-select .bs-searchbox input {
        pointer-events: auto !important;
    }

    #addRowContainer button {
        border-style: dashed;
        color: #6c757d;
        background: #f8f9fa;
    }

    #addRowContainer button:hover {
        background: #e9ecef;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="min-height:calc(100vh - 242px);">
                <?php echo $__env->make('Buying.PurchaseRequest.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    //menambah baris
    function newRow() {
        let rowCount = $('#tabel1 tbody tr').length;
        rowCount += 1;

        // Setup table row
        let trStart = '<tr class="baris" id="baris_' + rowCount + '">';
        let cell1 =
            '<td class="m-0 p-0"> <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" style="color: black;" data-style="border" name="no[]" readonly="" value="'+rowCount+'"></td>';
        let cell2 =
            '<td class="m-0 p-0 text-center"><input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" style="color: black;" data-style="border" name="product_name[]" id="product_name_'+rowCount+'" value=""></td>';
        let cell3 =
            '<td class="m-0 p-0"><input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" style="color: black;" data-style="border" name="qty[]" value="" id="qty_'+rowCount+'"></td>';
        let cell4 =
            '<td class="m-0 p-0"><input type="number" class="form-control form-control-sm fs-6 w-100 text-center unit" style="color: black;" data-style="border" name="unit[]" value="" id="unit_'+rowCount+'"></td>';
        let cell5 =
            '<td class="m-0 p-0"><input type="number" class="form-control form-control-sm fs-6 w-100 text-center note" style="color: black;" data-style="border" name="note[]" value="" id="note_'+rowCount+'"></td>';
        let cell6 =
            '<td class="m-0 p-0"><button type="button" class="btn btn-danger btn-sm delete"><i class="fa-solid fa-trash"></i></button></td>';
        let trEnd = '</tr>';            
        let finalItem = "";
        let rowitem = finalItem.concat(trStart, cell1, cell2, cell3, cell4, cell5,cell6,trEnd);
        $("#tabel1 > tbody").append(rowitem);
    }

    function klikBaru(){

        $('#btnBaru').prop('disabled', true);
        $('#btnBatal').prop('disabled', false);
        $('#btnSimpan').prop('disabled', false);
        $('#tanggal').prop('disabled', false);
        $('#catatan').prop('disabled', false);
        $('#newrow').prop('disabled', false);

        let idcari = $('#idcari').val()
        if (idcari != '') {
            location.reload()
        }

        $('#action').val('simpan');
        $("#tabel1 tbody").empty()
        newRow()
        var row = $('#tabel1').closest('tr').index();
        var col = $('#tabel1').closest('td').index();
    }

    function klikBatal(){
        location.reload();
    }

    //hapus baris
    $(document).on('click', '.delete', function () {
        $(this).closest('tr').remove();

        let number = $('#tabel1 tbody tr').length;

        // if (number === 0) {
        //     location.reload();
        //     return;
        // }

        // reindex ulang
        $("#tabel1 tbody tr").each((i, elem) => {

            let newIndex = i + 1;

            elem.id = "baris_" + newIndex;

            $(elem).find('.product_name').attr('id', "product_name_" + newIndex);
            $(elem).find('.qty').attr('id', "qty_" + newIndex);
            $(elem).find('.unit').attr('id', "unit_" + newIndex);
            $(elem).find('.note').attr('id', "note_" + newIndex);

            $(elem).find('.no').val(newIndex);
        });
    });    

    $(document).on('keydown', '#tabel1 input, #tabel1 select', function(e) {

        if ([9,13,37,38,39,40].includes(e.which)) {

            var row = $(this).closest('tr').index();
            var col = $(this).closest('td').index();
            var lastRow = $('#tabel1 tbody tr:last-child').index();

            // 🔥 ambil kolom terakhir input (note)
            var lastCol = $(this).closest('tr').find('td').length - 2;

            // 👉 TAB / ENTER / →
            if ([9,13,39].includes(e.which)) {
                e.preventDefault();

                // kalau sudah di NOTE
                if (col == lastCol) {
                    if (row == lastRow) {
                        newRow();
                    }
                    $('#tabel1 tbody tr').eq(row + 1)
                        .find('td').eq(1)
                        .find('input, select')
                        .focus();
                    return;
                }

                // pindah kanan
                $('#tabel1 tbody tr').eq(row)
                    .find('td').eq(col + 1)
                    .find('input, select')
                    .focus();
            }

            // ← kiri
            else if (e.which === 37) {
                e.preventDefault();

                if (col == 1) {
                    row--;
                    col = lastCol;
                }

                $('#tabel1 tbody tr').eq(row)
                    .find('td').eq(col - 1)
                    .find('input, select')
                    .focus();
            }

            // ↑ atas
            else if (e.which === 38) {
                e.preventDefault();

                if (row > 0) {
                    $('#tabel1 tbody tr').eq(row - 1)
                        .find('td').eq(col)
                        .find('input, select')
                        .focus();
                }
            }

            // ↓ bawah
            else if (e.which === 40) {
                e.preventDefault();

                // kalau di baris terakhir & bukan kolom nomor
                if (row == lastRow && col != 0) {
                    newRow();
                    $('#tabel1 tbody tr').eq(row + 1)
                        .find('td').eq(1)
                        .find('input, select')
                        .focus();
                    return;
                }

                $('#tabel1 tbody tr').eq(row + 1)
                    .find('td').eq(col)
                    .find('input, select')
                    .focus();
            }
        }
    }); 

    function klikSimpan(){
        let action = $('#action').val()

        if (action == 'simpan') {
            type = "POST";
            url = "/Buying/PurchaseRequest/save";
        }else if(action == 'update'){
            type = "PUT";
            url = "/Buying/PurchaseRequest/update";
        }

        let tanggal = $('#tanggal').val()
        let catatan = $('#catatan').val()

        if (tanggal == '' || tanggal == null) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "Customer Tidak Boleh Kosong !!",
            })
            return;
        }

        // cek apa ada input yang kososng
        var emptyInputs = $('#tabel1 [name="product_name[]"]').filter(function() {
            return $(this).val() == 0;
        });

        var emptyInputs2 = $('#tabel1 [name="qty[]"]').filter(function() {
            return $(this).val() == 0;
        });

        var emptyInputs3 = $('#tabel1 [name="unit[]"]').filter(function() {
            return $(this).val() == 0;
        });

        if (emptyInputs.length || emptyInputs2.length) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "Ada Barang yang kosong atau jumlah tidak boleh 0 tolong di isi atau di hapus yang kosong",
            })
            return;
        }

        var formData = $('#form1').serializeArray();

        formData.push({
            name: "tanggal",
            value: tanggal
        });

        formData.push({
            name: "catatan",
            value: catatan
        });
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: type,
            url: url,
            data: formData,
            beforeSend: function(){
                $(".preloader").show();
            },
            complete: function(){
                $(".preloader").fadeOut();
            },
            success: function(data){
                let idPesanan = data.data.IDPesanan;
                $('#idcari').val(idPesanan);

                Swal.fire({
                    icon: 'success',
                    title: 'Tersimpan',
                    text: data.message,
                }).then((result) => {
                    if (result.isConfirmed) {
                        klikLihat();
                    }
                });
                return;
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: xhr.responseJSON.message,
                })
                return;
            }
        })
    }    
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseRequest/index.blade.php ENDPATH**/ ?>