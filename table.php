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
    <link rel="stylesheet" href="cel-plugins/dist/style.css" type="text/css">
    <link href="cel-plugins/dist/vendor/datatables/media/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" href="cel-plugins/dist/vendor/toastr/toastr.min.css">
      <link rel="stylesheet" type="text/css" href="cel-plugins/dist/vendor/muilt-upload/dropzone.min.css">
     <link rel="stylesheet" type="text/css" href="cel-plugins/dist/vendor/muilt-upload/multi-upload.css">
        <link  rel="stylesheet" href="cel-plugins/dist/vendor/sweetalert2/css/sweetalert2.min.css">
     <script type="application/javascript" src="cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>
<!--    <script src="cel-plugins/dist/vendor/sweetalert2/js/sweetalert.min.js"></script>-->
    <script src="cel-plugins/dist/vendor/sweetalert2/js/sweetalert2.all.min.js"></script>
    <script src="cel-plugins/dist/vendor/toastr/toastr.min.js"></script>
    <link href="cel-plugins/dist/vendor/fancybox/jquery.fancybox.css" rel="stylesheet" type="text/css">
    <link href="dist/style.css" rel="stylesheet" type="text/css">

<!--             <script src="cel-plugins/dist/vendor/dropzone/dropzone-amd-module.min.js"></script>-->
        <script src="cel-plugins/dist/vendor/muilt-upload/multi-upload.js"></script>
<style>
    input[type="file"] {
  display: block;
}
.imageThumb {
  max-height: 75px;
  border: 2px solid;
  padding: 1px;
  cursor: pointer;
}
.pip {
  display: inline-block;
  margin: 10px 10px 0 0;
}
.remove {
  display: block;
  background: #444;
  border: 1px solid black;
  color: white;
  text-align: center;
  cursor: pointer;
}
.remove:hover {
  background: white;
  color: black;
}
</style>
</head>


<body>
   <nav class="navbar navbar-inverse">
    <div class="container-fluid">
     <div class="navbar-header">
      <a class="navbar-brand" href="#">PHP Notification Tutorial</a>
     </div>
     <ul class="nav navbar-nav navbar-right">
      <li class="dropdown">
       <a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="label label-pill label-danger count" style="border-radius:10px;"></span> <span class="glyphicon glyphicon-bell" style="font-size:18px;"></span></a>
       <ul class="dropdown-menu"></ul>
      </li>
     </ul>
    </div>
   </nav>

<button type="submit" class="btn btn-primary" id="show">Show</button>


<p id="myname" class="text-info d-none">My Name is davd</p>
<?php
echo $success;
?>


 <script type="application/javascript" src="cel-plugins/dist/vendor/jquery/jquery-3.5.1.min.js"></script>

<script  src="dist/script.js"></script>
        <script type="application/javascript" src="cel-plugins/dist/vendor/popper/popper.min.js"></script>
        <script type="application/javascript" src="cel-plugins/dist/bootstrap/js/bootstrap.min.js"></script>
<script src="cel-plugins/dist/vendor/toastr/toastr.min.js"></script>
<script src="cel-plugins/dist/vendor/fancybox/jquery.fancybox.js"></script>
<script src="cel-plugins/dist/vendor/jqueryrollingnumber/numscroller-1.0.js"></script>

<script>

$(document).ready(function(){

 function load_unseen_notification(view = '')
 {
  $.ajax({
   url:"cel-plugins/library/php-notifications-master/fetch.php",
   method:"POST",
   data:{view:view},
   dataType:"json",
   success:function(data)
   {
    $('.dropdown-menu').html(data.notification);
    if(data.unseen_notification > 0)
    {
     $('.count').html(data.unseen_notification);
    }
   }
  });
 }

 load_unseen_notification();

 $('#comment_form').on('submit', function(event){
  event.preventDefault();
  if($('#subject').val() != '' && $('#comment').val() != '')
  {
   var form_data = $(this).serialize();
   $.ajax({
    url:"cel-plugins/library/php-notifications-master/insert.php",
    method:"POST",
    data:form_data,
    success:function(data)
    {
     $('#comment_form')[0].reset();
     load_unseen_notification();
    }
   });
  }
  else
  {
   alert("Both Fields are Required");
  }
 });

 $(document).on('click', '.dropdown-toggle', function(){
  $('.count').html('');
  load_unseen_notification('yes');
 });

 setInterval(function(){
  load_unseen_notification();;
 }, 5000);

});
$(document).ready(function (){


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

    $('#show').on('click', function () {
        $('#myname').removeClass('d-none')
    })

$(document).ready(function() {
  if (window.File && window.FileList && window.FileReader) {
    $("#files").on("change", function(e) {
      var files = e.target.files,
        filesLength = files.length;
      for (var i = 0; i < filesLength; i++) {
        var f = files[i]
        var fileReader = new FileReader();
        fileReader.onload = (function(e) {
          var file = e.target;
          $("<span class=\"pip\">" +
            "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
            "<br/><span class=\"remove\">Remove image</span>" +
            "</span>").insertAfter("#files");
          $(".remove").click(function(){
            $(this).parent(".pip").remove();
          });

          // Old code here
          /*$("<img></img>", {
            class: "imageThumb",
            src: e.target.result,
            title: file.name + " | Click to remove"
          }).insertAfter("#files").click(function(){$(this).remove();});*/

        });
        fileReader.readAsDataURL(f);
      }
    });
  } else {
    alert("Your browser doesn't support to File API")
  }
});

</script>
</body>
</html>
