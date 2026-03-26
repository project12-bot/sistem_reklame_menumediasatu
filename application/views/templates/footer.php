</div><!-- /content-wrapper -->
</div><!-- /main-content -->

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
// Sidebar toggle mobile
$('#sidebarToggle').on('click', function(){
    $('#sidebar').toggleClass('open');
});
// Fullscreen
$('#fullscreenBtn').on('click', function(){
    if(!document.fullscreenElement) document.documentElement.requestFullscreen();
    else document.exitFullscreen();
});
// Auto-init DataTables
$('.datatable').DataTable({
    language: {
        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
    },
    responsive: true
});
// Flash messages via SweetAlert
<?php if($this->session->flashdata('success')): ?>
Swal.fire({icon:'success',title:'Berhasil',text:'<?= $this->session->flashdata("success") ?>',timer:2500,showConfirmButton:false});
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
Swal.fire({icon:'error',title:'Gagal',text:'<?= $this->session->flashdata("error") ?>'});
<?php endif; ?>
</script>
<?= isset($extra_js) ? $extra_js : '' ?>
</body>
</html>
