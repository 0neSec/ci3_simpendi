<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card-box table-responsive">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div>
                            <h4 class="m-t-0 header-title">Data Hibah Institusi</h4>
                            <p class="text-muted font-14 m-b-30">
                                Data hibah pendanaan institusi kategori penelitian dan pengabdian keseluruhan.
                            </p>
                        </div>

                        <div class="d-flex align-items-center">
                            <a href="<?= "Hibah/export?tahun=" . $semester ?>" class="btn btn-primary m-r-10 rounded">Export Sinta</a>

                            <select class="form-control w-auto" onchange="location = 'Hibah?tahun='+this.value;">
                                <?php foreach ($tahuns as $item) { ?>
                                    <option value="<?= $item->tahun; ?>" <?= ($item->tahun == $semester) ? 'selected' : ''; ?>>
                                        <?= substr_replace($item->tahun, '/', 4, 1); ?>
                                    </option>
                                <?php } ?>

                                <option value="semua" <?= ($semester == 'semua') ? 'selected' : ''; ?>>
                                    Semua
                                </option>
                            </select>
                        </div>
                    </div>

                    <br>

                    <table id="datatable" class="table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Ketua</th>
                                <th>NIDN Ketua</th>
                                <th>ID Sinta Ketua</th>
                                <th>Anggota</th>
                                <th>Reviewer 1</th>
                                <th>Reviewer 2</th>
                                <th>Semester</th>
                                <th>Judul</th>
                                <th>Akreditasi Sinta</th>
                                <th>Prodi</th>
                                <th>Nominal Pendanaan</th>
                                <th>Luaran</th>
                                <th>No. Kontrak</th>
                                <th>Keilmuan</th>
                                <th>Nilai P 1</th>
                                <th>Nilai P 2</th>
                                <th>Nilai L 1</th>
                                <th>Nilai L 2</th>
                                <th>Proposal</th>
                                <th>Proposal Review 1</th>
                                <th>Proposal Review 2</th>
                                <th>Laporan</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Waktu</th>
                                <th>Status Proposal</th>
                                <th>Status Laporan</th>
                                <th style="min-width: 300px;">Comment</th>
                                <th>Tanggal acc proposal</th>
                                <th>Tanggal acc laporan</th>
                                <th>Mahasiswa 1</th>
                                <th>Mahasiswa 2</th>
                                <th>Jurnal Luaran Wajib</th>
                                <th>Judul Jurnal</th>
                                <th>URL Jurnal</th>
                                <th>Status Jurnal</th>
                                <th>Created_at</th>
                                <th>Updated_at</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container -->
</div>

<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>

<!-- Required datatable js -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/jszip.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/pdfmake.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/vfs_fonts.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/buttons.html5.min.js"></script>
<script src="<?php echo base_url() ?>assets/adminto/assets/plugins/datatables/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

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
            "pageLength": 10,
            "dom": 'Blfrtip',
            "buttons": [
                'copy', 'excel', 'pdf',
                {
                    "extend": 'colvis', // Tombol untuk memilih kolom yang ingin ditampilkan
                    "text": 'Pilih Kolom'
                }
            ],
            "processing": true,
            "serverSide": true,
            "paging": true,
            "ordering": true,
            "searching": true,
            "order": [],

            "ajax": {
                "url": "<?php echo base_url('operator/Hibah/data_hibah') ?>",
                "type": "POST",
                "data": {
                    tahun: "<?php echo $semester; ?>"
                }
            },

            "columnDefs": [{
                "targets": [-1],
                "orderable": false,
            }]
        });

        table.buttons().container().appendTo('#datatable .col-md-6:eq(0)');

    });
</script>