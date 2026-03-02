<div class="content">
    <div class="container-fluid">
    <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                                                        <h4 class="m-t-0 header-title mb-0">Data Riwayat Penelitian</h4>
                                                        <div class="d-flex align-items-center flex-wrap gap-4">
                                                            <div class="d-flex align-items-center">
                                                                <label for="filter_prodi" class="form-label mb-0 me-3 fw-semibold" style="font-size: 14px;">Prodi:</label>
                                                                <select id="filter_prodi" class="form-select form-select-sm" style="min-width: 220px; height: 42px; font-size: 14px;">
                                                                    <option value="">-- Pilih Prodi --</option>
                                                                    <?php foreach ($prodi_list as $p) { ?>
                                                                        <option value="<?= $p->prodi ?>"><?= $p->prodi ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <label for="filter_tahun" class="form-label mb-0 me-3 fw-semibold" style="font-size: 14px;">Tahun / Semester:</label>
                                                                <select id="filter_tahun" class="form-select form-select-sm" style="min-width: 180px; height: 42px; font-size: 14px;">
                                                                    <option value="">-- Pilih Semester --</option>
                                                                    <?php foreach ($tahun_list as $t) { ?>
                                                                        <option value="<?= $t->tahun ?>"><?= $t->tahun ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <p class="text-muted font-14 m-b-30">
                                                        Data penelitian pendanaan institusi.
                                                    </p>

                                                    <input type="hidden" class="csrfname_token" 
                                                        name="<?= $this->security->get_csrf_token_name(); ?>" 
                                                        value="<?= $this->security->get_csrf_hash(); ?>">

                                    <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Semester</th>
                                            <th>Proposal</th>
                                            <th>Laporan</th>
                                            <th>Judul</th>
                                            <th>Ketua</th>
                                            <th>NIDN</th>
                                            <th>Anggota</th>
                                            <th>Prodi</th>
                                            <th>Nominal</th>
                                        </tr>
                                        </thead>

                                        
                                    </table>
                                </div>
                            </div>
                        </div>
        <!-- end row -->
    </div> <!-- container -->
</div>

<!-- Required datatable js -->
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/jszip.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/pdfmake.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/vfs_fonts.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.html5.min.js"></script>
<script src="<?php echo base_url()?>assets/adminto/assets/plugins/datatables/buttons.print.min.js"></script>
<!-- file uploads js -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/fileuploads/js/dropify.min.js"></script>
<script type="text/javascript">
            // Dropify
            $('.dropify').dropify({
                     messages: {
                    'default': 'Drag and drop a file here or click',
                    'replace': 'Drag and drop or click to replace',
                    'remove': 'Remove',
                    'error': 'Ooops, something wrong appended.'
                },
                error: {
                    'fileSize': 'The file size is too big (1M max).'
                }
            });

            $(document).ready(function() {
                var table = $('#datatable').DataTable({
                    "lengthMenu": [
                        [10, 25, 50, -1],
                        [10, 25, 50, "All"]
                    ],
                    "dom": 'Blfrtip',
                    "buttons": ['copy', 'excel', 'pdf'],
                    "processing": true,
                    "serverSide": true,
                    "order": [],
                    "ajax": {
                        "url": "<?php echo base_url('operator/Riwayat/data_penelitian') ?>",
                        "type": "POST",
                        "data": function(d) {
                            d.tahun = $('#filter_tahun').val();
                            d.prodi = $('#filter_prodi').val();
                        }
                    },
                    "columnDefs": [{
                        "targets": [-1],
                        "orderable": false,
                    }]
                });
                $('#filter_tahun, #filter_prodi').change(function() {
                    table.ajax.reload();
                });
            });

        </script>
