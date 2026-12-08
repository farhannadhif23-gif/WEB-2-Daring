<!-- Main Footer -->
<footer class="main-footer">
    <strong>Copyright &copy; <?= date('Y') ?> <a href="<?= base_url('/') ?>">CI4_ProjectDaring_25.230.0014</a>.</strong>
    Pemrograman Web 2 &mdash; Integrasi CodeIgniter 4 &amp; AdminLTE.
    <div class="float-right d-none d-sm-inline-block">
        <b>AdminLTE</b> 3.2.0 &bull; <b>CI</b> <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?>
    </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
</aside>
<!-- /.control-sidebar -->

<!-- jQuery -->
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- OverlayScrollbars -->
<script src="<?= base_url('assets/vendor/overlayScrollbars/js/jquery.overlayScrollbars.min.js') ?>"></script>
<!-- ChartJS -->
<script src="<?= base_url('assets/vendor/chart.js/Chart.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>

<?= $this->renderSection('scripts') ?>
