<?php $title = 'Purchase Information'; ?>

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
        min-width: 0 !important;
    }

    /* biar tidak terlalu lebar */
    .bootstrap-select.show .dropdown-menu {
        width: 100% !important;
        max-width: 100% !important;
    }   
    
    /* samakan tinggi dengan input form-control-sm */
    .bootstrap-select .dropdown-toggle {
        height: calc(1.5em + 0.5rem + 2px) !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.2rem !important;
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

    .photo-cell img {
        margin: 4px;
    }

    .photo-cell {
        padding: 4px !important;
    }

    .table-responsive {
        overflow-x: auto !important;
    }

    #tabel1 th, #tabel1 td {
        white-space: nowrap;
        color: black;
    }    

    #tabel1 th:nth-child(1), #tabel1 td:nth-child(1) { min-width: 10px; }
    #tabel1 th:nth-child(2), #tabel1 td:nth-child(2) { min-width: 300px; }
    #tabel1 th:nth-child(3), #tabel1 td:nth-child(3) { min-width: 200px; }
    #tabel1 th:nth-child(4), #tabel1 td:nth-child(4) { min-width: 200px; }
    #tabel1 th:nth-child(5), #tabel1 td:nth-child(5) { min-width: 200px; }
    #tabel1 th:nth-child(6), #tabel1 td:nth-child(6) { min-width: 100px; }
    #tabel1 th:nth-child(7), #tabel1 td:nth-child(7) { min-width: 10px; }
    #tabel1 th:nth-child(8), #tabel1 td:nth-child(8) { min-width: 30px; }
    #tabel1 th:nth-child(9), #tabel1 td:nth-child(9) { min-width: 200px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(10) { min-width: 300px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(11) { min-width: 300px; }
    #tabel1 th:nth-child(11), #tabel1 td:nth-child(12) { min-width: 300px; }

</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <div class="row">
        <div class="col-md-12">
            
            <div class="card">
                <?php echo $__env->make('Buying.PurchaseInquiry.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>

    $(document).on('input', '#tabel1 input.product_name, #tabel1 input.product_chinese_name', function() {
        autoResizeInput(this);
    });    

    function autoResizeInput(el) {
        let tmp = document.createElement('span');
        tmp.style.cssText = 'visibility:hidden; position:absolute; white-space:nowrap; font-size:' + window.getComputedStyle(el).fontSize + '; font-family:' + window.getComputedStyle(el).fontFamily + '; padding:' + window.getComputedStyle(el).padding;
        tmp.innerText = el.value || ' ';
        document.body.appendChild(tmp);
        el.style.minWidth = (tmp.offsetWidth + 24) + 'px';
        document.body.removeChild(tmp);
    }

    function autoResizeAllInputs() {
        document.querySelectorAll('#tabel1 input.product_name, #tabel1 input.product_chinese_name').forEach(function(el) {
            autoResizeInput(el);
        });
    }

    $(document).on('change', '.gambar', function (e) {

        let input = this;
        let files = input.files;
        
        // ambil id preview sesuai nomor iteration
        let previewId = '#preview_' + $(input).attr('id');

        // kosongkan preview lama
        $(previewId).html('');

        if (files.length <= 0) {
            $(previewId).addClass('d-none');
            return;
        }

        if (files.length > 0) {

            $(previewId).removeClass('d-none');
            Array.from(files).forEach(file => {

                // hanya image
                if (!file.type.startsWith('image/')) return;

                let reader = new FileReader();
                reader.onload = function (event) {
                    let html = `
                        <div style="position:relative;">
                            <a href="${event.target.result}" data-lightbox="image-${input}">
                                <img src="${event.target.result}" style="max-width:100px;max-height:100px;border-radius:8px;border:1px solid #ddd;">
                            </a>
                        </div>
                    `;

                    $(previewId).append(html);
                };

                reader.readAsDataURL(file);
            });
        }
    });   
    
    $(document).on('change', '.data', function () {

        let input = this;
        let files = input.files;

        let previewId = '#preview_' + $(input).attr('id');

        $(previewId).html('');
        if (files.length <= 0) {
            $(previewId).addClass('d-none');
            return;
        }

        if (files.length > 0) {
            $(previewId).removeClass('d-none');

            Array.from(files).forEach(file => {

                let ext = file.name.split('.').pop().toLowerCase();

                // IMAGE
                if (file.type.startsWith('image/')) {

                    let reader = new FileReader();

                    reader.onload = function (event) {

                        let html = `
                            <div style="position:relative;">
                                <a href="${event.target.result}" data-lightbox="image-${input}">
                                    <img src="${event.target.result}" style="max-width:100px;max-height:100px;border-radius:8px;border:1px solid #ddd;">
                                </a>
                            </div>
                        `;

                        $(previewId).append(html);
                    };

                    reader.readAsDataURL(file);

                } 
                
                // FILE NON IMAGE
                else {

                    let icon = 'fa-file';
                    let color = '#6c757d';

                    switch(ext) {

                        case 'pdf':
                            icon = 'fa-file-pdf';
                            color = '#dc3545';
                            break;

                        case 'doc':
                        case 'docx':
                            icon = 'fa-file-word';
                            color = '#0d6efd';
                            break;

                        case 'xls':
                        case 'xlsx':
                            icon = 'fa-file-excel';
                            color = '#198754';
                            break;

                        case 'zip':
                        case 'rar':
                            icon = 'fa-file-zipper';
                            color = '#fd7e14';
                            break;
                    }

                    let html = `
                        <div style="
                            width:80px;
                            height:80px;
                            border:1px solid #dee2e6;
                            border-radius:6px;
                            background:#f8f9fa;
                            display:flex;
                            flex-direction:column;
                            align-items:center;
                            justify-content:center;
                            gap:4px;
                            padding:4px;
                        ">
                            <i class="fa-solid ${icon}" 
                            style="font-size:28px;color:${color};">
                            </i>

                            <span style="
                                font-size:9px;
                                color:#6c757d;
                                text-align:center;
                                word-break:break-word;
                            ">
                                ${ext.toUpperCase()}
                            </span>
                        </div>
                    `;

                    $(previewId).append(html);
                }
            });
        }
    });      

    let dataUom = <?php echo json_encode($listuom, 15, 512) ?>;   
    let dataCurrency = <?php echo json_encode($listcurrency, 15, 512) ?>;   

    //menambah baris
    function newRow() {
        let rowCount = $('#tabel1 tbody tr').length;
        rowCount += 1;

        // select subkategori ----------------------------------------------------------------------------
        let select = "";

        dataUom.forEach(function(value) {
            // select += "<option value='"+value.ID+"'>" + value.SW + " (" + value.Description + ")" +"</option>"
            select += "<option value='"+value.ID+"'>" + value.SW +"</option>"
        });   

        let select2 = "";

        dataCurrency.forEach(function(value) {
            // select += "<option value='"+value.ID+"'>" + value.SW + " (" + value.Description + ")" +"</option>"
            select2 += "<option value='"+value.ID+"'>" + value.SW +"</option>"
        });              

        // Setup table row
        let trStart = '<tr class="baris" id="baris_' + rowCount + '">';
        let cell1 =
            '<td class="m-0 p-0"> <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" style="color: black;" data-style="border" name="no[]" readonly="" value="'+rowCount+'"></td>';
        let cell2 =
            `<td class="m-0 p-0">
                <input class="form-control form-control-sm fs-6 w-100 gambar" name="gambar[]" type="file" id="gambar_${rowCount}" accept="image/*">
                <div class="preview-container d-flex flex-wrap gap-2 mt-2 justify-content-center d-none" id="preview_gambar_${rowCount}">
                </div>
            </td>`;
        let cell3 =
            '<td class="m-0 p-0"><input class="form-control form-control-sm fs-6 w-100 gambar_chinese" name="gambar_chinese[]" type="file" id="gambar_chinese_'+rowCount+'" accept="image/*" disabled></td>';            
        let cell4 =
            '<td class="m-0 p-0 text-center"><input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" style="color: black;" data-style="border" name="product_name[]" id="product_name_'+rowCount+'" value=""></td>';
        let cell5 =
            '<td class="m-0 p-0 text-center"><input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_chinese_name" style="color: black;" data-style="border" name="product_chinese_name[]" id="product_chinese_name_'+rowCount+'" value="" disabled></td>';
        let cell6 =
            '<td class="m-0 p-0"><input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" style="color: black;" data-style="border" name="qty[]" value="" id="qty_'+rowCount+'"></td>';
        let cell7 =
            '<td class="m-0 p-0">'+
                '<select id="unit_'+rowCount+'" class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" data-live-search="true"><option value=""></option>' + select +
                '</select>' +
            '</td>';
        let cell8 =
            '<td class="m-0 p-0">'+
                '<select id="currency_'+rowCount+'" class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" data-live-search="true" disabled><option value=""></option>' + select2 +
                '</select>' +
            '</td>';
        let cell9 =
            '<td class="m-0 p-0"><input type="text" class="form-control form-control-sm fs-6 w-100 text-center price" style="color: black;" data-style="border" name="price[]" value="" id="price_'+rowCount+'" disabled></td>';
        let cell10 =
            '<td class="m-0 p-0"><input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" style="color: black;" data-style="border" name="supplier[]" value="" id="supplier_'+rowCount+'" disabled></td>';
        let cell11 =
            '<td class="m-0 p-0"><input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" style="color: black;" data-style="border" name="note[]" value="" id="note_'+rowCount+'"></td>';
        let cell12 =
            `<td class="m-0 p-0">
                <input class="form-control form-control-sm fs-6 w-100 data" name="data[]" type="file" id="data_${rowCount}" multiple>
                <div id="preview_data_${rowCount}" class="d-flex flex-wrap gap-1 p-1 justify-content-center d-none"></div>
            </td>
            `;         
        let cell13 =
            '<td class="m-0 p-0"><input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" id="data_chinese_'+rowCount+'" multiple disabled></td>';         
        let cell14 =
            '<td class="m-0 p-0"><button type="button" class="btn btn-danger btn-sm delete"><i class="fa-solid fa-trash"></i></button></td>';           
        let trEnd = '</tr>';            
        let finalItem = "";
        let rowitem = finalItem.concat(trStart, cell1, cell2,cell3, cell4,cell5, cell6, cell7,cell8,cell9,cell10,cell11,cell12,cell13,cell14,trEnd);
        $("#tabel1 > tbody").append(rowitem);
        $('#unit_'+rowCount).selectpicker();
        $('#currency_'+rowCount).selectpicker();
    } 

    function klikBaru(){

        $('#btnBaru').prop('disabled', true);
        $('#btnBatal').prop('disabled', false);
        $('#btnSimpan').prop('disabled', false);
        $('#tanggal').prop('disabled', false);
        $('#catatan').prop('disabled', false);
        $('#newrow').prop('disabled', false);

        // let idcari = $('#idcari').val()
        // if (idcari != '') {
        //     location.reload()
        // }

        let today = new Date();

        let yyyy = today.getFullYear();
        let mm = String(today.getMonth() + 1).padStart(2, '0');
        let dd = String(today.getDate()).padStart(2, '0');

        let tanggal = `${yyyy}-${mm}-${dd}`;     

        $('#id_purchaseinquiry').val("");
        $('#status').val("");
        $('#tanggal').val(tanggal);

        $('#action').val('simpan');
        $("#tabel1 tbody").empty();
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
            url = "/Buying/PurchaseInquiry/save";
        }else if(action == 'update'){
            type = "POST";
            url = "/Buying/PurchaseInquiry/update";
        }

        let tanggal = $('#tanggal').val()
        let catatan = $('#catatan').val()

        if (tanggal == '' || tanggal == null) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "Date cannot be empty."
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

        if (emptyInputs.length || emptyInputs2.length || emptyInputs3.length) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "Some items are incomplete or quantity cannot be zero. Please complete or remove empty rows."
            })
            return;
        }

        let form = document.getElementById('form1');
        let formData = new FormData(form);    

        formData.delete('gambar[]');
        formData.delete('data[]');

        formData.append("tanggal", $('#tanggal').val());
        formData.append("catatan", $('#catatan').val());
        formData.append("id_purchaseinquiry", $('#id_purchaseinquiry').val());

        $("input[name='gambar[]']").each(function(i) {
            let files = this.files;
            if (files.length > 0 && files[0].size > 0) {
                formData.append('gambar[' + i + ']', files[0]);
            }
            // kalau kosong tidak append → controller pakai existing_photo
        });

        $("input[name='data[]']").each(function(i) {
            let files = this.files;
            for (let j = 0; j < files.length; j++) {
                formData.append('data_files[' + i + '][]', files[j]);
            }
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
            processData: false,
            contentType: false,
            beforeSend: function(){
                showBlockUI();
            },
            complete: function(){
                hideBlockUI();
            },
            success: function(data){
                let id_purchaseinquiry = data.data.id_purchaseinquiry;
                $('#idcari').val(id_purchaseinquiry);

                Swal.fire({
                    icon: 'success',
                    title: 'Save',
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
    
    function klikUbah() {
        $('#action').val('update');
        $('#btnBaru').prop('disabled', true);
        $('#btnBatal').prop('disabled', false);
        $('#btnSimpan').prop('disabled', false);
        $('#btnPosting').prop('disabled', true);
        $('#btnCetak').prop('disabled', true);
        $('#btnUbah').prop('disabled', true);
        $('#tanggal').prop('disabled', false);
        $('#catatan').prop('disabled', false);
        $('#newrow').prop('disabled', false);

        // ganti photo cell jadi input file
        let rowIndex = 1;
        $('#tabel1 tbody tr').each(function() {
            let td = $(this).find('.photo-cell');
            let existingPhoto = td.find('input[name="existing_photo[]"]').val() ?? '';

            td.html(`
                <input class="form-control form-control-sm fs-6 w-100 gambar" name="gambar[]" type="file" id="gambar_${rowIndex}" accept="image/*">
                <div class="preview-container d-flex flex-wrap gap-2 mt-2 justify-content-center d-none" id="preview_gambar_${rowIndex}">
                <input type="hidden" name="existing_photo[]" value="${existingPhoto}">`
            );
            rowIndex++;
        });

        $('#tabel1 tbody tr').each(function() {
            let td = $(this).find('.data-cell');
            let existingDataJson = td.find('input[name="existing_data_json[]"]').val() ?? '';
            
            console.log('existing data:', existingDataJson); // cek ini
            
            let rowIdx = $(this).index();
            td.html(`
                <input class="form-control form-control-sm fs-6 w-100 data" name="data[]" type="file" id="data_${rowIdx}" multiple>
                <input type="hidden" name="existing_data_json[]" value='${existingDataJson}'>
                <div id="preview_data_${rowIdx}" class="d-flex flex-wrap gap-1 p-1 justify-content-center d-none"></div>
                `
            );
        });

        $('.delete').removeAttr("disabled");
        $('.unit').removeAttr("disabled");
        $('.unit').selectpicker('destroy');
        $('.unit').selectpicker();

        $("input[name='product_name[]']").prop('readonly', false)
        $("input[name='qty[]']").prop('readonly', false)
        $("input[name='note[]']").prop('readonly', false)
    }    

    function klikLihat(){
        let idcari = $('#idcari').val()

        if (idcari == '' || idcari == null) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "Cari Tidak Boleh Kosong",
            })
            return;
        }

        data = {
            idcari: idcari
        }

        $.ajax({
            type: 'GET',
            url: "/Buying/PurchaseInquiry/show",
            data: data,
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {
                header = data.data.header;
                $('#tampil').html(data.data.html);
                $('.unit').selectpicker();
                $('.currency').selectpicker();
                $('#id_purchaseinquiry').val(header.SW);
                $('#tanggal').val(header.TransDate);
                $('#catatan').val(header.Remarks);
                $('#status').val(header.Status);
                $('#btnBatal').prop('disabled', false);

                // $('#btnUbah').prop('disabled', false);
                if (header.Status == 'Sent') {
                    $('#btnUbah').prop('disabled', true);
                    $('#btnPosting').prop('disabled', true);
                }else if(header.Status == 'Draft'){
                    $('#btnUbah').prop('disabled', false);
                    $('#btnPosting').prop('disabled', false);
                }

                $("input[name='product_name[]']").prop('readonly', true)
                $("input[name='product_chinese_name[]']").prop('readonly', true)
                $("input[name='qty[]']").prop('readonly', true)
                $('.delete').attr("disabled", true)
                $('.unit').attr("disabled", true)
                $('.unit').selectpicker('destroy')
                $('.unit').selectpicker()
                $("input[name='note[]']").prop('readonly', true)
                $("#tanggal").prop('disabled', true)
                $("#catatan").prop('disabled', true)
                $('#btnBaru').prop('disabled', false);
                $('#btnCetak').prop('disabled', false);
                $('#btnSimpan').prop('disabled', true);

                $('.currency').attr("disabled", true)
                $('.currency').selectpicker('destroy')
                $('.currency').selectpicker()


                autoResizeAllInputs();
            },
            error: function(xhr) {
                let message = xhr?.responseJSON?.message == undefined ? "Server Error" : xhr?.responseJSON?.message
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: message,
                })
                return;
            }
        });
    }

    function klikCetak(){
        id_purchaseinquiry = $('#id_purchaseinquiry').val()

        let printURL = `/Buying/PurchaseInquiry/print?id=${id_purchaseinquiry}`;
        window.open(printURL, '_blank');
        return   
    }

    function klikPosting(){
        let id_purchaseinquiry = $('#id_purchaseinquiry').val();

        if (id_purchaseinquiry == '' || id_purchaseinquiry == null) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Data tidak ditemukan.' });
            return;
        }

        // $.ajax({
        //     type: 'POST',
        //     url: '/Buying/PurchaseInquiry/submit',
        //     data: {
        //         id_purchaseinquiry : id_purchaseinquiry,
        //         _token             : $('meta[name="csrf-token"]').attr('content')
        //     },
        //     beforeSend: function(){ showBlockUI(); },
        //     complete:   function(){ hideBlockUI(); },
        //     success: function(data){
        //         Swal.fire({ icon: 'success', title: 'Success', text: data.message })
        //         .then(() => { klikLihat(); });
        //     },
        //     error: function(xhr){
        //         Swal.fire({ icon: 'error', title: 'Oops...', text: xhr.responseJSON.message });
        //     }
        // });        

        Swal.fire({
            title: 'Submit Purchase Inquiry',
            html:
                '<input id="swal_email" class="swal2-input" type="email" placeholder="Email Supplier">',
            showCancelButton: true,
            confirmButtonText: 'Submit & Kirim Email',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#6d5fd5',  // warna ungu seperti di gambar
            cancelButtonColor: '#6c757d',   // warna abu-abu untuk Batal
            buttonsStyling: true,
            preConfirm: () => {
                let email = document.getElementById('swal_email').value;
                if (!email) {
                    Swal.showValidationMessage('Email tidak boleh kosong');
                    return false;
                }
                return { email: email };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    url: '/Buying/PurchaseInquiry/submit',
                    data: {
                        id_purchaseinquiry : id_purchaseinquiry,
                        email_tujuan       : result.value.email,
                        _token             : $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function(){ showBlockUI(); },
                    complete:   function(){ hideBlockUI(); },
                    success: function(data){
                        Swal.fire({ icon: 'success', title: 'Success', text: data.message })
                        .then(() => { klikLihat(); });
                    },
                    error: function(xhr){
                        Swal.fire({ icon: 'error', title: 'Oops...', text: xhr.responseJSON.message });
                    }
                });
            }
        });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/index.blade.php ENDPATH**/ ?>