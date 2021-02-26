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


if (isset($_POST['update'])) {
    $id = intval($_GET['id']);
    $staff_id = $_SESSION['id'];
    $priority = $_POST['tstatus'];
    $date = date('d-m-Y h:i:s A', time());
    $comment = $_POST['remarks'];
     $remarks = 1;

    $query = mysqli_query($link, "update irp92_tickets set user_id = '$staff_id', ticket_status = '$priority', lastUpdate='$date', ticket_remarks='$remarks' where id ='$id'");

    echo var_dump($query);


    $insert = mysqli_query($link,"insert into irp92_ticketremarks (ticket_id,user_id,tremarks) values ('$id','$staff_id','$comment')");
    if ($query) {


        $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Success",
//     text: "Ticket created successfully",
//     icon: "success",
//     showConfirmButton: false
//      
//  })
toastr.success("Ticket updated successfully")
})
</script>';
    } else {
        $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Error",
//     text: "Ticket creation failed! Try again.",
//     icon: "error",
//     showConfirmButton: false
//      
//  })
toastr.error("Failure updating ticket, try again.")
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
                                    <input type="text" class="form-control form-control" name="title" id="title"
                                           placeholder="Ticket Title" value="<?php echo $rows['tickte_name']; ?>"
                                           disabled>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="priority" class="form-label">Status</label>
                                            <select class="form-select" id="tstatus" aria-label="Ticket Statis"
                                                    name="tstatus" class="text-capitalize" required>
                                                <option>Select Status</option>
                                                <option value="2" class="text-capitalize">Processing</option>
                                                <option value="3" class="text-capitalize">Resolved</option>
                                                <option value="5" class="text-capitalize">Rejected</option>
                                            </select>

                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea class="form-control" placeholder="Start typing..."
                                              id="remarks" style="height: 120px" name="remarks" required maxlength="300"></textarea>
                                    <div id="the-count">
                                        <span id="current">0</span>
                                        <span id="maximum">/ 300</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-lg-end py-3">
                                    <button type="submit" class="btn app-btn-primary cel-bgprimary" name="update">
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
    <!--create ticket-->

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
