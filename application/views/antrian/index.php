<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'antrian']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Kanban Antrian Produksi', 'breadcrumb'=>[['label'=>'Lean Manufacturing'],['label'=>'Kanban','active'=>true]]]); ?>

<style>
.kanban-board { display: flex; gap: 16px; overflow-x: auto; padding-bottom: 12px; }
.kanban-col {
    min-width: 240px; flex: 1;
    background: var(--body-bg);
    border-radius: var(--radius);
    border: 1px solid var(--border);
}
.kanban-col-header {
    padding: 12px 16px; font-family:'Plus Jakarta Sans',sans-serif;
    font-weight: 700; font-size: 13px; border-radius: var(--radius) var(--radius) 0 0;
    display: flex; align-items: center; gap: 8px;
    border-bottom: 1px solid var(--border);
}
.kanban-body { padding: 10px; min-height: 200px; }
.kanban-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 10px;
    cursor: grab;
    box-shadow: var(--shadow);
    transition: box-shadow .2s, transform .2s;
}
.kanban-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-2px); }
.kanban-card .card-no { font-size: 10px; color: var(--text-muted); margin-bottom: 4px; }
.kanban-card .card-title { font-weight: 700; font-size: 13px; margin-bottom: 6px; }
.kanban-card .card-meta { font-size: 11px; color: var(--text-muted); }
.kanban-card .card-footer-info { display:flex; align-items:center; justify-content:space-between; margin-top:8px; }
.kanban-card .avatar-sm {
    width: 24px; height: 24px; border-radius: 50%;
    background: linear-gradient(135deg,var(--primary),var(--accent));
    display: flex; align-items:center; justify-content:center;
    font-size: 10px; font-weight: 700; color: #fff;
}
.kanban-count {
    width: 22px; height: 22px; border-radius: 50%;
    background: rgba(255,255,255,0.3);
    display: flex; align-items:center; justify-content:center;
    font-size: 11px; font-weight: 700; color: #fff;
    margin-left: auto;
}
.wip-bar { height: 4px; border-radius: 2px; background: var(--border); margin: 0 16px 10px; }
.wip-fill { height: 100%; border-radius: 2px; }
.priority-high   { border-left: 3px solid #e03c31; }
.priority-medium { border-left: 3px solid #f4a100; }
.priority-low    { border-left: 3px solid #00a36e; }
</style>

<!-- Summary Stats -->
<div class="row mb-3">
    <div class="col-6 col-md-3 mb-2"><div class="card p-3 text-center"><div style="font-size:22px;font-weight:800;color:var(--primary)">5</div><div style="font-size:12px;color:var(--text-muted)">Order Masuk</div></div></div>
    <div class="col-6 col-md-3 mb-2"><div class="card p-3 text-center"><div style="font-size:22px;font-weight:800;color:var(--warning)">4</div><div style="font-size:12px;color:var(--text-muted)">Dalam Desain</div></div></div>
    <div class="col-6 col-md-3 mb-2"><div class="card p-3 text-center"><div style="font-size:22px;font-weight:800;color:var(--info)">6</div><div style="font-size:12px;color:var(--text-muted)">Produksi</div></div></div>
    <div class="col-6 col-md-3 mb-2"><div class="card p-3 text-center"><div style="font-size:22px;font-weight:800;color:var(--success)">3</div><div style="font-size:12px;color:var(--text-muted)">Siap Pasang</div></div></div>
</div>

<!-- Kanban Board -->
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-stream"></i></div>
        <span class="card-title">Board Kanban — Alur Lean Manufacturing</span>
        <div class="ml-auto">
            <small class="text-muted">WIP Limit aktif | Drag & drop untuk memindahkan</small>
        </div>
    </div>
    <div class="card-body" style="overflow-x:auto">
        <div class="kanban-board" id="kanbanBoard">

            <!-- Col 1: Order -->
            <div class="kanban-col" id="col-order" data-col="order">
                <div class="kanban-col-header" style="background:linear-gradient(90deg,var(--primary),var(--primary-light));color:#fff">
                    <i class="fas fa-inbox"></i> Order Masuk
                    <span class="kanban-count">5</span>
                </div>
                <div class="wip-bar"><div class="wip-fill" style="width:100%;background:var(--primary)"></div></div>
                <div class="kanban-body" id="body-order">
                    <div class="kanban-card priority-high" draggable="true" data-id="101">
                        <div class="card-no">PO-2025-101</div>
                        <div class="card-title">Billboard Promo Ramadan</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>PT Sinar Mas | <i class="fas fa-ruler-combined mr-1"></i>4×8m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#ffeaea;color:#e03c31;font-size:10px">HIGH</span>
                            <div class="d-flex align-items-center gap-1">
                                <div class="avatar-sm">RS</div>
                                <small class="text-muted ml-1">2h lalu</small>
                            </div>
                        </div>
                    </div>
                    <div class="kanban-card priority-medium" draggable="true" data-id="102">
                        <div class="card-no">PO-2025-102</div>
                        <div class="card-title">Neon Box Toko Elektronik</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>CV Tekno Jaya | <i class="fas fa-ruler-combined mr-1"></i>2×1m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#fff8e5;color:#b07a00;font-size:10px">MED</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">BW</div><small class="text-muted ml-1">1h lalu</small></div>
                        </div>
                    </div>
                    <div class="kanban-card priority-low" draggable="true" data-id="103">
                        <div class="card-no">PO-2025-103</div>
                        <div class="card-title">Spanduk Grand Opening</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>Bp. Hartono | <i class="fas fa-ruler-combined mr-1"></i>6×1m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#e5f9f2;color:#007a4d;font-size:10px">LOW</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">DP</div><small class="text-muted ml-1">3h lalu</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 2: Desain -->
            <div class="kanban-col" id="col-design" data-col="design">
                <div class="kanban-col-header" style="background:linear-gradient(90deg,#6c3fc5,#9b6af5);color:#fff">
                    <i class="fas fa-pencil-ruler"></i> Desain
                    <span class="kanban-count">4</span>
                </div>
                <div class="wip-bar"><div class="wip-fill" style="width:80%;background:#6c3fc5"></div></div>
                <div class="kanban-body" id="body-design">
                    <div class="kanban-card priority-high" draggable="true" data-id="098">
                        <div class="card-no">PO-2025-098</div>
                        <div class="card-title">LED Display Mall Central</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>PT Maju Retail | <i class="fas fa-ruler-combined mr-1"></i>3×2m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#ffeaea;color:#e03c31;font-size:10px">HIGH</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">AN</div><small class="text-muted ml-1">5h lalu</small></div>
                        </div>
                    </div>
                    <div class="kanban-card priority-medium" draggable="true" data-id="099">
                        <div class="card-no">PO-2025-099</div>
                        <div class="card-title">Running Text Bank BCA</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>PT BCA | <i class="fas fa-ruler-combined mr-1"></i>8×0.5m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#fff8e5;color:#b07a00;font-size:10px">MED</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">FH</div><small class="text-muted ml-1">1d lalu</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 3: Produksi -->
            <div class="kanban-col" id="col-prod" data-col="prod">
                <div class="kanban-col-header" style="background:linear-gradient(90deg,#f4a100,#ffcb47);color:#fff">
                    <i class="fas fa-industry"></i> Produksi
                    <span class="kanban-count">6</span>
                </div>
                <div class="wip-bar"><div class="wip-fill" style="width:100%;background:#f4a100"></div></div>
                <div class="kanban-body" id="body-prod">
                    <div class="kanban-card priority-high" draggable="true" data-id="090">
                        <div class="card-no">PO-2025-090</div>
                        <div class="card-title">Videotron Bundaran HI</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>PT Telkom | <i class="fas fa-ruler-combined mr-1"></i>5×3m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#ffeaea;color:#e03c31;font-size:10px">HIGH</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">TK</div><small class="text-muted ml-1">2d lalu</small></div>
                        </div>
                    </div>
                    <div class="kanban-card priority-medium" draggable="true" data-id="091">
                        <div class="card-no">PO-2025-091</div>
                        <div class="card-title">Billboard Kemang</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>PT Garuda | <i class="fas fa-ruler-combined mr-1"></i>4×6m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#fff8e5;color:#b07a00;font-size:10px">MED</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">MR</div><small class="text-muted ml-1">1d lalu</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 4: QC -->
            <div class="kanban-col" id="col-qc" data-col="qc">
                <div class="kanban-col-header" style="background:linear-gradient(90deg,#007cb9,#38b6e5);color:#fff">
                    <i class="fas fa-search-plus"></i> QC / Inspeksi
                    <span class="kanban-count">2</span>
                </div>
                <div class="wip-bar"><div class="wip-fill" style="width:40%;background:#007cb9"></div></div>
                <div class="kanban-body" id="body-qc">
                    <div class="kanban-card priority-low" draggable="true" data-id="085">
                        <div class="card-no">PO-2025-085</div>
                        <div class="card-title">Neon Box Apotek Sehat</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>Apotek Sehat | <i class="fas fa-ruler-combined mr-1"></i>1.5×0.5m</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#e5f9f2;color:#007a4d;font-size:10px">LOW</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">SN</div><small class="text-muted ml-1">3d lalu</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 5: Pemasangan -->
            <div class="kanban-col" id="col-install" data-col="install">
                <div class="kanban-col-header" style="background:linear-gradient(90deg,#e8480c,#ff7a45);color:#fff">
                    <i class="fas fa-tools"></i> Pemasangan
                    <span class="kanban-count">3</span>
                </div>
                <div class="wip-bar"><div class="wip-fill" style="width:60%;background:var(--accent)"></div></div>
                <div class="kanban-body" id="body-install">
                    <div class="kanban-card priority-high" draggable="true" data-id="080">
                        <div class="card-no">PO-2025-080</div>
                        <div class="card-title">Billboard Semanggi</div>
                        <div class="card-meta"><i class="fas fa-user mr-1"></i>PT XL Axiata | <i class="fas fa-map-marker-alt mr-1"></i>Semanggi</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#ffeaea;color:#e03c31;font-size:10px">HIGH</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">AR</div><small class="text-muted ml-1">hari ini</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 6: Selesai -->
            <div class="kanban-col" id="col-done" data-col="done">
                <div class="kanban-col-header" style="background:linear-gradient(90deg,#00a36e,#00d68f);color:#fff">
                    <i class="fas fa-check-double"></i> Selesai
                    <span class="kanban-count">34</span>
                </div>
                <div class="wip-bar"><div class="wip-fill" style="width:100%;background:#00a36e"></div></div>
                <div class="kanban-body" id="body-done">
                    <div class="kanban-card" draggable="true" data-id="075">
                        <div class="card-no">PO-2025-075</div>
                        <div class="card-title">Billboard SCBD</div>
                        <div class="card-meta"><i class="fas fa-check-circle text-success mr-1"></i>Selesai 12 Mar 2025</div>
                        <div class="card-footer-info">
                            <span class="badge" style="background:#e5f9f2;color:#007a4d;font-size:10px">DONE</span>
                            <div class="d-flex align-items-center gap-1"><div class="avatar-sm">YP</div></div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /kanban-board -->
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
// Drag & Drop Kanban
const kanbanBodies = document.querySelectorAll('.kanban-body');
let dragCard = null;

document.querySelectorAll('.kanban-card').forEach(card => {
    card.addEventListener('dragstart', () => { dragCard = card; setTimeout(() => card.style.opacity = '.4', 0); });
    card.addEventListener('dragend', () => { card.style.opacity = '1'; dragCard = null; });
});

kanbanBodies.forEach(body => {
    body.addEventListener('dragover', e => { e.preventDefault(); body.style.background = 'rgba(37,87,167,0.05)'; });
    body.addEventListener('dragleave', () => { body.style.background = ''; });
    body.addEventListener('drop', e => {
        e.preventDefault();
        body.style.background = '';
        if(dragCard) {
            body.appendChild(dragCard);
            // Update count badges
            updateCounts();
            Swal.fire({ icon:'success', title:'Status Diperbarui', timer:1200, showConfirmButton:false, toast:true, position:'top-end' });
        }
    });
});

function updateCounts(){
    document.querySelectorAll('.kanban-col').forEach(col => {
        const count = col.querySelectorAll('.kanban-card').length;
        col.querySelector('.kanban-count').textContent = count;
    });
}
</script>
