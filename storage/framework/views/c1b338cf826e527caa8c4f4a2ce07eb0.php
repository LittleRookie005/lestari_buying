


<div class="po-ph">
    <div class="po-ph-left">
        <button class="btn-vx-out" id="btnBatal" onclick="klikBatal()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        <button class="btn-vx-out d-none" id="btnCetak" onclick="klikCetak()">
            <i class="fa-solid fa-print fa-sm"></i> Print
        </button>

        <button class="btn-vx-out d-none" id="btnCetakFinal" onclick="klikPrintFinal()">
            <i class="fa-solid fa-print fa-sm"></i> Print RPI Final
        </button>

        <button class="btn-vx btn-vx-save d-none" id="btnSimpan" onclick="klikSimpan()">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Save
        </button>

        <button class="btn-vx-out d-none" id="btnUbah" onclick="klikUbah()">
            <i class="fa-solid fa-pen fa-sm"></i> Edit
        </button>

        <input type="hidden" id="action" value="">
        <input type="hidden" id="idcari" value="">
    </div>

    <div>
        <button class="btn-vx btn-vx-submit d-none" id="btnPosting" onclick="klikPosting()">
            <i class="fa-solid fa-paper-plane fa-sm"></i>
            
            <span class="d-none d-sm-inline">Submit</span>
            <span class="d-sm-none">Submit</span>
        </button>
    </div>
</div>


<div class="form-fields-wrap">
    <div class="field-group">
        <div>
            <span class="field-label">ID</span>
            <input class="field-input" type="text" id="id_purchaseinquiry" readonly>
        </div>
        <div>
            <span class="field-label">Trans Date</span>
            <input class="field-input" type="date" id="tanggal" value="<?php echo e($tanggal); ?>" disabled>
        </div>
        <div>
            <span class="field-label">Status</span>
            <input class="field-input" type="text" id="status" disabled placeholder="-">
        </div>
    </div>
    <div>
        <span class="field-label">Remarks</span>
        
        <textarea class="field-input field-textarea" id="catatan" rows="2" disabled></textarea>
    </div>
</div>


<div class="table-section" id="tableInputSection">
    <div class="table-section-header">
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:var(--p);margin-right:.4rem;"></i>Items</span>
    </div>

    <form id="form1" autocomplete="off" enctype="multipart/form-data">
        <div class="table-responsive">
            <table class="table table-sm table-bordered" id="tabel1" style="margin-bottom:.5rem;">
                <thead>
                    <tr style="text-align:center;">
                        <th>NO.</th>
                        <th>Photo</th>
                        <th>Photo Chinese</th>
                        <th>Product Name</th>
                        <th>Product Chinese Name</th>
                        <th>Qty</th>
                        <th>UOM</th>
                        <th>Currency</th>
                        <th>Price</th>
                        <?php if(session('LevelUser') == "Superuser"): ?>
                            <th>Supplier</th>
                        <?php endif; ?>
                        <th>Remarks</th>
                        <th>Attachment</th>
                        <th>Att. Supplier</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="text-center"></tbody>
            </table>
        </div>
        <button type="button" class="btn-add-row d-none" onclick="newRow()" id="btnAddRow">
            <i class="fas fa-plus fa-xs"></i> Add Row
        </button>
    </form>
</div>


<div class="table-section d-none" id="tampilSection">
    <div class="table-section-header">
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:var(--p);margin-right:.4rem;"></i>Items</span>
    </div>
    <div id="tampil"></div>
</div><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/data.blade.php ENDPATH**/ ?>