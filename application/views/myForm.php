<html lang="en">
<head>
  <title>Codeigniter 3 - Crop Image Before Upload Example - ItsolutionStuff.com</title>
  <script src="<?php echo base_url()?>assets/adminto/assets/js/jquery.min.js"></script>
  <script src="<?php echo base_url()?>assets/adminto/assets/js/croppie.js"></script>
  <script src="<?php echo base_url()?>assets/adminto/assets/js/bootstrap.min.js"></script>
  <link href="<?php echo base_url()?>assets/adminto/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="<?php echo base_url()?>assets/adminto/assets/css/croppie.css">
</head>
<body>
    
<div class="container">
	<div class="panel panel-default">
	  <div class="panel-heading">Codeigniter 3 - Crop Image Before Upload Example - ItsolutionStuff.com</div>
	  <div class="panel-body">
     
	  	<!-- <div class="row">
	  		<div class="col-md-4 text-center">
				<div id="upload-demo" style="width:350px"></div>
	  		</div>
	  		<div class="col-md-4" style="padding-top:30px;">
				<strong>Select Image:</strong>
				<br/>
				<input type="file" id="upload">
				<br/>
				<button class="btn btn-success upload-result">Upload Image</button>
	  		</div>
		</div> -->
		  
<div class="row">
	<div class="col-sm-6 offset-sm-3">
		<div class="form-group">
			<label>Pilih Gambar</label><br>
			<input type="file" name="upload_image" id="upload_image" accept="image/*" />
		</div>
			
		<div id="uploaded_image"></div>
 	</div>
</div>

<div id="uploadimageModal" class="modal" role="dialog">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Crop &amp; Upload Gambar</h4>
            <button type="button" class="close" data-dismiss="modal" >
                <span aria-hidden="true">&times;</span>
                <span class="sr-only">Close</span>
            </button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-12 text-center">
                  <div id="image_demo"></div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-success crop_image">Crop &amp; Upload</button>
         </div>
      </div>
   </div>
</div>
      
	  </div>
	</div>
</div>
     
<!-- <script type="text/javascript">
   $uploadCrop = $('#upload-demo').croppie({
    enableExif: true,
    viewport: {
        width: 200,
        height: 200,
        type: 'circle'
    },
    boundary: {
        width: 300,
        height: 300
    }
});

$('#upload').on('change', function () { 
	var reader = new FileReader();
    reader.onload = function (e) {
    	$uploadCrop.croppie('bind', {
    		url: e.target.result
    	}).then(function(){
    		console.log('jQuery bind complete');
    	});
    	    
    }
    reader.readAsDataURL(this.files[0]);
});

$('.upload-result').on('click', function (ev) {
	$uploadCrop.croppie('result', {
		type: 'canvas',
		size: 'viewport'
	}).then(function (resp) {
     
		$.ajax({
			url: "<?php echo base_url()?>MyFormController/post",
			type: "POST",
			data: {"image":resp},
			success: function (data) {
				html = '<img src="' + resp + '" />';
				$("#upload-demo-i").html(html);
			}
		});
	});
});
</script> -->

<script>  
$(document).ready(function(){
  $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:128,
      height:128,
      type:'square'  //circle
    },
    boundary:{
      width:300,
      height:300
    }
  });

  $('#upload_image').on('change', function(){
    var reader = new FileReader();
    reader.onload = function (event) {
      $image_crop.croppie('bind', {
        url: event.target.result
      }).then(function(){
        console.log('jQuery bind complete');
      });
    }
    reader.readAsDataURL(this.files[0]);
    $('#uploadimageModal').modal('show');
  });

  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){
      $.ajax({
        url:"<?php echo base_url()?>MyFormController/post",
        type: "POST",
        data:{"image": response, 
			"<?=$this->security->get_csrf_token_name();?>" : "<?=$this->security->get_csrf_hash();?>" },
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image').html(data);
        }
      });
    })
  });
});  
</script>

</body>
</html>