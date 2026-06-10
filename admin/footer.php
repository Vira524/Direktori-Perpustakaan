  <footer class="main-footer">
    <strong>Copyright 2026 © Vira Febrianti</strong>
  </footer>

  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<!-- jQuery 2.2.3 -->
<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="bootstrap/js/bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- FastClick -->
<script src="plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<script>
  $(function () {
    var dtLanguage = {
      lengthMenu: 'Tampilkan _MENU_ entri',
      search: 'Cari:',
      info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ entri',
      infoEmpty: 'Menampilkan 0 sampai 0 dari 0 entri',
      infoFiltered: '(disaring dari _MAX_ entri)',
      zeroRecords: 'Tidak ada data yang cocok',
      emptyTable: 'Tidak ada data',
      paginate: {
        first: 'Awal',
        last: 'Akhir',
        next: 'Berikutnya',
        previous: 'Sebelumnya'
      }
    };
    var dtDom = '<"row admin-dt-top"<"col-sm-6"l><"col-sm-6"f>>rt<"row admin-dt-bottom"<"col-sm-5"i><"col-sm-7"p>>';

    if ($('#example1').length) {
      if ($.fn.DataTable.isDataTable('#example1')) {
        $('#example1').DataTable().destroy();
      }
      var colDefs = [{ targets: -1, orderable: false }];
      if ($('#example1').hasClass('admin-table-wide') || $('#example1 tbody .admin-thumb').length) {
        colDefs.push({ targets: 1, orderable: false });
      }
      var useScrollX = $('#example1').hasClass('admin-table-wide');
      $('#example1').DataTable({
        autoWidth: false,
        scrollX: useScrollX,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
        dom: dtDom,
        language: dtLanguage,
        columnDefs: colDefs
      });
    }

    if ($('#example2').length) {
      if ($.fn.DataTable.isDataTable('#example2')) {
        $('#example2').DataTable().destroy();
      }
      $('#example2').DataTable({
        paging: true,
        lengthChange: false,
        searching: false,
        ordering: true,
        info: true,
        autoWidth: false,
        dom: dtDom,
        language: dtLanguage
      });
    }
  });
</script>
</body>
</html>
