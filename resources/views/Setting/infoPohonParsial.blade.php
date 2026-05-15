{{-- resources/views/Setting/infoPohonParsial.blade.php --}}
<div class="row mb-4" id="pohonParsialWrapper">
    <div class="col-12">
        <div class="card h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="mb-3">Informasi Pohon Parsial</h5>

                <!-- Tombol refresh -->
                <div class="row mb-2">
                    <div class="col-11 pe-0">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <button type="button"
                                        class="nav-link active"
                                        onclick="infoPohonParsial()">
                                    Reload
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Kontainer untuk DataGrid -->
                <div id="infoPohonParsialGrid"
                     style="width:100%; flex:1 1 auto; overflow:hidden;">
                    <!-- dxDataGrid akan diinisialisasi via JS -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal detail Pohon -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pohon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailModalBody"></div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function infoPohonParsial() {
        $.ajax({
            url: '/getInfoPohonParsial',
            dataType: 'json',
            success: function(res) {
                const dataParsial = res.data || [];
                $("#infoPohonParsialGrid").dxDataGrid({
                    dataSource: dataParsial,
                    keyExpr: "ID",
                    wordWrapEnabled: true,
                    showColumnLines: true,
                    showRowLines: true,
                    showBorders: true,
                    allowColumnResizing: true,
                    rowAlternationEnabled: true,
                    height: '100%',             // <- pake 100% agar menyesuaikan parent flex
                    scrolling: { mode: "standard" },
                    paging: { pageSize: 10 },
                    pager: {
                        showPageSizeSelector: true,
                        allowedPageSizes: [10,20,50,100],
                        showInfo: true
                    },
                    searchPanel: { visible: true, placeholder: 'Search...' },
                    filterRow: { visible: true },
                    headerFilter: { visible: true },
                    groupPanel: { visible: true },
                    columns: [
                        { caption:"#", width:40, alignment:"center",
                            cellTemplate: (el, c) => el.text(c.row.rowIndex+1)
                        },
                        { dataField:"ID",      caption:"No.Pohon", alignment:"center" },
                        { dataField:"TransDate",caption:"Tgl", dataType:"date",
                            format:"dd/MM/yyyy", alignment:"center"
                        },
                        { dataField:"Plate",   caption:"Base", alignment:"center" },
                        { dataField:"Kadar",   caption:"Kadar",alignment:"center" },
                        { dataField:"WorkOrder", caption:"SpkPpic", width:200,
                            cellTemplate: function(c, o) {
                                const items = (o.data.WorkOrder||"").split("<br>");
                                let ul = "<ul class='p-0 m-0' style='list-style:none;'>";
                                items.forEach(i=>{
                                    i=i.trim();
                                    if(i) ul+=`<li class="mb-1">
                  <span class="badge"
                        style="
                          background:${o.data.WorkText||'gray'};
                          color:#fff;
                          padding:4px 6px;
                          white-space:normal;
                        ">
                    ${i}
                  </span>
                </li>`;
                                });
                                ul+="</ul>";
                                c.html(ul).css({"white-space":"normal","word-break":"break-word"});
                            }
                        },
                        { dataField:"Product",caption:"PRODUK", width:250,
                            cellTemplate: function(c,o){
                                const ul=$("<ul>").css({margin:0,paddingLeft:"20px"});
                                (o.value||"").split("<br>").forEach(i=>{
                                    if(i.trim()) ul.append($("<li>").text(i.trim()));
                                });
                                c.append(ul).css({"white-space":"normal","word-break":"break-word"});
                            }
                        },
                        { dataField:"Qty",     caption:"Qty", alignment:"center" },
                        { dataField:"StatusPohon", caption:"Status", alignment:"center",
                            cellTemplate:(c,o)=>{
                                const id=o.data.ID, st=o.data.StatusPohon;
                                const cls= st==="Parsial"
                                    ? 'badge bg-warning text-dark'
                                    : 'badge bg-success text-light';
                                c.html(
                                    `<span style="cursor:pointer;" class="${cls}"
                       onclick="showDetailPohon(${id})">
                   ${st.toUpperCase()}
                 </span>`
                                );
                            }
                        }
                    ]
                });
            },
            error: console.error
        });
    }

    function showDetailPohon(id) {
        $.getJSON('/Lain-lain/Produksi/InformasiPohonan/detailTree/'+id, function(res){
            if(!res.success) return alert(res.message);
            const d=res.data, st=d.status, parts=d.missingParts||[];
            let html=`<div class="mb-3"><strong>Status Pohon: ${st}</strong></div>`;
            if(st==="Parsial"){
                html+=`<h5>Part belum lengkap:</h5>
             <table class="table table-bordered table-sm mb-0">
               <thead><tr>
                 <th>WorkOrder</th><th>Part</th><th>PartSKU</th><th>Progress</th>
               </tr></thead><tbody>`;
                parts.forEach(mp=>{
                    html+=`<tr>
                 <td>${mp.WorkOrder}</td>
                 <td>${mp.PartName} (${mp.Part})</td>
                 <td>${mp.PartSKU||''}</td>
                 <td>${mp.Progress||''}</td>
               </tr>`;
                });
                html+="</tbody></table>";
            } else {
                html+="<div>Pohon lengkap.</div>";
            }
            $("#detailModalBody").html(html);
            $("#detailModalLabel").text("Detail Pohon #"+id);
            new bootstrap.Modal($("#detailModal")).show();
        }).fail(()=>alert("Gagal ambil detail pohon."));
    }

    // panggil saat page load
    document.addEventListener('DOMContentLoaded', infoPohonParsial);
</script>
