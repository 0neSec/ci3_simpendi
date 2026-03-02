                                                        <form action="<?php echo base_url('operator/Frontend/update_kontak');?>" data-parsley-validate novalidate method="post">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $kontak->id; ?>">

                                                            <div class="form-group text-left">
                                                                <label for="nama">Hari Kerja</label>
                                                                <input type="text" name="hari" parsley-trigger="change" required
                                                                    placeholder="Hari Kerja" class="form-control" value="<?=$kontak->hari;?>">
                                                            </div>
                                                            <div class="form-group text-left">
                                                                <label for="nama">Jam Kerja</label>
                                                                <input type="text" name="waktu" parsley-trigger="change" required
                                                                    placeholder="Jam Kerja" class="form-control" value="<?=$kontak->waktu;?>">
                                                            </div>
                                                            <div class="form-group text-left">
                                                                <label for="lokasi">Lokasi</label>
                                                                <textarea name="lokasi" id="lokasi" class="form-control"><?=$kontak->lokasi;?></textarea>
                                                            </div>
                                                            <div class="form-group text-left">
                                                                <label for="email">E - Mail</label>
                                                                <input type="text" name="email" parsley-trigger="change" required
                                                                    placeholder="E - Mail P3M" class="form-control" value="<?=$kontak->email;?>">
                                                            </div>
                                                            <div class="form-group text-left">
                                                                <label for="telp">Telp</label>
                                                                <input type="text" name="telp" parsley-trigger="change" required
                                                                    placeholder="Telp P3M / PHB" class="form-control" value="<?=$kontak->telp;?>">
                                                            </div>

                                                            <div class="form-group text-right m-b-0">
                                                                <button class="btn btn-primary btn-rounded waves-effect waves-light" type="submit">
                                                                    Submit
                                                                </button>
                                                                <button type="reset" class="btn btn-secondary  btn-rounded waves-effect waves-light m-l-5">
                                                                    Cancel
                                                                </button>
                                                            </div>

                                                        </form>

                                                                <!--form wysiwig js-->
        <script src="<?php echo base_url() ?>assets/adminto/assets/plugins/tinymce/tinymce.min.js"></script>

<script type="text/javascript">
     $(document).ready(function () {
         if($("#lokasi").length > 0){
             tinymce.init({
                 selector: "textarea#lokasi",
                 theme: "modern",
                 height:300,
                 plugins: [
                     "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                     "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                     "save table contextmenu directionality emoticons template paste textcolor"
                 ],
                 toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",
                 style_formats: [
                     {title: 'Bold text', inline: 'b'},
                     {title: 'Red text', inline: 'span', styles: {color: '#ff0000'}},
                     {title: 'Red header', block: 'h1', styles: {color: '#ff0000'}},
                     {title: 'Example 1', inline: 'span', classes: 'example1'},
                     {title: 'Example 2', inline: 'span', classes: 'example2'},
                     {title: 'Table styles'},
                     {title: 'Table row 1', selector: 'tr', classes: 'tablerow1'}
                 ]
             });
         }
     });
 </script>