</div>
<script src="<?= e(BASE_URL) ?>/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="<?= e(BASE_URL) ?>/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(BASE_URL) ?>/public/assets/adminlte/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= e(BASE_URL) ?>/public/assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= e(BASE_URL) ?>/public/assets/adminlte/dist/js/adminlte.min.js"></script>
<script>
  (function () {
    var tables = document.querySelectorAll('.datatable');
    tables.forEach(function (table) {
      if (window.jQuery && jQuery.fn.DataTable) {
        jQuery(table).DataTable({
          paging: false,
          searching: true,
          ordering: true,
          info: false
        });
      }
    });
  })();
</script>
</body>
</html>

