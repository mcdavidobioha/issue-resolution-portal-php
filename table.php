<?php
 $success=  '
       <script type="text/javascript">

$(document).ready(function(){

//    swal.fire("Message Sent!", "We will contact you within 48hrs ", "success");
toastr.info("Are you the 6 fingered man?")
});

</script>';
?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <title>Table test</title>
<!--Datatables-->

    <link rel="stylesheet" href="cel-plugins/dist/bootstrap/css/bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="cel-plugins/dist/vendor/toastr/toastr.min.css">
      <link rel="stylesheet" type="text/css" href="cel-plugins/dist/vendor/muilt-upload/dropzone.min.css">
     <link rel="stylesheet" type="text/css" href="cel-plugins/dist/vendor/muilt-upload/multi-upload.css">
        <link  rel="stylesheet" href="cel-plugins/dist/vendor/sweetalert2/css/sweetalert2.min.css">
     <script type="application/javascript" src="cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>
<!--    <script src="cel-plugins/dist/vendor/sweetalert2/js/sweetalert.min.js"></script>-->
    <script src="cel-plugins/dist/vendor/sweetalert2/js/sweetalert2.all.min.js"></script>
    <script src="cel-plugins/dist/vendor/toastr/toastr.min.js"></script>
    <link href="cel-plugins/dist/vendor/fancybox/jquery.fancybox.css" rel="stylesheet" type="text/css">

<!--             <script src="cel-plugins/dist/vendor/dropzone/dropzone-amd-module.min.js"></script>-->
        <script src="cel-plugins/dist/vendor/muilt-upload/multi-upload.js"></script>
    <style>
        .fancybox-slide--iframe .fancybox-content {
    width  : auto;
    height : auto;
    max-width  : 100%;
    max-height : 100%;
    margin: 0;
            padding: 0;
}
    </style>

</head>
<body>
<?php
echo $success;
?>

<!--<form class="dropzone">-->
<!--  <div class="fallback">-->
<!--    <input name="file" type="file" multiple />-->
<!--  </div>-->
<!--</form>-->
<a href="cel-plugins/dist/cel-app/images/users/avatar.png" data-fancybox data-caption="Caption for single image">
	<img src="cel-plugins/dist/cel-app/images/users/avatar.png" alt="" />
</a>
<a href="cel-plugins/dist/cel-app/images/users/avatar.png"><img src="cel-plugins/dist/cel-app/images/users/avatar.png"></a>
<a data-fancybox data-options='{"caption" : "My caption", "src" : "https://softhood.net", "type" : "iframe"}' href="javascript:;" class="btn btn-primary">Check</a>
        <button type="button" id="toastr">toast</button>
        <button type="button" id="sweet">sweet</button>

<div class='section half-right'>
        <div class='numscroller numscroller-big-bottom' data-slno='1' data-min='0' data-max='5999' data-delay='5' data-increment="13">0</div>
    </div>
 <script type="application/javascript" src="cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>


        <script type="application/javascript" src="cel-plugins/dist/vendor/popper/popper.min.js"></script>
        <script type="application/javascript" src="cel-plugins/dist/bootstrap/js/bootstrap.min.js"></script>
<script src="cel-plugins/dist/vendor/toastr/toastr.min.js"></script>
<script src="cel-plugins/dist/vendor/fancybox/jquery.fancybox.js"></script>
<script src="cel-plugins/dist/vendor/jqueryrollingnumber/numscroller-1.0.js"></script>


<script>
$(document).ready(function (){
    $("#myfile").dropzone({ url: "/file/post" });

    $('#sweet').click(function (){

       Swal.fire(
  'Good job!',
  'You clicked the button!',
  'success'
)
    });

  $('#toastr').click(function () {
      // Display an info toast with no title
toastr.info('Are you the 6 fingered man?')

  })
    }
);
</script>
</body>
</html>
