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
if (isset($_POST['transfer'])) {
    $id = intval($_GET['id']);
    $staff_id = $_SESSION['id'];
    $date = date('d-m-Y h:i:s A', time());
    $status =   4;
    $comment = $_POST['remarks'];
    $dept = $_POST['department'];
    $tstaff = $_POST['staff'];
    $trans_stat = 1;

    $query = mysqli_query($link, "insert into irp92_transferredticket (ticket_id, user_id, trans_user, trans_dept,trans_remark, trans_status) values ('$id','$staff_id','$tstaff','$dept','$comment','$status')");



    if ($query) {
        $updt = mysqli_query($link,"update irp92_tickets set lastUpdate ='$date', trans_status ='$trans_stat', trans_user ='$tstaff', dept_id ='$dept'");
        $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Success",
//     text: "Ticket created successfully",
//     icon: "success",
//     showConfirmButton: false
//      
//  })
toastr.success("Ticket transferred successfully")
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
toastr.error("Failure transferring ticket, please try again.")
})
</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $pageTitle ?></title>
    <?php include "../../cel-plugins/library/includes/app/head.php" ?>
</head>

<body class="app">

<?php include "../../cel-plugins/library/includes/app/top-nav.php" ?>
<div class="loading" id="loader">Loading</div>
<div class="app-wrapper">
    <?php
    if (isset($msg)) echo $msg;
    $id = intval($_GET['id']);
    $query = mysqli_query($link, "select irp92_tickets.*, irp92_transferredticket.trans_date as trdate, irp92_priority.pname, irp92_ticketstatus.tstatus_code, irp92_ticketstatus.tstatus_name  as tsname from irp92_tickets left join irp92_transferredticket on irp92_tickets.trans_status=irp92_transferredticket.trans_status left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.id left join irp92_ticketstatus on irp92_tickets.ticket_status=irp92_ticketstatus.id where irp92_tickets.id = '$id'");
    $rows = mysqli_fetch_array($query);
    $status = $rows['tstatus_code'];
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
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="title" class="form-label">Ticket Title</label>
                                    <input type="text" class="form-control text-capitalize" id="title" name="title"
                                           value="<?php echo $rows['tickte_name']; ?>" disabled>
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    <?php
                                    //Include database configuration file

                                    //Get all country data
                                    $query = "SELECT * FROM irp92_department  ORDER BY dept_name ASC";
                                    $run_query = mysqli_query($link, $query);
                                    //Count total number of rows
                                    $count = mysqli_num_rows($run_query);

                                    ?>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="department" class="form-label">Deparments</label>
                                            <select class="form-control form-select" id="department"
                                                    aria-label="Ticket Statis" name="department" class="text-capitalize" required>
                                                <option selected>Select Department</option>
                                                <?php
                                                if ($count > 0) {
                                                    while ($row = mysqli_fetch_array($run_query)) {
                                                        $deparmnet_id = $row['id'];
                                                        $department_name = $row['dept_name'];
                                                        echo "<option value='$deparmnet_id'>$department_name</option>";
                                                    }
                                                } else {
                                                    echo '<option value="">Department not found</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="staff" class="form-label">Staff</label>
                                            <select class="form-select text-capitalize" id="staff"
                                                    aria-label="Staff selection" name="staff" required>
                                                <option selected>Select department first</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea class="form-control" placeholder="Start typing...." required id="remarks"
                                              style="height: 120px" name="remarks"></textarea>
                                    <div id="the-count">
                                        <span id="current">0</span>
                                        <span id="maximum">/ 300</span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end py-3">
                                    <button type="submit"
                                            class="btn app-btn-primary cel-bgprimary btn-md" name="transfer">Continue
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
    <script type="text/javascript">
        $(document).ready(function () {
            $('#department').on('change', function () {
                var deptID = $(this).val();
                if (deptID) {
                    $.ajax({
                        type: 'POST',
                        url: 'fetch-staff.php',
                        data: 'department_id=' + deptID,
                        success: function (html) {
                            $('#staff').html(html);
                        }
                    });
                } else {
                    $('#staff').html('<option value="">Select department</option>');
                }
            });
        });
    </script>

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
