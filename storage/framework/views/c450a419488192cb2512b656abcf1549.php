

<?php $__env->startSection('css'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="row" id="infopurchaseinformation">
        </div>
    </div>
</div>
<?php echo $__env->make('layouts.InformasiPurchaseInformation.modalinfopi', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    let cardColor, shadeColor, labelColor, headingColor, barBgColor, borderColor;

    if (isDarkStyle) {
        cardColor = config.colors_dark.cardColor;
        labelColor = config.colors_dark.textMuted;
        headingColor = config.colors_dark.headingColor;
        shadeColor = 'dark';
        barBgColor = '#8692d014';
        borderColor = config.colors_dark.borderColor;
    } else {
        cardColor = config.colors.cardColor;
        labelColor = config.colors.textMuted;
        headingColor = config.colors.headingColor;
        shadeColor = '';
        barBgColor = '#4b465c14';
        borderColor = config.colors.borderColor;
    }

    $(document).ready(function() {
        infopurchaseinformation();
    });

    function infopurchaseinformation(){
        $.ajax({
            type: 'GET',
            url: "/infopurchaseinformation",
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {     
                $('#infopurchaseinformation').html(data.html);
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

    function klikDetailInfo(SW){
        data = {
            SW: SW
        };

        $.ajax({
            type: 'GET',
            url: "/infodetailPI",
            data: data,
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {     
                $("#modal1").html(data.html);
                $('#modalinfo').modal('show');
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

    function klikCetakInfo(id_purchaseinquiry){

        let printURL = `/printPI?id_purchaseinquiry=${id_purchaseinquiry}`;
        window.open(printURL, '_blank');
        return   
    }  

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/layouts/main.blade.php ENDPATH**/ ?>