<?php $title = 'Supplier Offer'; ?>
@extends('layouts.app')
@section('title', '$title')

@section('Dashboard')
    <h2 class="m-0">{{ $title }}</h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home </a></li>
        <li class="breadcrumb-item">Buying </li>
        <li class="breadcrumb-item active">{{ $title }} </li>
    </ol>
@endsection

@section('css')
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

    .dropzone-row td {
        background: #f8f9fb !important;
        border-top: none !important;
        border-bottom: 2px solid #e0e0e0 !important;
    }

    .attachment-label {
        font-size: 11px;
        color: #6c757d;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
    }

    .attachment-label span {
        background: #e9ecef;
        color: #495057;
        padding: 1px 8px;
        border-radius: 20px;
        font-size: 10px;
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

    .dz-button {
        font-size: 12px !important;
        color: #adb5bd !important;
        font-weight: 400 !important;
        border: none !important;
        background: transparent !important;
        padding: 0 !important;
        width: 100% !important;
    }

    .dz-item {
        min-height: unset !important;
    }

    .dz-item .dz-default.dz-message {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    .dz-item .dz-message svg,
    .dz-item .dz-message > svg {
        display: none !important;
    }    

    .dz-item ~ .dz-message svg,
    .dz-item .dz-message > svg,
    .dz-item > svg,
    .dropzone > svg {
        display: none !important;
    }    

    .dz-item .dz-default.dz-message::before {
        display: none !important;
        content: none !important;
        background-image: none !important;
    }    

    #tabel1 th, #tabel1 td {
        white-space: nowrap;
        border: 1px solid black;
    }

    .btn-addrow, .btn-delrow {
        width: 28px;
        height: 28px;
        padding: 0;
        line-height: 1;
        border-radius: 50%;
        font-size: 12px;
    }    

    #tabel1 th:nth-child(1), #tabel1 td:nth-child(1) { min-width: 10px; }
    #tabel1 th:nth-child(2), #tabel1 td:nth-child(2) { min-width: 30px; }
    #tabel1 th:nth-child(3), #tabel1 td:nth-child(3) { min-width: 300px; }
    #tabel1 th:nth-child(4), #tabel1 td:nth-child(4) { min-width: 300px; }
    #tabel1 th:nth-child(5), #tabel1 td:nth-child(5) { min-width: 300px; }
    #tabel1 th:nth-child(6), #tabel1 td:nth-child(6) { min-width: 100px; }
    #tabel1 th:nth-child(7), #tabel1 td:nth-child(7) { min-width: 10px; }
    #tabel1 th:nth-child(8), #tabel1 td:nth-child(8) { min-width: 10px; }
    #tabel1 th:nth-child(9), #tabel1 td:nth-child(9) { min-width: 200px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(10) { min-width: 300px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(11) { min-width: 300px; }
    #tabel1 th:nth-child(11), #tabel1 td:nth-child(12) { min-width: 300px; }
</style>
@endsection

@section('container')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                @include('Buying.SupplierOffer.data')
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    Dropzone.autoDiscover = false;

    const previewTemplate = `<div class="dz-preview dz-file-preview">
        <div class="dz-details">
            <div class="dz-thumbnail">
                <img data-dz-thumbnail>
                <span class="dz-nopreview">No preview</span>
                <div class="dz-success-mark"></div>
                <div class="dz-error-mark"></div>
                <div class="dz-error-message"><span data-dz-errormessage></span></div>
                <div class="progress">
                    <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
                </div>
            </div>
            <div class="dz-filename" data-dz-name></div>
            <div class="dz-size" data-dz-size></div>
        </div>
    </div>`;

    function initDropzone() {
        document.querySelectorAll('.dz-item').forEach(function(el) {
            if (el.dropzone) {
                el.dropzone.destroy();
            }
        });

        document.querySelectorAll('.dz-item').forEach(function(el) {
            new Dropzone(el, {
                url: "/Buying/SupplierOffer/upload-temp",
                previewTemplate: previewTemplate,
                parallelUploads: 5,
                maxFiles: 10,
                maxFilesize: 5,
                acceptedFiles: "image/*,application/pdf",
                addRemoveLinks: true,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dictDefaultMessage: `
                    <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; gap:6px; padding:10px 0;">
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size:22px; color:#adb5bd;"></i>
                        <span style="font-size:12px; color:#adb5bd; font-weight:400;">Drop files here to upload</span>
                    </div>
                `,
                dictRemoveFile: '<i class="fa-solid fa-trash" style="font-size:10px;"></i> Remove',
                dictFileTooBig: 'File too large (@{{filesize}}MB). Max: @{{maxFilesize}}MB.',
                dictInvalidFileType: 'File type not allowed.',
                dictMaxFilesExceeded: 'Maximum @{{maxFiles}} files allowed.',
                init: function() {
                    this.on("success", function(file, response) {
                        $(file.previewElement).append(
                            '<input type="hidden" name="uploaded_files[]" value="' + response.filename + '">'
                        );
                    });
                    this.on("error", function(file, errorMessage) {
                        console.error('Upload error:', errorMessage);
                    });
                }
            });            
        });
    }

    $(document).on('change', '.gambarchinese', function (e) {

        let input = this;
        let files = input.files;

        // ambil id preview sesuai nomor iteration
        let previewId = '#preview_' + $(input).attr('id');

        // kosongkan preview lama
        $(previewId).html('');

        if (files.length > 0) {

            Array.from(files).forEach(file => {

                // hanya image
                if (!file.type.startsWith('image/')) return;

                let reader = new FileReader();
                reader.onload = function (event) {
                    let html = `
                        <div style="position:relative;">
                            <a href="${event.target.result}" data-lightbox="image-${input}">
                                <img src="${event.target.result}" style="max-width:100px;max-height:100px;">
                            </a>
                        </div>
                    `;

                    $(previewId).append(html);
                };

                reader.readAsDataURL(file);
            });
        }
    });    

    function klikProses(id_purchaseinquiry){

        data = {
            id_purchaseinquiry: id_purchaseinquiry
        }

        $.ajax({
            type: 'GET',
            url: "/Buying/SupplierOffer/show",
            data: data,
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {
                $('#tampil').html(data.data.html);
                
                let today = new Date();

                let yyyy = today.getFullYear();
                let mm = String(today.getMonth() + 1).padStart(2, '0');
                let dd = String(today.getDate()).padStart(2, '0');

                let tanggal = `${yyyy}-${mm}-${dd}`;

                $('#refno').val(data.data.header.Code);

                let status = data.data.header.StatusOffer;
                console.log(data.data.header.TransDate);

                const $rows = $('#tabel1 tbody tr').filter(function() {
                    return String($(this).find('input[name="linkid[]"]').val());
                });
                
                if (status != null) {
                    if (status == "Draft") {
                        $('#btnPosting').prop('disabled', false);
                        $('#btnSimpan').prop('disabled', true);
                        $('#btnUbah').prop('disabled', false);
                    }else{
                        $('#btnUbah').prop('disabled', true);
                        $('#btnCetak').prop('disabled', false);
                    }

                    $('#status').val(data.data.header.StatusOffer);
                    $('#catatan').val(data.data.header.Remarks);
                    $('#id_supplier_offer').val(data.data.header.ID);
                    $('#tanggal').val(data.data.header.TransDate);
                    $('#tanggal').prop('disabled', true);
                    $('#catatan').prop('disabled', true);

                    $('.currency').attr("disabled", true)
                    $('.currency').selectpicker('destroy')
                    $('.currency').selectpicker()
                    $("input[name='note[]']").prop('disabled', true)
                    $("input[name='prodchinesename[]']").prop('disabled', true)
                    $("input[name='price[]']").prop('disabled', true)
                    $("input[name='supplier[]']").prop('disabled', true)
                    $("input[name='data_chinese[]']").prop('disabled', true)
                    $("input[name='gambarchinese[]']").prop('disabled', true)

                    $rows.each(function() {
                        $(this).find('.btn-delrow').prop('disabled', true);
                        $(this).find('.btn-addrow').prop('disabled', true);
                    });                    
                }else{
                    $('#btnSimpan').prop('disabled', false);
                    $('#tanggal').val(tanggal);
                    $('#action').val('simpan');

                    $('.currency').removeAttr("disabled");
                    // $('.currency').selectpicker('destroy')
                    $('.currency').selectpicker(); 

                }
                
                $("input[name='product_name[]']").prop('disabled', true)
                $("input[name='qty[]']").prop('disabled', true)
                $('.unit').attr("disabled", true)
                $('.unit').selectpicker('destroy')
                $('.unit').selectpicker()

                $('.unit').each(function () {
                    $(this).closest('.bootstrap-select')
                        .find('.dropdown-toggle')
                        .css({
                            'color': 'black',
                            'opacity': '1',
                            'background-color': 'white',
                            '-webkit-text-fill-color': 'black'
                        });
                });

                $('.currency').each(function () {
                    $(this).closest('.bootstrap-select')
                        .find('.dropdown-toggle')
                        .css({
                            'color': 'black',
                            'opacity': '1',
                            'background-color': 'white',
                            '-webkit-text-fill-color': 'black'
                        });
                });
   
                $("#id_purchaseinquiry").val(data.data.header.SW);

                initDropzone();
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

    // function klikSimpan() {
    //     let formData = new FormData();

    //     // append field biasa
    //     formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    //     formData.append('tanggal', $('#tanggal').val());
    //     formData.append('catatan', $('#catatan').val());
    //     formData.append('id_purchaseinquiry', $('#id_purchaseinquiry').val());

    //     // append field dari tabel
    //     $("input[name='no[]']").each(function() { formData.append('no[]', $(this).val()); });
    //     $("input[name='product_name[]']").each(function() { formData.append('product_name[]', $(this).val()); });
    //     $("input[name='qty[]']").each(function() { formData.append('qty[]', $(this).val()); });
    //     $("select[name='unit[]']").each(function() { formData.append('unit[]', $(this).val()); });
    //     $("input[name='note[]']").each(function() { formData.append('note[]', $(this).val()); });
    //     $("input[name='linkid[]']").each(function() { formData.append('linkid[]', $(this).val()); });
    //     $("input[name='price[]']").each(function() { formData.append('price[]', $(this).val()); });
    //     $("input[name='prodchinesename[]']").each(function() { formData.append('prodchinesename[]', $(this).val()); });

    //     // append files dari dropzone per baris
    //     // document.querySelectorAll('.dz-item').forEach(function(el, index) {
    //     //     if (el.dropzone) {
    //     //         let files = el.dropzone.files;
    //     //         files.forEach(function(file) {
    //     //             formData.append('attachments[' + index + '][]', file);
    //     //         });
    //     //     }
    //     // });

    //     // append gambar chinese per baris
    //     // $("input[name='gambarchinese[]']").each(function(i) {
    //     //     if (this.files[0]) {
    //     //         formData.append('gambarchinese[]', this.files[0]);
    //     //     } else {
    //     //         formData.append('gambarchinese[]', '');
    //     //     }
    //     // });

    //     formData.delete('gambarchinese[]');
    //     formData.delete('data_chinese[]');

    //     $("input[name='gambarchinese[]']").each(function(i) {
    //         let files = this.files;
    //         if (files.length > 0 && files[0].size > 0) {
    //             formData.append('gambarchinese[' + i + ']', files[0]);
    //         }
    //         // kalau kosong tidak append → controller pakai existing_photo
    //     });

    //     $("input[name='data_chinese[]']").each(function(i) {
    //         let files = this.files;
    //         for (let j = 0; j < files.length; j++) {
    //             formData.append('data_chinese_files[' + i + '][]', files[j]);
    //         }
    //     });        

    //     $.ajax({
    //         type: 'POST',
    //         url: '/Buying/SupplierOffer/save',
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         beforeSend: function() { showBlockUI(); },
    //         complete: function() { hideBlockUI(); },
    //         success: function(data) {
    //             $('#btnPosting').prop('disabled', false);
    //             $('#btnSimpan').prop('disabled', true);
    //             $('#btnUbah').prop('disabled', false);                    

    //             Swal.fire({ icon: 'success', title: 'Success', text: data.message });
    //         },
    //         error: function(xhr) {
    //             Swal.fire({ icon: 'error', title: 'Oops...', text: xhr.responseJSON.message });
    //         }
    //     });
    // }

    function klikSimpan() {
        const action = $('#action').val();
        const url = action === 'update' ? '/Buying/SupplierOffer/update' : '/Buying/SupplierOffer/save';

        // ── Validasi wajib isi ─────────────────────────────────────
        const errors = [];

        // prodchinesename — per item
        $("input[name='prodchinesename[]']").each(function(i) {
            if ($(this).val().trim() === '') {
                errors.push(`Chinese Name is required · 中文名称 必须填写`);
            }
        });

        // currency
        $("select[name='currency[]']").each(function(i) {
            if (!$(this).val()) {
                errors.push(`Currency must be selected · 货币 必须选择`);
            }
        });

        // price
        $("input[name='price[]']").each(function(i) {
            if ($(this).val().trim() === '') {
                errors.push(`Unit Price is required · 单价 必须填写`);
            }
        });

        // supplier
        $("input[name='supplier[]']").each(function(i) {
            if ($(this).val().trim() === '') {
                errors.push(`Supplier is required · 供应商 必须填写`);
            }
        });

        if (errors.length > 0) {
            // Deduplicate errors (karena loop per row bisa push pesan sama berkali-kali)
            const uniqueErrors = [...new Set(errors)];

            Swal.fire({
                icon: 'error',
                title: 'Incomplete Data · 数据不完整',
                html: '<ul style="text-align:left; margin:0; padding-left:20px;">'
                    + uniqueErrors.map(e => `<li>${e}</li>`).join('')
                    + '</ul>',
            });
            return;
        }      

        let formData = new FormData();
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        formData.append('tanggal', $('#tanggal').val());
        formData.append('catatan', $('#catatan').val());
        formData.append('id_purchaseinquiry', $('#id_purchaseinquiry').val());
        formData.append('id_supplier_offer', $('#id_supplier_offer').val());

        $("input[name='no[]']").each(function()             { formData.append('no[]', $(this).val()); });
        $("input[name='product_name[]']").each(function()   { formData.append('product_name[]', $(this).val()); });
        $("input[name='qty[]']").each(function()            { formData.append('qty[]', $(this).val()); });
        $("select[name='unit[]']").each(function()          { formData.append('unit[]', $(this).val()); });
        $("input[name='prodchinesename[]']").each(function(){ formData.append('prodchinesename[]', $(this).val()); });
        $("input[name='linkid[]']").each(function()         { formData.append('linkid[]', $(this).val()); });
        $("select[name='currency[]']").each(function()      { formData.append('currency[]', $(this).val()); });
        $("input[name='price[]']").each(function()          { formData.append('price[]', $(this).val()); });
        $("input[name='supplier[]']").each(function()       { formData.append('supplier[]', $(this).val()); });
        $("input[name='note[]']").each(function()           { formData.append('note[]', $(this).val()); });

        $("input[name='existing_photo_chinese[]']").each(function() {
            formData.append('existing_photo_chinese[]', $(this).val());
        });
        $("input[name='existing_data_chinese_json[]']").each(function() {
            formData.append('existing_data_chinese_json[]', $(this).val());
        });

        // Foto chinese per item (multi file, keyed by item index)
        $("input[name='gambarchinese[]']").each(function(i) {
            if (this.files && this.files.length > 0) {
                for (let j = 0; j < this.files.length; j++) {
                    formData.append('gambarchinese[' + i + '][]', this.files[j]);
                }
            }
        });

        // Data attachment per detail row (multi file, keyed by row index)
        $("input[name='data_chinese[]']").each(function(i) {
            if (this.files && this.files.length > 0) {
                for (let j = 0; j < this.files.length; j++) {
                    formData.append('data_chinese_files[' + i + '][]', this.files[j]);
                }
            }
        });

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() { showBlockUI(); },
            complete: function() { hideBlockUI(); },
            success: function(data) {
                $('#btnPosting').prop('disabled', false);
                $('#btnSimpan').prop('disabled', true);
                $('#btnUbah').prop('disabled', false);
                let id_purchaseinquiry = $('#id_purchaseinquiry').val();
                Swal.fire({ icon: 'success', title: 'Success', text: data.message }).then(() => { klikProses(id_purchaseinquiry); });
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Oops...', text: xhr.responseJSON?.message ?? 'Server Error' });
            }
        });
    }

    function klikBack(){
        location.reload()
    }

    function klikUbah(){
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
        // $('#tabel1 tbody tr').each(function() {
        //     let td = $(this).find('.photo-cell-chinese');
        //     let existingPhoto = td.find('input[name="existing_photo_chinese[]"]').val() ?? '';

        //     td.html(
        //         '<input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" id="gambarchinese_' + rowIndex + '" accept="image/*" multiple>' +
        //         '<input type="hidden" name="existing_photo_chinese[]" value="' + existingPhoto + '">'
        //     );
        //     rowIndex++;
        // });

        // Di klikUbah, ganti bagian photo-cell-chinese:
        // $('#tabel1 tbody tr').each(function() {
        //     let td = $(this).find('.photo-cell-chinese');
        //     if (td.length === 0) return; // skip baris yang tidak punya photo-cell-chinese
            
        //     let existingPhoto = td.find('input[name="existing_photo_chinese[]"]').val() ?? '';
        //     td.html(
        //         '<input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" accept="image/*" multiple>' +
        //         '<input type="hidden" name="existing_photo_chinese[]" value="' + existingPhoto + '">'
        //     );
        // });        

        $('#tabel1 tbody tr').each(function() {
            let rowIdx = $(this).index() + 1;
            
            let td = $(this).find('.photo-cell-chinese');
            if (td.length === 0) return;

            let existingPhoto = td.find('input[name="existing_photo_chinese[]"]').val() ?? '';
            td.html(
                '<input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" accept="image/*" id="gambarchinese_' + rowIdx + '" multiple>' +
                '<input type="hidden" name="existing_photo_chinese[]" value=\'' + existingPhoto + '\'>'
            );
        });      

        $('#tabel1 tbody tr').each(function() {
            let td = $(this).find('.data-cell-chinese');
            let existingDataJson = td.find('input[name="existing_data_chinese_json[]"]').val() ?? '';
            
            let rowIdx = $(this).index() + 1;
            td.html(
                '<input type="hidden" name="existing_data_chinese_json[]" value=\'' + existingDataJson + '\'>' +
                '<input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" id="data_chinese_' + rowIdx + '" multiple>'
            );
        });

        $('.delete').removeAttr("disabled");
        // $('.unit').removeAttr("disabled");
        // $('.unit').selectpicker('destroy');
        // $('.unit').selectpicker();

        $('.currency').removeAttr("disabled");
        $('.currency').selectpicker('destroy');
        $('.currency').selectpicker();

        const $rows = $('#tabel1 tbody tr').filter(function() {
            return String($(this).find('input[name="linkid[]"]').val());
        });
        
        $rows.each(function() {
            $(this).find('.btn-delrow').prop('disabled', false);
            $(this).find('.btn-addrow').prop('disabled', false);
        }); 

        // $("input[name='product_name[]']").prop('readonly', false)
        // $("input[name='qty[]']").prop('readonly', false)
        $("input[name='note[]']").prop('disabled', false)
        $("input[name='prodchinesename[]']").prop('disabled', false)
        $("input[name='price[]']").prop('disabled', false)
        $("input[name='supplier[]']").prop('disabled', false)
    }

    // function addDetailRow(btn) {
    //     const $btn = $(btn);
    //     const linkid      = String($btn.data('linkid'));
    //     const product     = $btn.data('product');
    //     const prodChinese = $btn.data('prodchinese');
    //     const qty         = $btn.data('qty');
    //     const unitVal     = $btn.data('unit');

    //     const $allSameRows = $('#tabel1 tbody tr').filter(function() {
    //         return String($(this).find('input[name="linkid[]"]').val()) === linkid;
    //     });

    //     if ($allSameRows.length >= 3) {
    //         Swal.fire({ icon: 'warning', title: 'Maksimal 3 penawaran per produk', timer: 1500, showConfirmButton: false });
    //         return;
    //     }

    //     // Build currency options
    //     let currencyOptions = '<option value=""></option>';
    //     $('#tabel1 tbody tr').first().find('select[name="currency[]"] option').each(function() {
    //         if ($(this).val() !== '') {
    //             currencyOptions += `<option value="${$(this).val()}">${$(this).text()}</option>`;
    //         }
    //     });

    //     const $lastOfGroup = $allSameRows.last();
    //     const $firstOfGroup = $allSameRows.first();
    //     const newCount = $allSameRows.length + 1;   

    //     const newRow = `
    //     <tr class="baris" data-group="${linkid}">
    //         <td class="m-0 p-0 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
    //             <input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" accept="image/*" multiple>
    //             <input type="hidden" name="existing_photo_chinese[]" value="">
    //         </td>
    //         <td class="m-0 p-0 text-center align-middle">
    //             <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
    //                 ${currencyOptions}
    //             </select>
    //         </td>
    //         <td class="m-0 p-0 text-center align-middle">
    //             <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="">
    //         </td>
    //         <td class="m-0 p-0 text-center align-middle">
    //             <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="">
    //         </td>
    //         <td class="m-0 p-0 align-middle">
    //             <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="">
    //         </td>
    //         <td class="m-0 p-0 align-middle data-cell-chinese" style="text-align:center;">
    //             <input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" multiple>
    //             <input type="hidden" name="existing_data_chinese_json[]" value="">
    //         </td>
    //         <td class="m-0 p-0 text-center align-middle">
    //             <input type="hidden" name="linkid[]" value="${linkid}">
    //             <div class="d-flex gap-1 justify-content-center">
    //                 <button type="button" class="btn btn-sm btn-danger btn-delrow" onclick="deleteDetailRow(this)" title="Remove">
    //                     <i class="fa-solid fa-minus"></i>
    //                 </button>
    //                 <button type="button" class="btn btn-sm btn-success btn-addrow" onclick="addDetailRow(this)"
    //                     data-linkid="${linkid}" data-product="${product}" data-prodchinese="${prodChinese}"
    //                     data-qty="${qty}" data-unit="${unitVal}">
    //                     <i class="fa-solid fa-plus"></i>
    //                 </button>
    //             </div>
    //         </td>
    //     </tr>`;

    //     $lastOfGroup.after(newRow);

    //     const $photoChinese = $firstOfGroup.find('.photo-cell-chinese');
    //     if ($photoChinese.length) {
    //         $photoChinese.attr('rowspan', newCount);
    //         $photoChinese.append(
    //             '<hr class="my-1" style="border-color:#dee2e6;">' +
    //             '<div class="photo-chinese-detail">' +
    //                 '<input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" accept="image/*" multiple>' +
    //                 '<input type="hidden" name="existing_photo_chinese[]" value="">' +
    //             '</div>'
    //         );
    //     }        

    //     // Update rowspan
    //     const hasRowspan = $firstOfGroup.find('td[rowspan]').length > 0;
    //     if (hasRowspan) {
    //         $firstOfGroup.find('td[rowspan]').each(function() {
    //             $(this).attr('rowspan', newCount);
    //         });
    //     } else {
    //         // const rowspanCols = [0, 1, 2, 3, 4, 5, 6, 11];
    //         const rowspanCols = [0, 1, 3, 4, 5, 6, 11];
    //         $firstOfGroup.find('td').each(function(i) {
    //             if (rowspanCols.includes(i)) {
    //                 $(this).attr('rowspan', newCount);
    //             }
    //         });
    //     }

    //     $lastOfGroup.next('tr').find('.currency').selectpicker();
    //     updateGroupButtons(linkid);
    // }

    function addDetailRow(btn) {
        const $btn = $(btn);
        const linkid      = String($btn.data('linkid'));
        const product     = $btn.data('product');
        const prodChinese = $btn.data('prodchinese');
        const qty         = $btn.data('qty');
        const unitVal     = $btn.data('unit');
        

        const $allSameRows = $('#tabel1 tbody tr').filter(function() {
            return String($(this).find('input[name="linkid[]"]').val()) === linkid;
        });
        console.log($allSameRows.length+1);
        
        if ($allSameRows.length >= 3) {
            Swal.fire({ icon: 'warning', title: 'Maksimal 3 penawaran per produk', timer: 1500, showConfirmButton: false });
            return;
        }

        let currencyOptions = '<option value=""></option>';
        $('#tabel1 tbody tr').first().find('select[name="currency[]"] option').each(function() {
            if ($(this).val() !== '') {
                currencyOptions += `<option value="${$(this).val()}">${$(this).text()}</option>`;
            }
        });

        const $lastOfGroup  = $allSameRows.last();
        const $firstOfGroup = $allSameRows.first();
        const newCount      = $allSameRows.length + 1;

        const newRow = `
        <tr class="baris" data-group="${linkid}">
            <td class="m-0 p-0 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
                <input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" id="gambarchinese_${newCount}" type="file" accept="image/*" multiple>
                <div class="preview-container d-flex flex-wrap gap-2 mt-2 justify-content-center"
                    id="preview_gambarchinese_${newCount}">
                </div>
                <input type="hidden" name="existing_photo_chinese[]" value=''>
            </td>
            <td class="m-0 p-0 text-center align-middle">
                <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
                    ${currencyOptions}
                </select>
            </td>
            <td class="m-0 p-0 text-center align-middle">
                <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="">
            </td>
            <td class="m-0 p-0 text-center align-middle">
                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="">
            </td>
            <td class="m-0 p-0 align-middle">
                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="">
            </td>
            <td class="m-0 p-0 align-middle data-cell-chinese" style="text-align:center;">
                <input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" multiple>
                <input type="hidden" name="existing_data_chinese_json[]" value="">
            </td>
            <td class="m-0 p-0 text-center align-middle">
                <input type="hidden" name="linkid[]" value="${linkid}">
                <div class="d-flex gap-1 justify-content-center">
                    <button type="button" class="btn btn-sm btn-danger btn-delrow" onclick="deleteDetailRow(this)" title="Remove">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-success btn-addrow" onclick="addDetailRow(this)"
                        data-linkid="${linkid}" data-product="${product}" data-prodchinese="${prodChinese}"
                        data-qty="${qty}" data-unit="${unitVal}">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </td>
        </tr>`;

        $lastOfGroup.after(newRow);

        // ── Update rowspan ─────────────────────────────────────────
        // photo-chinese TIDAK ikut rowspan (per-detail-row)
        // rowspanCols index: 0=no, 1=photo, 2=photo-chinese(SKIP), 3=product-name,
        //                    4=product-chinese-name, 5=qty, 6=uom, 11=attachment
        const hasRowspan = $firstOfGroup.find('td[rowspan]').length > 0;
        if (hasRowspan) {
            $firstOfGroup.find('td[rowspan]').each(function() {
                $(this).attr('rowspan', newCount);
            });
        } else {
            const rowspanIdx = [0, 1, 3, 4, 5, 6, 11]; // skip index 2 (photo-chinese)
            $firstOfGroup.find('td').each(function(i) {
                if (rowspanIdx.includes(i)) {
                    $(this).attr('rowspan', newCount);
                }
            });
        }

        $lastOfGroup.next('tr').find('.currency').selectpicker();
        updateGroupButtons(linkid);
    }    

    function updateGroupButtons(linkid) {
        const $rows = $('#tabel1 tbody tr').filter(function() {
            return String($(this).find('input[name="linkid[]"]').val()) === linkid;
        });
        const count = $rows.length;

        $rows.each(function() {
            $(this).find('.btn-delrow').prop('disabled', count <= 1);
            $(this).find('.btn-addrow').prop('disabled', count >= 3);
        });
    }    

    // function deleteDetailRow(btn) {
    //     const $row = $(btn).closest('tr');
    //     const linkid = String($row.find('input[name="linkid[]"]').val());

    //     const $allSameRows = $('#tabel1 tbody tr').filter(function() {
    //         return String($(this).find('input[name="linkid[]"]').val()) === linkid;
    //     });

    //     if ($allSameRows.length <= 1) {
    //         Swal.fire({ icon: 'warning', title: 'Minimal 1 penawaran harus ada', timer: 1500, showConfirmButton: false });
    //         return;
    //     }

    //     const isFirstRow = $row.is($allSameRows.first());
    //     const remainCount = $allSameRows.length - 1;

    //     // if (isFirstRow) {
    //     //     const $nextRow = $allSameRows.eq(1);
    //     //     const nextRowEl = $nextRow[0];

    //     //     // const rowspanCols = ['no', 'photo', 'photo-chinese', 'product-name', 'product-chinese-name', 'qty', 'uom'];
    //     //     const rowspanCols = ['no', 'photo', 'photo-chinese', 'product-name', 'product-chinese-name', 'qty', 'uom']
    //     //     const currencyTd = nextRowEl.children[0];

    //     //     rowspanCols.forEach(function(col) {
    //     //         const cell = Array.from($row[0].children).find(td => td.dataset.col === col);
    //     //         if (cell) {
    //     //             remainCount <= 1 ? cell.removeAttribute('rowspan') : cell.setAttribute('rowspan', remainCount);
    //     //             nextRowEl.insertBefore(cell, currencyTd);
    //     //         }
    //     //     });

    //     //     const attPI = Array.from($row[0].children).find(td => td.classList.contains('data-cell'));
    //     //     if (attPI) {
    //     //         remainCount <= 1 ? attPI.removeAttribute('rowspan') : attPI.setAttribute('rowspan', remainCount);
    //     //         const targetTd = nextRowEl.children[11];
    //     //         if (targetTd) {
    //     //             nextRowEl.insertBefore(attPI, targetTd);
    //     //         } else {
    //     //             nextRowEl.appendChild(attPI);
    //     //         }
    //     //     }
    //     if (isFirstRow) {
    //         const $nextRow = $allSameRows.eq(1);
    //         const nextRowEl = $nextRow[0];

    //         // photo-chinese TIDAK lagi di rowspanCols
    //         const rowspanCols = ['no', 'photo', 'product-name', 'product-chinese-name', 'qty', 'uom'];

    //         // nextRow.children[0] sekarang = photo-chinese (bukan currency)
    //         const photoChinese = nextRowEl.children[0];

    //         rowspanCols.forEach(function(col) {
    //             const cell = Array.from($row[0].children).find(td => td.dataset.col === col);
    //             if (cell) {
    //                 remainCount <= 1 ? cell.removeAttribute('rowspan') : cell.setAttribute('rowspan', remainCount);
    //                 nextRowEl.insertBefore(cell, photoChinese);
    //             }
    //         });

    //         // Setelah insert 6 rowspan cols, struktur nextRow:
    //         // [0=no, 1=photo, 2=product-name, 3=product-chinese-name, 4=qty, 5=uom,
    //         //  6=photo-chinese, 7=currency, 8=price, 9=supplier, 10=note, 11=att-supplier, 12=action]
    //         // attPI masuk sebelum att-supplier di index 11
    //         const attPI = Array.from($row[0].children).find(td => td.classList.contains('data-cell'));
    //         if (attPI) {
    //             remainCount <= 1 ? attPI.removeAttribute('rowspan') : attPI.setAttribute('rowspan', remainCount);
    //             const targetTd = nextRowEl.children[11];
    //             targetTd ? nextRowEl.insertBefore(attPI, targetTd) : nextRowEl.appendChild(attPI);
    //         }
    //     } else {
    //         const $firstOfGroup = $allSameRows.first();
    //         $firstOfGroup.find('td[rowspan]').each(function() {
    //             remainCount <= 1 ? $(this).removeAttr('rowspan') : $(this).attr('rowspan', remainCount);
    //         });
    //     }
    //     const deletedIndex = Array.from($allSameRows).indexOf($row[0]);
    //     const $photoChinese = $allSameRows.first().find('.photo-cell-chinese');
    //     if ($photoChinese.length) {
    //         const $details = $photoChinese.find('.photo-chinese-detail');
    //         const $target = $details.eq(deletedIndex);
    //         // hapus HR sebelum/sesudah
    //         if (deletedIndex > 0) $target.prev('hr').remove();
    //         else $target.next('hr').remove();
    //         $target.remove();
    //         // update rowspan
    //         remainCount <= 1 
    //             ? $photoChinese.removeAttr('rowspan') 
    //             : $photoChinese.attr('rowspan', remainCount);
    //     }

    //     $row.remove();
    //     updateGroupButtons(linkid); // <-- hanya ini, tidak ada lagi blok "tambah tombol +"
    // }   
    
    function deleteDetailRow(btn) {
        const $row   = $(btn).closest('tr');
        const linkid = String($row.find('input[name="linkid[]"]').val());

        const $allSameRows = $('#tabel1 tbody tr').filter(function() {
            return String($(this).find('input[name="linkid[]"]').val()) === linkid;
        });

        if ($allSameRows.length <= 1) {
            Swal.fire({ icon: 'warning', title: 'Minimal 1 penawaran harus ada', timer: 1500, showConfirmButton: false });
            return;
        }

        const isFirstRow  = $row.is($allSameRows.first());
        const remainCount = $allSameRows.length - 1;

        if (isFirstRow) {
            const $nextRow  = $allSameRows.eq(1);
            const nextRowEl = $nextRow[0];

            const photoChinese = nextRowEl.querySelector('[data-col="photo-chinese"]');

            // ==============================
            // STEP 1
            // pindahkan NO + PHOTO
            // ==============================
            ['no', 'photo'].forEach(function(col) {

                const cell = Array.from($row[0].children)
                    .find(td => td.dataset.col === col);

                if (cell) {

                    remainCount <= 1
                        ? cell.removeAttribute('rowspan')
                        : cell.setAttribute('rowspan', remainCount);

                    nextRowEl.insertBefore(cell, photoChinese);
                }
            });

            // ==============================
            // STEP 2
            // setelah photo chinese
            // insert product cols
            // ==============================
            // const afterPhotoChinese = photoChinese.nextSibling;

            // [
            //     'product-name',
            //     'product-chinese-name',
            //     'qty',
            //     'uom'
            // ].reverse().forEach(function(col) {

            //     const cell = Array.from($row[0].children)
            //         .find(td => td.dataset.col === col);

            //     if (cell) {

            //         remainCount <= 1
            //             ? cell.removeAttribute('rowspan')
            //             : cell.setAttribute('rowspan', remainCount);

            //         if (afterPhotoChinese) {
            //             nextRowEl.insertBefore(cell, afterPhotoChinese);
            //         } else {
            //             nextRowEl.appendChild(cell);
            //         }
            //     }
            // });

            let insertPoint = photoChinese.nextSibling;

            [
                'product-name',
                'product-chinese-name',
                'qty',
                'uom'
            ].forEach(function(col) {

                const cell = Array.from($row[0].children)
                    .find(td => td.dataset.col === col);

                if (cell) {

                    remainCount <= 1
                        ? cell.removeAttribute('rowspan')
                        : cell.setAttribute('rowspan', remainCount);

                    if (insertPoint) {
                        nextRowEl.insertBefore(cell, insertPoint);
                    } else {
                        nextRowEl.appendChild(cell);
                    }

                    // update posisi insert berikutnya
                    insertPoint = cell.nextSibling;
                }
            });            

            // ==============================
            // STEP 3
            // attachment PI sebelum
            // attachment supplier
            // ==============================
            const attPI = Array.from($row[0].children)
                .find(td => td.classList.contains('data-cell'));

            if (attPI) {

                remainCount <= 1
                    ? attPI.removeAttribute('rowspan')
                    : attPI.setAttribute('rowspan', remainCount);

                const attSupplier = nextRowEl.querySelector('.data-cell-chinese');

                attSupplier
                    ? nextRowEl.insertBefore(attPI, attSupplier)
                    : nextRowEl.appendChild(attPI);
            }            
            // const $nextRow  = $allSameRows.eq(1);
            // const nextRowEl = $nextRow[0];
            
            // // photo-chinese TIDAK di rowspanCols karena per-detail-row
            // const rowspanCols  = ['no', 'photo', 'product-name', 'product-chinese-name', 'qty', 'uom'];
            // // const photoChinese = nextRowEl.children[0]; // col[0] nextRow = photo-chinese
            // const photoChinese = nextRowEl.querySelector('[data-col="photo-chinese"]');

            // // Insert 6 rowspan cols sebelum photo-chinese nextRow
            // rowspanCols.forEach(function(col) {
            //     const cell = Array.from($row[0].children).find(td => td.dataset.col === col);
            //     if (cell) {
            //         remainCount <= 1 ? cell.removeAttribute('rowspan') : cell.setAttribute('rowspan', remainCount);
            //         nextRowEl.insertBefore(cell, photoChinese);
            //     }
            // });

            // // Setelah insert 6 col, struktur nextRow:
            // // [0=no,1=photo,2=product-name,3=product-chinese-name,4=qty,5=uom,
            // //  6=photo-chinese,7=currency,8=price,9=supplier,10=note,11=att-supplier,12=action]
            // // attPI masuk sebelum att-supplier (index 11)
            // const attPI = Array.from($row[0].children).find(td => td.classList.contains('data-cell'));
            // if (attPI) {
            //     remainCount <= 1 ? attPI.removeAttribute('rowspan') : attPI.setAttribute('rowspan', remainCount);
            //     const targetTd = nextRowEl.children[11];
            //     // const targetTd = nextRowEl.querySelector('[data-col="att-supplier"]');
            //     targetTd ? nextRowEl.insertBefore(attPI, targetTd) : nextRowEl.appendChild(attPI);
            // }    
        } else {
            const $firstOfGroup = $allSameRows.first();
            $firstOfGroup.find('td[rowspan]').each(function() {
                remainCount <= 1 ? $(this).removeAttr('rowspan') : $(this).attr('rowspan', remainCount);
            });
        }

        $row.remove();
        updateGroupButtons(linkid);
    }    

    function klikPosting(){
        let id_purchaseinquiry = $('#id_purchaseinquiry').val();

        if (id_purchaseinquiry == '' || id_purchaseinquiry == null) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Data tidak ditemukan.' });
            return;
        }     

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
                    url: '/Buying/SupplierOffer/submit',
                    data: {
                        id_purchaseinquiry : id_purchaseinquiry,
                        email_tujuan       : result.value.email,
                        _token             : $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function(){ showBlockUI(); },
                    complete:   function(){ hideBlockUI(); },
                    success: function(data){
                        Swal.fire({ icon: 'success', title: 'Success', text: data.message })
                        .then(() => { klikProses(id_purchaseinquiry); });
                    },
                    error: function(xhr){
                        Swal.fire({ icon: 'error', title: 'Oops...', text: xhr.responseJSON.message });
                    }
                });
            }
        });
    }

    function klikCetak(){
        id_purchaseinquiry = $('#id_purchaseinquiry').val()
        console.log(id_purchaseinquiry);
        

        let printURL = `/Buying/SupplierOffer/print?id_purchaseinquiry=${id_purchaseinquiry}`;
        window.open(printURL, '_blank');
        return   
    }    
</script>
@endsection
