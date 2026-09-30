<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
    <div class="container-fluid d-flex h-100">
        <ul class="menu-inner">
            <!-- Dashboards -->
            <li class="menu-item active">
                <a href="<?php echo e(route('dashboard.index')); ?>" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div><?php echo e(__('labels.dashboards')); ?></div>
                </a>
            </li>

            

            <!-- Buying -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                    <div><?php echo e(__('labels.buying')); ?></div>
                </a>

                <ul class="menu-sub">
                    <?php if(session('LevelUser') == "Supplier"): ?>
                        <li class="menu-item">
                            <a href="/Buying/SupplierOffer" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-report-money"></i>
                                <div><?php echo e(__('labels.purchase_information')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RPIFinal" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-circle-check"></i>
                                <div><?php echo e(__('labels.purchase_information_final')); ?></div>
                            </a>
                        </li>                               
                        <li class="menu-item">
                            <a href="/Buying/Quotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-invoice"></i>
                                <div><?php echo e(__('labels.quotation')); ?></div>
                            </a>
                        </li>   
                        <li class="menu-item">
                            <a href="/Buying/TechnicianRequest" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                                <div><?php echo e(__('labels.technician_request')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/DeliveryNote" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                                <div><?php echo e(__('labels.delivery_note')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInvoice" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-dollar"></i>
                                <div><?php echo e(__('labels.purchase_invoice')); ?></div>
                            </a>
                        </li>
                    <?php elseif(session('LevelUser') == 'Admin Pembelian'): ?>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInquiry" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div><?php echo e(__('labels.purchase_information')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RequestQuotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-send"></i>
                                <div><?php echo e(__('labels.request_quotation')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div><?php echo e(__('labels.purchase_order')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/TechnicianRequest" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                                <div><?php echo e(__('labels.technician_request')); ?></div>
                            </a>
                        </li>
                    <?php elseif(in_array(session('LevelUser'), ['Manager Akunting','Admin Akunting 1','Admin Akunting 2','Admin Akunting 3'])): ?>
                        <li class="menu-item">
                            <a href="/Buying/AccountingAllocation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-arrows-split-2"></i>
                                <div><?php echo e(__('labels.accounting_allocation')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div><?php echo e(__('labels.purchase_order')); ?></div>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInquiry" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div><?php echo e(__('labels.purchase_information')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/SupplierOffer" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-report-money"></i>
                                <div><?php echo e(__('labels.supplier_offer')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RPIFinal" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-circle-check"></i>
                                <div><?php echo e(__('labels.purchase_information_final')); ?></div>
                            </a>
                        </li>                        
                        <li class="menu-item">
                            <a href="/Buying/RequestQuotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-send"></i>
                                <div><?php echo e(__('labels.request_quotation')); ?></div>
                            </a>
                        </li>                        
                        <li class="menu-item">
                            <a href="/Buying/Quotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-invoice"></i>
                                <div><?php echo e(__('labels.quotation')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/AccountingAllocation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-arrows-split-2"></i>
                                <div><?php echo e(__('labels.accounting_allocation')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div><?php echo e(__('labels.purchase_order')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/TechnicianRequest" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                                <div><?php echo e(__('labels.technician_request')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/DeliveryNote" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                                <div><?php echo e(__('labels.delivery_note')); ?></div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInvoice" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-dollar"></i>
                                <div><?php echo e(__('labels.purchase_invoice')); ?></div>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </li>

            <?php if(session('LevelUser') == "Superuser"): ?>
                <!-- GeneralAffair -->
                <li class="menu-item">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons ti ti-building"></i>
                        <div><?php echo e(__('labels.general_affair')); ?></div>
                    </a>

                    <ul class="menu-sub">              
                        <li class="menu-item">
                            <a href="/GeneralAffair/AssetManagement" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div><?php echo e(__('labels.asset_management')); ?></div>
                            </a>
                        </li>                                                      
                    </ul>
                </li>
            <?php endif; ?>

            <!-- Manajemen Konten -->
            
        </ul>
    </div>
</aside><?php /**PATH /var/www/lestari_buying/resources/views/layouts/menu.blade.php ENDPATH**/ ?>