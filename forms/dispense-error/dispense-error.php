<?php
include "../../cel-plugins/library/config/properties.php";
include PATH_DEFAULT . "library/config/functions.php";
require_once PATH_DEFAULT."library/processor/create-ticket.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";

maintain($link);

$checkform = mysqli_query($link, "select * from irp92_forms where form_name='$breadcrumb'");

$rows = mysqli_fetch_array($checkform);
$formTitle = $rows['form_name'];
$formDesc = $rows['form_desc'];
$formId = $rows['id'];

if (isset($_POST['submit'])) {

    $track_code = $general_config->trackCode();
     $file_key = $general_config->fileKey();
      $targetDir = "../../cel-plugins/dist/cel-app/images/uploads/forms/";
    $allowTypes = array('jpg', 'png', 'jpeg');
    $priority = 3;
    $status = 1;
    $wallet = mysqli_real_escape_string($link, $general_config->validate($_POST['walletid']));
    $card6 =  mysqli_real_escape_string($link, $general_config->validate($_POST['card6']));
    $card4 =  mysqli_real_escape_string($link, $general_config->validate($_POST['card4']));
    $amt = mysqli_real_escape_string($link, $general_config->validate($_POST['amount']));
    $date =  mysqli_real_escape_string($link, $general_config->validate($_POST['doc']));
    $email =  mysqli_real_escape_string($link, $general_config->validate($_POST['emailo']));
    $phone =  mysqli_real_escape_string($link, $general_config->validate($_POST['phoneo']));
    $comm =  mysqli_real_escape_string($link, $general_config->validate($_POST['comment']));
    $files = $_FILES['file']['name'];
    $tmp_name_array = $_FILES['file']['tmp_name'];
    $file_size = $_FILES['file']['size'];
    $file_type = $_FILES['file']['type'];
        $filtered_phone_number = filter_var($phone, FILTER_SANITIZE_NUMBER_INT);
    // Remove "-" from number
    $phone_to_check = str_replace("-", "", $filtered_phone_number);
// Remove all illegal characters from email
    $email_check = filter_var($email, FILTER_SANITIZE_EMAIL);


if ($wallet < 10){
     $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Wallet ID must be 10 numbers, please correct and try again","error");
})
</script>';
}
elseif (empty($wallet) ){
         $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide Wallet ID.");
})
</script>';
}
elseif (!is_numeric($wallet)){
     $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Wallet ID must be numbers only, please correct and try again","error");
})
</script>';
}
elseif ($card6 < 6){
         $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Card first six digits must be 6 numbers, please correct and try again","error");
})
</script>';
}
elseif (empty($card6) ){
         $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide Card first six digits.","error");
})
</script>';
}
elseif (!is_numeric($card6)){
       $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Card first six digits must be numbers only, please correct and try again","error");
})
</script>';
}
elseif (!is_numeric($card4)){
       $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Card last four digits must be numbers only, please correct and try again","error");
})
</script>';
}
elseif ($card4 < 4){
         $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Card last four digits must be 4 numbers, please correct and try again","error");
})
</script>';
}
elseif (empty($card4) ){
         $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide Card last four digits.","error");
})
</script>';
}
elseif (!is_numeric($amt)){
 $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Amount must be number only! please correct and try again","error");
})
</script>';
}
elseif (empty($amt)){
     $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide amount.","error");
})
</script>';
}
elseif (empty($date)){
     $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide date","error");
})
</script>';
}
elseif (!empty($email_check) && $email_check == false){
    $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Invalid email, please correct and try again","error");
})
</script>';
}



else {


for ($i = 0; $i < count($tmp_name_array); $i++) {
            $ext = pathinfo($files[$i], PATHINFO_EXTENSION);
            if (!empty($files[$i]))
            {
                $ticketfile =1;
            }
            else {
                $ticketfile =0;
     $file_key = 0;
            }

            if (!in_array($ext, $allowTypes)) {

                $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Error",
     text: "file type not allowed! Please correct and Try again.",
     icon: "error"
      
  })

})
</script>';
            }else{


                move_uploaded_file($tmp_name_array[$i], $targetDir . $files[$i]);
                    // Insert image file name into database
                    $insert = $link->query("INSERT INTO irp92_ticketfiles (filename, file_key ) VALUES ('$files[$i]','$file_key')");

                }
        }

        $query = $link->query( "insert into irp92_tickets(tickte_name,form_desc,form_id,ticket_priority,ticket_status,wallet_id,card_first,card_last,amount,ticket_date,ticket_file,file_key,ticket_trackcode,form_email,form_phone,ticket_comment) values('$formTitle','$formDesc','$formId','$priority','$status','$wallet','$card6','$card4','$amt','$date','$ticketfile','$file_key','$track_code','$email','$phone','$comm')");


        if ($query) {

            if (!empty($email)) {
                $general_config->formTicketEmail($site, $sitemail, $mail, $email, $track_code, $siteurl);
            }

         $general_config->ticketEmail($link, $mail, $site, $sitemail, $track_code, $siteurl, $email);

            $msg = '<script type="text/javascript">
$(document).ready(function() {
  
    swal.fire({
    title: "Success",
    html: "Your ticket has been submitted, you will get a feedback from us within 24 hrs" + 
            "<br> " +
            "<br> " +
             "Your tracking number is "+
             "<br>" +
              "<br>"+
             "<span class=\'badge cel-bgprimary\'>' . $track_code . '</span>",
     icon: "success"
})
});

</script>';
        } else {
            $msg = '<script type="text/javascript">
$(document).ready(function() {
  
    swal.fire("Errror", "Ticket submission failed", "error")
})

</script>';
        }


    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $pageTitle ?></title>
    <?php include PATH_DEFAULT . "library/includes/app/head.php" ?>
</head>
<body class="app">
<?php include PATH_DEFAULT . "library/includes/app/htop-nav.php" ?>
<div class="container mb-5">
    <div class="row">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">
                <h1 class="app-page-title d-flex align-items-center"><?php /** @var Homepage $home */
                    echo '<a href="../../'.$home.'" title="home" class="cel-primary small mr-1"><i class="bi bi-arrow-left"></i></a>'.$breadcrumb.'Form';
                    ?></h1>
                <?php
                if (isset($msg)) echo $msg;

                ?>
                <div class="row g-4 settings-section d-flex justify-content-center mt-3">
                    <div class="col-12 col-md-8 ">
                        <div class="app-card app-card-settings shadow-sm p-4">
                            <div class="app-card-body py-4">

                                <form method="post" enctype="multipart/form-data">
                                    <div class="col-md-12 mb-3">
                                        <label for="walletid" class="form-label">Wallet ID</label>
                                        <input type="text" class="form-control" id="walletid" name="walletid"
                                               maxlength="10" required>
                                    </div>


                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="card6" class="form-label">Card First Six Digits</label>
                                            <input type="tel" class="form-control" id="card6" placeholder=""
                                                   name="card6" maxlength="6" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="card4" class="form-label">Card Last Four Digits</label>
                                            <input type="tel" class="form-control" id="card4" name="card4"
                                                   maxlength="4" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="card4" class="form-label">Amount (&#8358;)</label>
                                        <input type="tel" class="form-control naira" aria-label="amount" name="amount"
                                               id="amt" required>
                                    </div>
                                    <div class="row mb-3 d-flex align-items-center justify-content-between">
                                        <div class="col-md-6 ">
                                            <label for="doc" class="form-label">Date of Transaction</label>
                                            <input type="date" class="form-control" id="doc" name="doc" required>
                                        </div>
                                  <div class="col-md-6 ">
                                      <label class="form-label">Optional uploads</label>
                                      <input type="file" id="file" name="file[]" multiple
                                                   aria-label="File browser example" class="custom-file" style="text-align: right !important;">
                                  </div>
                                    </div>
                                      <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="emailo" class="form-label">Email (Optional)</label>
                                            <input type="email" class="form-control" id="emailo" placeholder=""
                                                   name="emailo">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="phoneo" class="form-label">Phone (Optional)</label>
                                            <input type="tel" class="form-control" id="phoneo" name="phoneo"
                                            >
                                        </div>
                                    </div>
                                    <div class="col-md-12 py-3">
                                        <label for="comment" class="form-label">Comments (optional)</label>
                                        <textarea class="form-control" placeholder="Leave a comment here" id="comment"
                                                  name="comment" style="height: 150px" maxlength="150"></textarea>
                                            <div id="the-count">
                                        <span id="current">0</span>
                                         <span id="maximum">/ 150</span>
                                     </div>
                                    </div>
                                    <div class="py-3 d-flex justify-content-end">
                                        <button type="submit" class="btn cel-btn-primary btn-danger" name="submit">
                                            Continue
                                        </button>
                                    </div>
                                </form>
                            </div><!--//app-card-body-->

                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->

            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//row-->
</div><!--//container-->

<?php include PATH_DEFAULT . "library/includes/app/hbottom-nav.php" ?>

<footer class="app-footer">
    <div class="container text-center py-3">

        <small class="copyright"> <?php include "../../cel-plugins/library/includes/app/footer.php"; ?></small>

    </div>
</footer><!--//app-footer-->

<!-- Javascript -->
<script type="text/javascript" src=<?php echo PATH_ONE ?>"vendor/jquery/jquery-3.5.1.min.js"></script>
<script src="<?php echo PATH_ONE ?>vendor/popper/popper.min.js"></script>
<script src="<?php echo PATH_ONE ?>bootstrap/js/bootstrap.min.js"></script>
<!-- Page Specific JS -->
<script src="<?php echo PATH_ONE ?>cel-app/js/app.js"></script>
<script type="text/javascript">
    $(document).ready(function () {

        function load_unseen_notification(view = '') {
            $.ajax({
                url: "../../cel-plugins/library/ajaxnotifications/fetch.php",
                method: "POST",
                data: {view: view},
                dataType: "json",
                success: function (data) {
                    $('.dropdown-menu-content').html(data.notification);
                    if (data.unseen_notification > 0) {
                        $('.count').html(data.unseen_notification);
                    }
                }
            });
        }

        load_unseen_notification();

        $('#dispenseform').on('submit', function (event) {
            event.preventDefault();
            if ($('#walletid').val() != '' && $('#card6').val() != '') {
                var form_data = $(this).serialize();
                $.ajax({
                    url: "../../cel-plugins/library/ajaxnotifications/insert.php",
                    method: "POST",
                    data: form_data,
                    success: function (data) {
                        $('#dispenseform')[0].reset();
                        load_unseen_notification();
                    }
                });
            } else {
                alert("Both Fields are Required");
            }
        });

        $(document).click('.dropdown-toggle', function () {
            $('.count').html('');
            load_unseen_notification('yes');
        });

        setInterval(function () {
            load_unseen_notification();
        }, 5000);

    });


</script>
</body>
</html>

