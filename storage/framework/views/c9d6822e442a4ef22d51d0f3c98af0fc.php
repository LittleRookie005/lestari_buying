<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
    <div class="container-fluid d-flex h-100">
        <ul class="menu-inner">
            <!-- Dashboards -->
            <li class="menu-item active">
                <a href="<?php echo e(route('dashboard.index')); ?>" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div data-i18n="Dashboards">Dashboards</div>
                </a>
            </li>

            

            <!-- Buying -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                    <div data-i18n="Buying">Buying</div>
                </a>

                <ul class="menu-sub">
                    <?php if(session('LevelUser') == "Supplier"): ?>
                        <li class="menu-item">
                            <a href="/Buying/SupplierOffer" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-report-money"></i>
                                <div>Purchase Information</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RPIFinal" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-circle-check"></i>
                                <div>Purchase Information Final</div>
                            </a>
                        </li>                               
                        <li class="menu-item">
                            <a href="/Buying/Quotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-invoice"></i>
                                <div>Quotation</div>
                            </a>
                        </li>   
                        <li class="menu-item">
                            <a href="/Buying/DeliveryNote" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                                <div>Delivery Note</div>
                            </a>
                        </li>                            
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInvoice" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-dollar"></i>
                                <div>Purchase Invoice</div>
                            </a>
                        </li>                                               
                    <?php elseif(session('LevelUser') == 'Admin Pembelian'): ?>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInquiry" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div>Purchase Information</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RequestQuotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-send"></i>
                                <div>Request Quotation</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div>Purchase Order</div>
                            </a>
                        </li>
                    <?php else: ?>                
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInquiry" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div>Purchase Information</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/SupplierOffer" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-report-money"></i>
                                <div>Supplier Offer</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RPIFinal" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-circle-check"></i>
                                <div>Purchase Information Final</div>
                            </a>
                        </li>                        
                        <li class="menu-item">
                            <a href="/Buying/RequestQuotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-send"></i>
                                <div>Request Quotation</div>
                            </a>
                        </li>                        
                        <li class="menu-item">
                            <a href="/Buying/Quotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-invoice"></i>
                                <div>Quotation</div>
                            </a>
                        </li>    
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div>Purchase Order</div>
                            </a>
                        </li>    
                        <li class="menu-item">
                            <a href="/Buying/DeliveryNote" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                                <div>Delivery Note</div>
                            </a>
                        </li>                         
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInvoice" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-dollar"></i>
                                <div>Purchase Invoice</div>
                            </a>
                        </li>                                                             
                    <?php endif; ?>
                </ul>
            </li>

            <?php if(session('LevelUser') == "Superuser"): ?>
                <!-- GeneralAffair -->
                <li class="menu-item">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                        <div data-i18n="General Affair">General Affair</div>
                    </a>

                    <ul class="menu-sub">              
                        <li class="menu-item">
                            <a href="/GeneralAffair/AssetManagement" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div>Asset Management</div>
                            </a>
                        </li>                                                      
                    </ul>
                </li>
            <?php endif; ?>

            <!-- Manajemen Konten -->
            
        </ul>
    </div>
</aside><?php /**PATH /var/www/lestari_buying/resources/views/layouts/menu.blade.php ENDPATH**/ ?>