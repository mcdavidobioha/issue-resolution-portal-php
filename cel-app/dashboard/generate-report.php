<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";
session_start();
if (empty($_SESSION['stlogin'])) {
    header('location:login.php');

}

if (!isset($_SERVER['HTTP_REFERER'])) {

    header('location:../../404.php');
}


if (isset($_POST['generate'])){
     $id= intval($_GET['id']);
    $staff_id= $_SESSION['id'];
    $date = date( 'd-m-Y h:i:s A', time () );;
    $comment = mysqli_real_escape_string($link,strip_tags(trim($_POST['remarks'])));
    $countfiles = count($_FILES['files']['name']);
    $rp_stat = 1;
    for ($i = 0; $i < $countfiles; $i++) {

        $files = $_FILES['files']['name'][$i];
        move_uploaded_file($_FILES["files"]["tmp_name"][$i], "../../cel-plugins/dist/cel-app/images/uploads/forms/".$files);}

          $query = mysqli_query($link, "insert into irp92_ticketreport(ticket_id,user_id,report_remarks,report_file) values('$id','$staff_id','$comment','$files')");


 $update = mysqli_query($link, "update irp92_tickets set report_status ='$rp_stat', lastUpdate='$date' where id='$id'");
          if ($query){

              $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Success",
//     text: "Ticket created successfully",
//     icon: "success",
//     showConfirmButton: false
//      
//  })
toastr.success("Report created successfully")
})
</script>';
          }

else {
     $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Error",
//     text: "Ticket creation failed! Try again.",
//     icon: "error",
//     showConfirmButton: false
//      
//  })
toastr.error("Failure creating report, please try again.")
})
</script>';
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo "$pageTitle" ?></title>
    <?php include "../../cel-plugins/library/includes/app/head.php" ?>
</head>

<body class="app">

<?php include "../../cel-plugins/library/includes/app/top-nav.php" ?>
<div class="loading" id="loader">Loading</div>
<div class="app-wrapper">
    <?php
    if (isset($msg)) echo $msg;
    $id = intval($_GET['id']);
    $query = mysqli_query($link, "select irp92_tickets.*, irp92_transferredticket.trans_date as trdate, irp92_priority.pname, irp92_ticketstatus.tstatus_name as tsname from irp92_tickets left join irp92_transferredticket on irp92_tickets.trans_status=irp92_transferredticket.trans_status left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.id left join irp92_ticketstatus on irp92_tickets.ticket_status=irp92_ticketstatus.id where irp92_tickets.id = '$id'");
    $rows = mysqli_fetch_array($query);
    ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">

            <h1 class="app-page-title"><?php echo $breadcrumb . ' - ' . $rows['tickte_name']; ?></h1>
            <hr class="mb-4">

            <div class="row g-4 mb-4 d-flex justify-content-center">
                <div class="col-6 col-lg-3">

                </div><!--//col-->
            </div><!--//row-->
            <div class="row g-4 settings-section d-flex justify-content-center">
                <div class="col-12 col-md-8">
                    <div class="app-card app-card-settings shadow-sm p-4">

                        <div class="app-card-body">
                            <form class="settings-form" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control form-control-sm" name="title" id="title"
                                           placeholder="Ticket Title" value="<?php echo $rows['tickte_name']; ?>"
                                           disabled>

                                </div>
                                <div class="mb-3">
                                    <label for="report-remarks" class="form-label">Report Remarks</label>
                                    <textarea class="form-control" placeholder="Type report remarks...."
                                              id="report-remarks" style="height: 120px" name="remarks" required
                                              maxlength="1000"></textarea>
                                    <div id="the-count">
                                        <span id="current">0</span>
                                        <span id="maximum">/ 1000</span>
                                    </div>

                                </div>

                                <div class="col-md-12">
                                    <label class="py-2 form-label">Optional report upload</label>
                                    <div class="field" align="left">
                                        <label class="file">
                                            <input type="file" id="files" name="files[]" multiple aria-label="File browser example" class="custom-file-input">
                                            <span class="file-custom"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end py-3">
                                    <button type="submit"
                                            class="btn app-btn-primary cel-bgprimary btn-md" name="generate">Continue
                                    </button>
                                </div>
                            </form>
                        </div><!--//app-card-body-->

                    </div><!--//app-card-->
                </div>

            </div><!--//row-->

        </div><!--//container-fluid-->
    </div><!--//app-content-->
    <!--create ticket-->

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
