<div class="content">
    <div class="container-fluid">
    <div class="row">
                            <div class="col-12">
                                <div class="card-box table-responsive">
                                    <h4 class="m-t-0 header-title">Data Rekap</h4>
                                    <div class="row">
                                        <?php $tahuns = $this->M_tahun->all(); ?>
                                        <div class="col-md-3" style="margin-bottom: 10px;">
                                        <select class="form-control" id="" name="semester" onchange="location = 'Rekap?tahun='+this.value;">
                                            <option selected value=""> <?= ($filter != '')? $filter:'Semua' ?> </option>
                                            <option value="">Semua</option>
                                            <?php foreach ($tahuns as $tahun) { ?>
                                            <option value="<?=$tahun->tahun; ?>"><?=$tahun->tahun; ?></option>
                                            <?php } ?>
                                        </select>
                                            
                                        </div>
                                    </div>
                                    <table id="datatable-buttons" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th class="text-center">Nama</th>
                                            <th class="text-center">Kategori</th>
                                            <th class="text-center">Jumlah Sebagai Ketua</th>
                                            <th class="text-center">Jumlah Sebagai Anggota</th>
                                        </tr>
                                        </thead>


                                        <tbody>
                                        <?php foreach ($datas as $data) { 
                                        $total_ketua_penelitian = $this->M_hibah->total($data->id, 'penelitian', $filter);
                                        $total_ketua_pengabdian = $this->M_hibah->total($data->id, 'pengabdian', $filter);
                                        $total_anggota_penelitian = $this->M_anggota->total($data->id, 'penelitian', $filter);
                                        $total_anggota_pengabdian = $this->M_anggota->total($data->id, 'pengabdian', $filter);
                                        ?>
                                        <tr>
                                            <td><?php echo $data->name; ?></td>
                                            <td>Penelitian</td>
                                            <td class="text-center"><?=$total_ketua_penelitian?></td>
                                            <td class="text-center"><?=$total_anggota_penelitian?></td>
                                        </tr>
                                        <tr>
                                            <td><?php echo $data->name; ?></td>
                                            <td>Pengabdian</td>
                                            <td class="text-center"><?=$total_ketua_pengabdian?></td>
                                            <td class="text-center"><?=$total_anggota_pengabdian?></td>
                                        </tr>
                                        <?php } ?>
                                        </tbody>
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
<script type="text/javascript">
            $(document).ready(function () {

                // Default Datatable
                $('#datatable').DataTable();

                //Buttons examples
                var table = $('#datatable-buttons').DataTable({
                    lengthChange: false,
                    buttons: ['copy', 'excel', 'pdf']
                });

                // Key Tables

                $('#key-table').DataTable({
                    keys: true
                });

                // Responsive Datatable
                $('#responsive-datatable').DataTable();

                // Multi Selection Datatable
                $('#selection-datatable').DataTable({
                    select: {
                        style: 'multi'
                    }
                });

                table.buttons().container()
                    .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
            });

        </script>
