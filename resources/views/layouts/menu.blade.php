<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu bg-menu-theme flex-grow-0">
    <div class="container-fluid d-flex h-100">
        <ul class="menu-inner">
            <!-- Dashboards -->
            <li class="menu-item active">
                <a href="{{ route('dashboard.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div>{{ __('labels.dashboards') }}</div>
                </a>
            </li>

            {{-- @foreach ($menu_categoris as $category)
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    {!! $category->Icon !!}
                    <div>{!! $category->Name !!}</div>
                </a>
                @if (count($category->childs))
                @include('layouts.menuChild',['childs' => $category->childs])
                @endif

            </li>
            @endforeach --}}

            <!-- Buying -->
            <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                    <div>{{ __('labels.buying') }}</div>
                </a>

                <ul class="menu-sub">
                    @if (session('LevelUser') == "Supplier")
                        <li class="menu-item">
                            <a href="/Buying/SupplierOffer" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-report-money"></i>
                                <div>{{ __('labels.purchase_information') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RPIFinal" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-circle-check"></i>
                                <div>{{ __('labels.purchase_information_final') }}</div>
                            </a>
                        </li>                               
                        <li class="menu-item">
                            <a href="/Buying/Quotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-invoice"></i>
                                <div>{{ __('labels.quotation') }}</div>
                            </a>
                        </li>   
                        <li class="menu-item">
                            <a href="/Buying/TechnicianRequest" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                                <div>{{ __('labels.technician_request') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/DeliveryNote" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                                <div>{{ __('labels.delivery_note') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInvoice" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-dollar"></i>
                                <div>{{ __('labels.purchase_invoice') }}</div>
                            </a>
                        </li>
                    @elseif(session('LevelUser') == 'Admin Pembelian')
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInquiry" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div>{{ __('labels.purchase_information') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RequestQuotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-send"></i>
                                <div>{{ __('labels.request_quotation') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div>{{ __('labels.purchase_order') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/TechnicianRequest" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                                <div>{{ __('labels.technician_request') }}</div>
                            </a>
                        </li>
                    @elseif(in_array(session('LevelUser'), ['Manager Akunting','Admin Akunting 1','Admin Akunting 2','Admin Akunting 3']))
                        <li class="menu-item">
                            <a href="/Buying/AccountingAllocation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-arrows-split-2"></i>
                                <div>{{ __('labels.accounting_allocation') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div>{{ __('labels.purchase_order') }}</div>
                            </a>
                        </li>
                    @else
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInquiry" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div>{{ __('labels.purchase_information') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/SupplierOffer" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-report-money"></i>
                                <div>{{ __('labels.supplier_offer') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/RPIFinal" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-circle-check"></i>
                                <div>{{ __('labels.purchase_information_final') }}</div>
                            </a>
                        </li>                        
                        <li class="menu-item">
                            <a href="/Buying/RequestQuotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-send"></i>
                                <div>{{ __('labels.request_quotation') }}</div>
                            </a>
                        </li>                        
                        <li class="menu-item">
                            <a href="/Buying/Quotation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-invoice"></i>
                                <div>{{ __('labels.quotation') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/AccountingAllocation" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-arrows-split-2"></i>
                                <div>{{ __('labels.accounting_allocation') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseOrder" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-shopping-cart"></i>
                                <div>{{ __('labels.purchase_order') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/TechnicianRequest" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-user-cog"></i>
                                <div>{{ __('labels.technician_request') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/DeliveryNote" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-truck-delivery"></i>
                                <div>{{ __('labels.delivery_note') }}</div>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="/Buying/PurchaseInvoice" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-file-dollar"></i>
                                <div>{{ __('labels.purchase_invoice') }}</div>
                            </a>
                        </li>
                    @endif
                </ul>
            </li>

            @if (session('LevelUser') == "Superuser")
                <!-- GeneralAffair -->
                <li class="menu-item">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons ti ti-building"></i>
                        <div>{{ __('labels.general_affair') }}</div>
                    </a>

                    <ul class="menu-sub">              
                        <li class="menu-item">
                            <a href="/GeneralAffair/AssetManagement" class="menu-link">
                                <i class="menu-icon tf-icons ti ti-message-question"></i>
                                <div>{{ __('labels.asset_management') }}</div>
                            </a>
                        </li>                                                      
                    </ul>
                </li>
            @endif

            <!-- Manajemen Konten -->
            {{-- <li class="menu-item">
                <a href="javascript:void(0)" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-layout-grid"></i>
                    <div data-i18n="Manajemen Konten">Manajemen Konten</div>
                </a>

                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/Berita-Update" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-news"></i>
                            <div>Berita & Update</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/Galeri" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-photo"></i>
                            <div data-i18n="Galeri & Banner">Galeri & Banner</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/FAQ" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-help-circle"></i>
                            <div data-i18n="FAQ">FAQ</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/Event-Agenda" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-calendar-event"></i>
                            <div data-i18n="Event & Agenda">Event & Agenda</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/File-Manager" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-cloud-upload"></i>
                            <div data-i18n="Download & Upload File">Download & Upload File</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/Cabang" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-map-pin"></i>
                            <div data-i18n="Cabang">Cabang</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="/Admin/Manajemen-Konten/Video" class="menu-link">
                            <i class="menu-icon tf-icons ti ti-video"></i>
                            <div data-i18n="Video">Video</div>
                        </a>
                    </li>
                </ul>
            </li> --}}
        </ul>
    </div>
</aside>