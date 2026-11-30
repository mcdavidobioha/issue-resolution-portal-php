<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
require_once "../../cel-plugins/library/processor/create-ticket.php";
 require_once __DIR__."/../../cel-plugins/library/PHPMailer/mailer.php";
checkstlogin();
maintain($link);
/** @var TYPE_NAME $link */


if (isset($_POST['create'])) {
    $status = 1;
    $user_id = $_SESSION['id'];
    /** @var configuration $general_config */
    $track_code = $general_config->trackCode();
    $file_key = $general_config->fileKey();
    $title = mysqli_real_escape_string($link, $general_config->validate($_POST['title']));
    $doc = mysqli_real_escape_string($link, $general_config->validate($_POST['doc']));
    $priority = mysqli_real_escape_string($link, $general_config->validate($_POST['priority']));
    $form_id = mysqli_real_escape_string($link, $general_config->validate($_POST['errortype']));
    $wallet_id = mysqli_real_escape_string($link, $general_config->validate($_POST['walletid']));
    $card6 = mysqli_real_escape_string($link, $general_config->validate($_POST['card6']));
    $card4 = mysqli_real_escape_string($link, $general_config->validate($_POST['card4']));
    $amt = mysqli_real_escape_string($link, $general_config->validate($_POST['amount']));
    $comment = mysqli_real_escape_string($link, $general_config->validate($_POST['comment']));
    $files = $_FILES['files']['name'];
    $file_size = $_FILES['files']['size'];
    $tmp_name_array = $_FILES['files']['tmp_name'];
    $targetDir = "../../cel-plugins/dist/cel-app/images/uploads/forms/";
    $allowTypes = array('jpg', 'png', 'jpeg', 'pdf', 'doc', 'docx', 'xls');
//    if (!empty($wallet_id ) && $wallet_id < 10) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Wallet ID must be 10 numbers, please correct and try again","error");
//})
//</script>';
//    }
//    if (!empty(!is_numeric($wallet_id))) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Wallet ID must be numbers only, please correct and try again","error");
//})
//</script>';
//    }
    if (empty($title)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide ticket title","error");
})
</script>';
    }
elseif (empty($priority)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please select ticket priority","error");
})
</script>';
    }
elseif (empty($form_id)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please select ticket error type","error");
})
</script>';
    }
//    elseif (!empty($card6 < 6))
//{
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Card first six digits must be 6 numbers, please correct and try again","error");
//})
//</script>';
//    }
//elseif (!empty(!is_numeric($card6))) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Card first six digits must be numbers only, please correct and try again","error");
//})
//</script>';
//    }
//    elseif (!empty(!is_numeric($card4))) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Card last four digits must be numbers only, please correct and try again","error");
//})
//</script>';
//    }
//    elseif (!empty($card4 < 4)) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Card last four digits must be 4 numbers, please correct and try again","error");
//})
//</script>';
//    }
//    elseif (!is_numeric($amt)) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Amount must be number only! please correct and try again","error");
//})
//</script>';
//    } elseif (empty($date)) {
//        $msg = '<script type="text/javascript">
//
//$(document).ready(function() {
//  swal.fire("Error", "Please provide date","error");
//})
//</script>';
//    }
//    elseif ($file_size > 5000000) {
//        $msg = '<script type="text/javascript">
//$(document).ready(function() {
//  swal.fire({
//      title: "Error",
//     text: "' . $files . ' file size is larger than 5mb! Please correct and Try again.",
//     icon: "error"
//
//  })
//
//})
//</script>';
//
//    }
//
else {


        for ($i = 0; $i < count($tmp_name_array); $i++) {
            $ext = pathinfo($files[$i], PATHINFO_EXTENSION);
            if (!empty($files[$i])) {
                $ticketfile = 1;
            } else {
                $ticketfile = 0;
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
            } else {


                move_uploaded_file($tmp_name_array[$i], $targetDir . $files[$i]);
                // Insert image file name into database
                $insert = $link->query("INSERT INTO irp92_ticketfiles (filename, file_key ) VALUES ('$files[$i]','$file_key')");

            }
        }


        $query = mysqli_query($link, "insert into irp92_tickets(user_id,tickte_name,ticket_status,ticket_priority,form_id,wallet_id,card_first,card_last,amount,ticket_date,ticket_file,file_key,ticket_trackcode,ticket_comment) values('$user_id','$title','$status','$priority','$form_id','$wallet_id','$card6','$card4','$amt','$doc','$ticketfile','$file_key','$track_code','$comment')");

        if ($query == 1) {


            $account = $link->prepare('SELECT email FROM irp92_users WHERE id = ?');
            $account->bind_param('s', $user_id);
            $account->execute();
            $account->bind_result($requesterEmail);
            $api_email = $account->fetch() ? $requesterEmail : $sitemail;
            $account->close();

            /** @var TYPE_NAME $create_ticket */
            /** @var TYPE_NAME $mail */
            /** @var TYPE_NAME $site */
            /** @var TYPE_NAME $sitemail */
            /** @var TYPE_NAME $siteurl */
            $create_ticket->ticketEmail($link, $mail , $site, $sitemail, $track_code, $siteurl, $api_email);

            $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Success",
     text: "Ticket created successfully, your tracking code is ' . $track_code . ' ",
     icon: "success"
      
  })
})
</script>';
        } else {
            $msg = '<script type="text/javascript">
$(document).ready(function() {
toastr.error("Failure creating ticket, try again.")
})
</script>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php /** @var TYPE_NAME $pageTitle */
        echo $pageTitle ?></title>
    <?php include "../../cel-plugins/library/includes/app/head.php" ?>
      <style>

    .Filelist img {
      padding: 8px;
      max-width: 100px;
    }
  </style>
</head>

<body class="app">

<?php include "../../cel-plugins/library/includes/app/top-nav.php" ?>
 <div class="loading" id="loader">Loading</div>
<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">

            <h1 class="app-page-title"><?php /** @var TYPE_NAME $breadcrumb */
                echo $breadcrumb; ?></h1>
            <hr class="mb-4">

            <div class="row g-4 mb-4 d-flex justify-content-center">
                <div class="col-6 col-lg-3">

                </div><!--//col-->
            </div><!--//row-->
 <?php
                                    if (isset($msg)) echo $msg;
                                    ?>
            <div class="row g-4 settings-section d-flex justify-content-center">
                <div class="col-12 col-md-10">
                    <div class="app-card app-card-settings shadow-sm p-4">

                        <div class="app-card-body">
                            <form class="settings-form" method="post" enctype="multipart/form-data">
                                <div class=" mb-3">
                                     <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control form-control-sm" name="title" id="title"
                                           placeholder="Ticket Title" required>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                             <label for="doc" class="form-label">Date of transaction</label>
                                            <input class="form-control" type="date" id="doc" name="doc" required>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="">
 <label for="priority" class="form-label">Priority</label>
                                            <select class="form-select" id="priority"
                                                    aria-label="Priority" name="priority" required>
                                                <option selected class="border-bottom" >Select priority</option>
                                                <hr class="mb-3">
                                                 <?php $cel_priority = mysqli_query($link, "select * from irp92_priority");
                                                while ($prt = mysqli_fetch_array($cel_priority)) {
                                                    ?>
                                                    <option class="text-capitalize" value="<?php echo $prt['pcode']; ?>"><?php echo ucwords($prt['pname']); ?></option>
                                                <?php } ?>
                                            </select>


                                        </div>
                                    </div>
                                    <div class="col-md-4">
 <label for="priority" class="form-label">Error Type</label>
                                            <select class="form-select" id="errortype"
                                                    aria-label="Priority" name="errortype" required>
                                                <option selected>Select Error Type</option>
                                                <hr class="mb-3">
<?php $cel_error = mysqli_query($link, "select * from irp92_forms where status = 1");
                                             foreach ($cel_error as $errortype) :
                                                    ?>
                                                <option value="<?php echo $errortype['id'] ?>"><?php echo ucwords($errortype['form_name']) ?></option>
                                                 <?php endforeach; ?>
                                            </select>

                                    </div>
                                </div>
                                <div class="row mb-3 errorforms d-none py-2" id="1">
                                    <h4>Dispense Error Requirement</h4>
<hr class="mb-3">
                                   <div class="col-md-12 mb-3">
                                        <label for="walletid" class="form-label">Wallet ID</label>
                                        <input type="text" class="form-control" id="walletid" name="walletid"
                                               maxlength="10">
                                    </div>
                                     <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="card6" class="form-label">Card First Six Digits</label>
                                            <input type="tel" class="form-control" id="card6" placeholder=""
                                                   name="card6" maxlength="6" >
                                        </div>
                                        <div class="col-md-6">
                                            <label for="card4" class="form-label">Card Last Four Digits</label>
                                            <input type="tel" class="form-control" id="card4" name="card4"
                                                   maxlength="4">
                                        </div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="card4" class="form-label">Amount (&#8358;)</label>
                                        <input type="tel" class="form-control naira" aria-label="amount" name="amount"
                                               id="amt" >
                                    </div>
                                </div>
                                 <div class="row mb-3 errorforms d-none py-2" id="4">
                                    <h4>Transfer Failure Requirement</h4>
<hr class="mb-3">
                                     <div class="row mb-3">
                                        <div class="col-md-6">
                                        <label for="walletid" class="form-label">Wallet ID</label>
                                        <input type="text" class="form-control" id="walletid" name="walletid"
                                               maxlength="10" >
                                        </div>
                                        <div class="col-md-6">
                                              <label for="card4" class="form-label">End of Day Balance (&#8358;)</label>
  <input type="tel" class="form-control naira" aria-label="amount" name="amount" placeholder="Amount" id="amt">
                                        </div>
                                    </div>
                                </div>
                                 <div class="row mb-3 errorforms d-none py-2" id="2">
                                    <h4>Incomplete Settlement Requirement</h4>
<hr class="mb-3">
                                     <div class="row mb-3">
                                        <div class="col-md-6">
                                        <label for="walletid" class="form-label">Wallet ID</label>
                                        <input type="text" class="form-control" id="walletid" name="walletid"
                                               maxlength="10">
                                        </div>
                                        <div class="col-md-6">
                                              <label for="card4" class="form-label">End of Day Balance (&#8358;)</label>
  <input type="tel" class="form-control naira" aria-label="amount" name="amount" placeholder="Amount" id="amt">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3 errorforms d-none py-2" id="3">
                                    <h4>Increase transfer limit Requirement</h4>
<hr class="mb-3">
                                   <div class="col-md-12 mb-3">
                                        <label for="walletid" class="form-label">Wallet ID</label>
                                        <input type="text" class="form-control" id="walletid" name="walletid"
                                               maxlength="10">
                                    </div>
                                </div>
                                <div class="mb-3">
                                     <label for="comment" class="form-label">Comment (optional)</label>
                                    <textarea class="form-control" placeholder="Type case comment..."
                                              id="comment" style="height: 100px" name="comment" maxlength="300"></textarea>
                                     <div id="the-count">
                                        <span id="current">0</span>
                                         <span id="maximum">/ 300</span>
                                     </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="py-2 form-label">Optional upload</label>
                                    <div class="field" align="left">
                                        <label class="file">
                                            <input type="file" id="files" name="files[]" multiple
                                                   aria-label="File browser example" class="custom-file-input">
                                            <span class="file-custom"></span>
                                        </label>
                                    </div>
                                </div>


                                <div class="d-flex justify-content-end my-3">
                                <input type="submit" class="btn app-btn-primary cel-bgprimary" name="create" value="Continue">

                                </div>
                            </form>
                        </div><!--//app-card-body-->

                    </div><!--//app-card-->
                </div>
                <div class="col-12 col-md-4 d-none">
                    <div class="app-card app-card-stat shadow-sm">
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1">Total Tickets</h4>
                            <?php
                            if (isset($_SESSION['stlogin'])){
                            $ot = mysqli_query($link, "select * from irp92_tickets where dept_id = '".$_SESSION['stlogin']."'");
                             $count = mysqli_num_rows($ot);
                            ?>
                            <div class="stats-figure"><?php echo $count ?></div>
                            <?php } ?>
                                  <?php
                            if (isset($_SESSION['adlogin'])){
                            $ot = mysqli_query($link, "select * from irp92_tickets");
                             $count = mysqli_num_rows($ot);
                            ?>
                            <div class="stats-figure"><?php echo $count ?></div>
                            <?php } ?>
                                  <?php
                            if (isset($_SESSION['wlogin'])){
                            $ot = mysqli_query($link, "select * from irp92_tickets where user_id = '".$_SESSION['id']."'");
                             $count = mysqli_num_rows($ot);
                            ?>
                            <div class="stats-figure"><?php echo $count ?></div>
                            <?php } ?>
                        </div><!--//app-card-body-->

                    </div><!--//app-card-->
                </div>
            </div><!--//row-->

        </div><!--//container-fluid-->
    </div><!--//app-content-->
    <!--create ticket-->
    <script>
        $(document).ready( function () {

                   $('#errortype').change(function(){
            $('.errorforms').addClass('d-none')
            $('#' + $(this).val()).removeClass('d-none');
    });

        })

    </script>
    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
