<?php
include "cel-plugins/library/config/properties.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $pageTitle; ?></title>
<?php include "cel-plugins/library/includes/header.php"; ?>
</head>
<body>
<section class="cel-wrapper">

    <div class="container cel-area">
        <div class="card cel-card shadow">
            <div class="card-header">
                <div class="card-title">
                    <h2 class="text-center py-2"><?php echo $breadcrumb ?></h2>
                </div>
            </div>
                    <?php if (isset($msg))  { echo $msg; } ?>
 <?php if (isset($successmsg)) {echo  $successmsg; } ?>
            <div class="card-body py-lg-5 px-lg-4 cel-fm-body">
                <form method="post" enctype="multipart/form-data" id="dispenseform">
                    <div class="row">
                        <div class="col-md-12 py-2">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="walletid"
                                       placeholder="Enter Wallet ID" name="walletid" maxlength="10">
                                <label for="walletid">Wallet ID</label>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6 py-2">
                            <div class="input-group">
                                 <span class="input-group-text btn btn-danger cel-bgprimary" id="basic-addon2"><i class="bi-credit-card-2-front"></i></span>
                                <input type="tel" class="form-control" id="card6" placeholder="First 6 Card Digits" name="card-6" maxlength="6">
                            </div>
                        </div>
                        <div class="col-md-6 py-2">
                            <div class="input-group">
                                 <span class="input-group-text btn btn-danger cel-bgprimary" id="basic-addon2"><i class="bi-credit-card-2-front"></i></span>
                                <input type="tel" class="form-control" placeholder="Last 4 Card Digits" id="card4" name="card4" maxlength="4">
                            </div>
                        </div>

                    </div>
                      <div class="col-md-12 py-2">
                          <div class="input-group input-group-lg">
  <span class="btn btn-danger cel-bgprimary input-group-text">&#8358;</span>
  <input type="tel" class="form-control" aria-label="amount" name="amount" placeholder="Amount" id="amt">
</div>
                        </div>
                    <div class="row d-flex justify-content-evenly align-items-baseline">
                        <div class="col-md-4 py-2">
                            <div class="form-floating">
                                <input type="date" class="form-control form-file-input form-file" placeholder="date" id="doc" name="doc" style="50px;">
                                <label for="doc">Date of error</label>
                            </div>
                        </div>
                        <div class="col-md-8 py-2">
<div class="input-group">
  <label class="input-group-text btn btn-danger cel-bgprimary" for="inputGroupFile01"><span class="mr-2 " data-container="body" data-toggle="popover" data-trigger="hover" data-placement="top" data-content="Upload image if available. Max upload size is 2mb."><svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-info-circle" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
  <path d="M8.93 6.588l-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588z"/>
  <circle cx="8" cy="4.5" r="1"/>
</svg></span>Upload Image </label>
  <input type="file" class="form-control" id="inputGroupFile01" name="file" id="file">
</div>
                        </div>
                    </div>
<div class="col-md-12 py-2">
    <div class="form-floating">
  <textarea class="form-control" placeholder="Leave a comment here" id="comment" name="comment" style="height: 150px" maxlength="150"></textarea>
  <label for="comment">Comments (optional)</label>
</div>

</div>
                    <div class="py-3 float-end">
                        <button class="btn cel-btn-primary btn-danger" name="submit">Continue</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
 <script type="text/javascript">
$(document).ready(function(){

 function load_unseen_notification(view = '')
 {
  $.ajax({
   url:"../../cel-plugins/library/ajaxnotifications/fetch.php",
   method:"POST",
   data:{view:view},
   dataType:"json",
   success:function(data)
   {
    $('.dropdown-menu-content').html(data.notification);
    if(data.unseen_notification > 0)
    {
     $('.count').html(data.unseen_notification);
    }
   }
  });
 }

 load_unseen_notification();

 $('#dispenseform').on('submit', function(event){
  event.preventDefault();
  if($('#walletid').val() != '' && $('#card6').val() != '')
  {
   var form_data = $(this).serialize();
   $.ajax({
    url:"../../cel-plugins/library/ajaxnotifications/insert.php",
    method:"POST",
    data:form_data,
    success:function(data)
    {
     $('#dispenseform')[0].reset();
     load_unseen_notification();
    }
   });
  }
  else
  {
   alert("Both Fields are Required");
  }
 });

 $(document).click( '.dropdown-toggle', function(){
  $('.count').html('');
  load_unseen_notification('yes');
 });

 setInterval(function(){
  load_unseen_notification();
 }, 5000);

});



</script>
<?php include "cel-plugins/library/includes/footer.php"?>
