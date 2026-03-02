                                                    <form action="<?php echo base_url('operator/Frontend/update_tentang');?>" data-parsley-validate novalidate method="post">
                                                        <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" 
                                                        value="<?=$this->security->get_csrf_hash();?>" style="display: none">
                                                        <input type="hidden" name="id" value="<?php echo $tentang->id; ?>">

                                                            <div class="form-group text-left">
                                                                <label for="nama">Judul</label>
                                                                <input type="text" name="judul" parsley-trigger="change" required
                                                                    placeholder="Juudl" class="form-control" value="<?=$tentang->judul;?>">
                                                            </div>
                                                            <div class="form-group text-left">
                                                                <label for="nama">Sub Judul</label>
                                                                <input type="text" name="sub_judul" parsley-trigger="change" required
                                                                    placeholder="Sub Judul" class="form-control" value="<?=$tentang->sub_judul;?>">
                                                            </div>
                                                            <div class="form-group text-left">
                                                                <label for="nama">Deskripsi</label>
                                                                <textarea id="tentang" name="deskripsi"><?=$tentang->deskripsi;?></textarea>
                                                            </div>

                                                            <div class="form-group text-right m-b-0">
                                                                <button class="btn btn-primary btn-rounded waves-effect waves-light" type="submit">
                                                                    Submit
                                                                </button>
                                                                <button type="reset" class="btn btn-secondary btn-rounded waves-effect waves-light m-l-5">
                                                                    Cancel
                                                                </button>
                                                            </div>

                                                        </form>
        <!--form wysiwig js-->
        <script src="<?php echo base_url() ?>assets/adminto/assets/plugins/tinymce/tinymce.min.js"></script>

       <script type="text/javascript">
            $(document).ready(function () {
                if($("#tentang").length > 0){
                    tinymce.init({
                        selector: "textarea#tentang",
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