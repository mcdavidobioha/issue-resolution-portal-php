<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
checkstlogin();
/** @var mydatabase $link */
maintain($link);
//Reply ticket
if (isset($_POST['reply'])) {

    /** @var generalConfig $general_config */
    $id = intval($_GET['id']);

    $comment = mysqli_real_escape_string($link, $general_config->validate($_POST['comment']));

    $insert = $link->query("insert into irp92_ticketreplies(ticket_id, reply_text) values ('$id','$comment')");

    if ($insert) {
        $msg = '
        <script>
        $(document).ready( function() {
          
         toastr.success("Success replying ticket")
        })
</script>
        ';
    } else {
        $msg = '
        <script>
        $(document).ready( function() {
          
         toastr.error("Error replying ticket")
        })
</script>
        ';
    }
}
//Update Ticket
if (isset($_POST['update'])) {
    $id = intval($_GET['id']);
    $user_id = $_SESSION['id'];
    $priority = $_POST['tstatus'];
    $date = date('d-m-Y h:i:s A', time());
    $comment = $_POST['remarks'];

    $query = $link->query("update irp92_tickets set updateuser_id = '$user_id', ticket_status = '$priority', lastUpdate='$date', ticket_remarks='$comment', ticket_remarkdate ='$date' where id ='$id' ");

    if ($query) {


        $msg = '<script type="text/javascript">
$(document).ready(function() {

toastr.success("Ticket updated successfully")
})
</script>';
    } else {
        $msg = '<script type="text/javascript">
$(document).ready(function() {
toastr.error("Failure updating ticket, try again.")
})
</script>';
    }
}
//Transfer ticket

if (isset($_POST['transfer'])) {
    $id = intval($_GET['id']);
    $staff_id = $_SESSION['id'];
    $date = date('d-m-Y h:i:s A', time());
    $status =   4;
    $comment = $_POST['remarks'];
    $dept = $_POST['department'];
    $tstaff = $_POST['staff'];
    $trans_stat = 1;
    $selectdept = $link->query("select * from irp92_users where id = '$staff_id'");
    $record = $selectdept->fetch_assoc();
    $transdept = $record['department_id'];
    $query = mysqli_query($link, "insert into irp92_transferredticket (ticket_id, user_id, trans_user, trans_dept,trans_remark, trans_status) values ('$id','$staff_id','$tstaff','$dept','$comment','$status')");

    if ($query) {
        $updt = mysqli_query($link,"update irp92_tickets set lastUpdate ='$date', trans_status ='$trans_stat', trans_user ='$tstaff', trans_dept ='$dept',ticket_status='$status' where id ='$id'");
        $msg = '<script type="text/javascript">
$(document).ready(function() {

toastr.success("Ticket transferred successfully")
})
</script>';
    } else {
        $msg = '<script type="text/javascript">
$(document).ready(function() {

toastr.error("Failure transferring ticket, please try again.")
})
</script>';
    }
}

//Generate Report

if (isset($_POST['generate'])){
    $rp_stat = 1;
     $id= intval($_GET['id']);
    $staff_id= $_SESSION['id'];
    $file_key = $general_config->fileKey();
    $targetDir = "../../cel-plugins/dist/cel-app/images/uploads/forms/";
    $allowTypes = array('jpg', 'png', 'jpeg', 'pdf', 'doc', 'docx', 'xls');
    $date = date( 'd-m-Y h:i:s A', time () );;
    $comment = mysqli_real_escape_string($link,$general_config->validate($_POST['remarks']));
    $files = $_FILES['files']['name'];
    $tmp_name_array = $_FILES['files']['tmp_name'];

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

          $query = mysqli_query($link, "insert into irp92_ticketreport(ticket_id,user_id,report_remarks,report_file,file_key) values('$id','$staff_id','$comment','$ticketfile','$file_key')");


 $update = mysqli_query($link, "update irp92_tickets set report_status ='$rp_stat', lastUpdate='$date' where id='$id'");
          if ($query){

              $msg = '<script type="text/javascript">
$(document).ready(function() {

toastr.success("Report created successfully")
})
</script>';
          }

else {
     $msg = '<script type="text/javascript">
$(document).ready(function() {

toastr.error("Failure creating report, please try again.")
})
</script>';
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php /** @var TYPE_NAME $pageTitle */
        echo $pageTitle ?></title>
    <?php include "../../cel-plugins/library/includes/app/head.php" ?>

</head>

<body class="app">

<?php include "../../cel-plugins/library/includes/app/top-nav.php" ?>
<div class="loading" id="loader">Loading</div>
<div class="app-wrapper">
    <?php
    if (isset($msg)) echo $msg
    ?>
    <?php
    $id = intval($_GET['id']);
    $query = mysqli_query($link, "select irp92_tickets.*,  irp92_ticketreport.report_remarks as rmark, irp92_ticketreport.report_date as rdate, irp92_ticketreport.report_file as rfile, irp92_department.dept_name as dname, irp92_users.firstname, irp92_users.lastname,  irp92_transferredticket.trans_date as trdate, irp92_transferredticket.trans_dept, irp92_transferredticket.trans_status as ttrans,irp92_transferredticket.trans_remark, irp92_transferredticket.trans_user as tuser, irp92_priority.pname, irp92_ticketstatus.tstatus_name as tsname, irp92_ticketreplies.reply_text from irp92_tickets left join irp92_users on irp92_tickets.updateuser_id=irp92_users.id left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.id left join irp92_ticketstatus on irp92_tickets.ticket_status=irp92_ticketstatus.id left join irp92_transferredticket on irp92_tickets.id = irp92_transferredticket.ticket_id left join irp92_department on irp92_tickets.dept_id=irp92_department.id left join irp92_ticketreport on irp92_tickets.id=irp92_ticketreport.ticket_id left join irp92_ticketreplies on irp92_tickets.id=irp92_ticketreplies.ticket_id where irp92_tickets.id = '$id'");
    $rows = mysqli_fetch_array($query);
    ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="d-flex justify-content-between align-items-baseline">
                <h1 class="app-page-title"><?php /** @var TYPE_NAME $breadcrumb */
                    echo $breadcrumb . ' - ' . ucwords($rows['tickte_name']); ?></h1>
                <small>
                    <div class="item-label"><strong>Tracking Code:</strong> <?php echo $rows['ticket_trackcode'] ?>
                    </div>
                </small>
                <?php if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) { ?>
                    <div class="col-auto" id="ignore">


                        <div class="dropdown">
                            <button class="btn app-btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-download mr-1"
                                     fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                          d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                    <path fill-rule="evenodd"
                                          d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                </svg>
                                Export
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <button type="button" class="dropdown-item" id="expdf" onclick="expdf()">PDF</button>
                                <button type="button" class="dropdown-item" id="exprint" onclick="exprint()">PRINT
                                </button>
                            </div>
                        </div>

                    </div>
                <?php } ?>
            </div>
            <hr class="mb-4">

            <div class="row gy-4">
                <div class="col-12 col-lg-12">
                    <div class="app-card app-card-account shadow-sm d-flex flex-column align-items-start">

                        <div class="app-card-header p-3 border-bottom-2 cel-card-header text-white bg-secondary"
                             style="width: 100%;">
                            <div class="row  justify-content-between align-items-baseline gx-3">
                                <div class="col-auto">
                                    <div class="item-label "><strong class="mr-1">Creation
                                            date:-</strong><?php echo date('D, d.M.Y', strtotime($rows['create_date'])); ?>
                                    </div>
                                </div><!--//col-->
                                <?php
                                $tstatus = $rows['trans_status'];
                                if ($tstatus == 1) {
                                    ?>
                                    <div class="col-auto">

                                        <div class="item-label"><strong class="mr-1">Transfer
                                                date:-</strong><?php echo date('D, d.M.Y', strtotime($rows['trdate'])) ?>
                                        </div>

                                    </div><!--//col-->
                                    <?php
                                } ?>
                                <?php
                                $report_stat = $rows['report_status'];
                                if ($report_stat > 0) {
                                    ?>
                                    <div class="col-auto">

                                        <div class="item-label"><strong class="mr-1">Report
                                                date: </strong><?php echo date('D, d.M.Y', strtotime($rows['rdate'])) ?>
                                        </div>

                                    </div><!--//col-->
                                    <?php
                                } ?>
                                <?php
                                $lupdate = $rows['lastUpdate'];
                                if ($lupdate > 0) {
                                    ?>
                                    <div class="col-auto">

                                        <div class="item-label"><strong class="mr-1">Last
                                                update:-</strong><?php echo date('D, d-M-Y H:i A', strtotime($lupdate)) ?>
                                        </div>

                                    </div><!--//col-->
                                    <?php
                                } ?>

                            </div><!--//row-->

                        </div><!--//app-card-header-->
                        <div class="app-card-body px-4 w-100">
                            <div class="item border-bottom py-3">
                                <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Priority</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <?php
                                        $priority = $rows['pname'];
                                        if ($priority == 'Low') echo "<div class='item-data'><span class='badge bg-primary  py-2 text-capitalize'>$priority</span></div>";
                                        elseif ($priority == 'Medium') echo "<div class='item-data'><span class='badge bg-warning  py-2 text-capitalize'>$priority</span></div>";
                                        else echo "<div class='item-data'><span class='badge bg-danger  py-2 text-capitalize'>$priority</span></div>";
                                        ?>
                                    </div><!--//col-->
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Status</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <?php
                                        $status = $rows['tsname'];
                                        if ($status == 'open') echo "<div class='item-data'><span class='badge bg-primary   py-2 text-capitalize'>$status</span></div>";
                                        elseif ($status == 'processing') echo "<div class='item-data'><span class='badge bg-warning  py-2 text-capitalize'>$status</span></div>";
                                        elseif ($status == 'transferred') echo "<div class='item-data'><span class='badge bg-primary  py-2 text-capitalize'>$status</span></div>";
                                        else echo "<div class='item-data'><span class='badge bg-danger py-2 text-capitalize'>$status</span></div>";
                                        ?>
                                    </div><!--//col-->
                                    <div class="col">
                                        <?php
                                        $status = $rows['ticket_status'];
                                        if ($status == 2) {
                                            ?>
                                            <div class='item-data'><span
                                                        class='badge bg-warning py-2 text-capitalize'><?php echo ucwords('' . $rows['firstname'] . ' ' . $rows['lastname']) . ' ' . 'proccessing ticket'; ?> </span>
                                            </div>
                                        <?php } ?>
                                    </div><!--//col-->
                                    <?php
                                    $user = mysqli_query($link, "select irp92_transferredticket.*, irp92_users.firstname as tfname, irp92_users.lastname as tlname, irp92_department.dept_name as tdname from irp92_transferredticket left join irp92_users on irp92_transferredticket.trans_user=irp92_users.id left join irp92_department on irp92_transferredticket.trans_dept = irp92_department.id where irp92_transferredticket.ticket_id ='$id'");
                                    $tuserrow = mysqli_fetch_array($user);

                                    if ($rows['ttrans'] == 4) {
                                        $tuser = $tuserrow['tfname'] . ' ' . $tuserrow['tlname'];
                                        $tdept = $tuserrow['tdname'];
                                        ?>
                                        <div class="col-auto">
                                            <div class="item-label mb-2"><strong>Transfer status</strong></div>
                                        </div><!--//col-->
                                        <div class="col">
                                            <div class='item-data'><span
                                                        class='badge bg-primary  py-2 text-capitalize'><?php echo "Transferred to $tuser/$tdept" ?></span>
                                            </div>
                                        </div><!--//col-->
                                    <?php } ?>
                                </div><!--//row-->
                            </div><!--//item-->
                            <div class="item border-bottom py-3">
                                <div class="row justify-content-evenly align-items-center align-baseline align-items-baseline">
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Transaction Date</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"><?php echo date('d/M/Y', strtotime($rows['ticket_date'])); ?></div>
                                    </div><!--//col-->
                                    <?php
                                    $dept = $rows['dname'];
                                    if ($dept > 0) {
                                        ?>
                                        <div class="col-auto">
                                            <div class="item-label mb-2"><strong>Department</strong></div>
                                        </div><!--//col-->
                                        <div class="col">
                                            <div class="item-data"><?php echo $dept; ?></div>
                                        </div><!--//col-->
                                    <?php } ?>
                                </div><!--//row-->
                            </div><!--//item-->
                            <?php
                            $emailo = $rows['form_email'];
                            $phoneo = $rows['form_phone'];

                            if (!empty($emailo) || !empty($phoneo)) {
                                ?>
                                <div class="item border-bottom py-3">
                                    <div class="row justify-content-evenly align-items-baseline">
                                        <?php if ($emailo) { ?>
                                            <div class="col-auto">
                                                <div class="item-label mb-2"><strong>Customer's Email</strong></div>
                                            </div><!--//col-->
                                            <div class="col">
                                                <div class="item-data"><?php echo $emailo ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php if ($phoneo) { ?>
                                            <div class="col-auto">
                                                <div class="item-label mb-2"><strong>Customer's Phone</strong></div>
                                            </div><!--//col-->
                                            <div class="col">
                                                <div class="item-data">
                                                    <?php
                                                    echo $phoneo;
                                                    ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                    </div><!--//row-->
                                </div><!--//item-->
                            <?php } ?>
                            <?php
                            $wallet = $rows['wallet_id'];
                            $amt = $rows['amount'];
                            $card6 = $rows['card_first'];
                            $card4 = $rows['card_last'];

                            if (!empty($wallet) || !empty($amt) || !empty($card6) || !empty($card4)) {
                                ?>
                                <div class="item border-bottom py-3">
                                    <div class="row justify-content-evenly align-items-baseline">
                                        <?php if ($wallet) { ?>
                                            <div class="col-auto">
                                                <div class="item-label mb-2"><strong>Wallet ID</strong></div>
                                            </div><!--//col-->
                                            <div class="col">
                                                <div class="item-data"><?php echo $wallet; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php if ($amt) { ?>
                                            <div class="col-auto">
                                                <div class="item-label mb-2"><strong>Amount</strong></div>
                                            </div><!--//col-->
                                            <div class="col">
                                                <div class="item-data">
                                                    <?php
                                                    echo '₦' . number_format($amt, 2);
                                                    ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php if ($card6 && $card4) { ?>
                                            <div class="col-auto">
                                                <div class="item-label mb-2"><strong>Card First Six & Last Four</strong>
                                                </div>
                                            </div><!--//col-->
                                            <div class="col">
                                                <div class="item-data"><?php echo $card6 . ' | ' . $card4; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                    </div><!--//row-->
                                </div><!--//item-->
                            <?php } ?>
                            <?php
                            $comm = $rows['ticket_comment'];
                            $remarks = $rows['ticket_remarks'];
                            $trans_remark = $rows['trans_remark'];
                            $report_rmarks = $rows['rmark'];
                            $reply = $rows['reply_text'];


                            if (!empty($comm) || !empty($remarks) || !empty($report_rmarks) || !empty($reply)) {

                                ?>
                                <div class="item border-bottom py-3">

                                    <div class="row justify-content-evenly align-items-baseline">
                                        <?php
                                        if ($comm !== " ") {
                                            ?>
                                            <div class="col-auto">
                                                <div class="item-label mb-2"><strong>Comment</strong></div>
                                            </div><!--//col-->
                                            <div class="col">
                                                <div class="item-data"><?php echo $comm; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php
                                        if (!empty($remarks)) {
                                            ?>
                                            <div class="col-auto">

                                                <div class="item-label mb-2"><strong>Update Remarks</strong></div>
                                            </div><!--//col-->

                                            <div class="col">
                                                <div class="item-data"><?php echo $remarks; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php

                                        if (!empty($trans_remark)) {
                                            ?>
                                            <div class="col-auto">

                                                <div class="item-label mb-2"><strong>Transfer Remarks</strong></div>
                                            </div><!--//col-->

                                            <div class="col">
                                                <div class="item-data"><?php echo $trans_remark; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php
                                        if (!empty($report_rmarks)) {
                                            ?>
                                            <div class="col-auto">

                                                <div class="item-label mb-2"><strong>Report Remarks</strong></div>
                                            </div><!--//col-->

                                            <div class="col">
                                                <div class="item-data"><?php echo $report_rmarks; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                        <?php
                                        if (!empty($reply)) {
                                            $check = $link->query("select * from irp92_ticketreplies where ticket_id='" . $_GET['id'] . "' order by id DESC");
                                            $new_reply = $check->fetch_assoc();
                                            ?>
                                            <div class="col-auto">
                                                <?php if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) { ?>
                                                    <div class="item-label mb-2"><strong>Customer Reply</strong></div>

                                                <?php } else {
                                                    ?>
                                                    <div class="item-label mb-2"><strong>My Reply</strong></div>
                                                <?php } ?>
                                            </div>
                                            <div class="col">
                                                <div class="item-data"><?php echo $new_reply['reply_text']; ?></div>
                                            </div><!--//col-->
                                        <?php } ?>
                                    </div><!--//row-->

                                </div><!--//comments-->
                            <?php } ?>



                            <?php
                            $status = $rows['ticket_status'];
                            $img = $rows['ticket_file'];
                            $tstatus = $rows['trans_status'];
                            $rimg = $rows['rfile'];
                            $report_stat = $rows['report_status'];

                            if (!empty($status) || !empty($img) || !empty($rimg)){
                            ?>
                            <div class="item py-3">

                                <div class="row justify-content-evenly align-items-baseline">
                                    <?php
                                    if (!empty($img)) {
                                        ?>
                                        <div class="col">
                                            <a class="btn btn-primary cel-bgprimary text-white" href="#"
                                               data-bs-toggle="modal" data-bs-target="#staticBackdrop">View <i
                                                        class="bi bi-image"></i></a>
                                        </div><!--//Ticket Files-->
                                    <?php } ?>
                                    <?php if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])) {

                                        if (!empty($rimg)) {
                                            ?>
                                            <div class="col-auto">
                                                <a class="btn btn-primary cel-bgprimary text-white" href="#"
                                                   data-bs-toggle="modal" data-bs-target="#viewreportfile">View Report
                                                    File <i class="bi bi-image"></i></a>
                                            </div>
                                        <?php } ?>
                                        <?php
                                        if ($status == 2 && $rows['updateuser_id'] == $_SESSION['id']) {
                                            ?>
                                            <div class="col-auto text-center">
                                                <a class="btn btn-primary cel-bgprimary text-white" href="#"
                                                   data-bs-toggle="modal" data-bs-target="#transfer">Transfer Ticket
                                                    <i class="bi bi-arrow-left-right"></i></a>
                                            </div>
                                            <?php
                                        } ?>

                                        <?php
                                        if (!empty($report_stat)) {
                                            ?>

                                            <div class="col text-right">
                                                <button disabled class="btn-md btn btn-primary cel-bgprimary">
                                                    Report Generated
                                                </button>
                                            </div>
                                        <?php } else {
                                            if ($status == 3) {
                                                ?>
                                                <div class="col text-right">
                                                    <a class="btn btn-primary cel-bgprimary text-white" href="#"
                                                           data-bs-toggle="modal" data-bs-target="#generatereport">Generate Report <i class="bi bi-file-text-fill"></i></a>
                                                </div>

                                            <?php } elseif ($status == 4) {

                                                 $query = $link->query("select * from irp92_users where  id = '".$rows['trans_user']."'");
                                $record = $query->fetch_assoc();
                                $userdept = $record['department_id'];

                                                if ($rows['trans_user'] == $_SESSION['id'] || $userdept == $rows['trans_dept']) {
                                                    ?>
                                                    <div class="col text-right">
                                                        <a class="btn btn-primary cel-bgprimary text-white" href="#"
                                                           data-bs-toggle="modal" data-bs-target="#update">Action <i
                                                                    class="bi bi-arrow-right-short"></i></a>
                                                    </div>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <div class="col text-right">
                                                    <a class="btn btn-primary cel-bgprimary text-white" href="#"
                                                       data-bs-toggle="modal" data-bs-target="#update">Action <i
                                                                class="bi bi-arrow-right-short"></i></a>
                                                </div>
                                            <?php }

                                        } ?>

                                    <?php } ?> <!--//Permission for only admin and staff-->
                                    <?php if (isset($_SESSION['wlogin']) && $rows['ticket_status'] == 2) {
                                        ?>
                                        <div class="col text-right">
                                            <button type="button" id="replyTicket"
                                                    class="btn-md btn btn-primary cel-bgprimary">Reply <i
                                                        class="bi bi-chat"></i></button>
                                        </div>
                                    <?php }
                                    ?>
                                </div><!--//row-->

                            </div><!--//item-->
                            <?php } ?><!--//Permission if file not empty-->
<!--Reply ticket-->
                            <div class="item  py-3 d-none" id="ticketreply">
                                <form method="post">
                                    <div class="col-md-12">
                                        <label for="comment" class="form-label"><strong>Reply Ticket</strong></label>
                                        <textarea class="form-control" placeholder="Reply..." id="comment"
                                                  style="height: 150px" name="comment" maxlength="300" required></textarea>
                                        <div id="the-count" class="mb-3">
                                            <span id="current">0</span>
                                            <span id="maximum">/ 300</span>
                                        </div>
                                    </div>
                                    <div class=" my-5 d-flex justify-content-end ">
                                                  <button type="button" class="btn btn-secondary mr-2" id="closeticket">Close</button>
                                        <button class="btn app-btn-primary cel-bgprimary" name="reply"
                                                onsubmit="return hideForm()">
                                            Continue
                                        </button>
                                    </div>
                                </form>
                            </div>  <!--//Reply-->
                        </div><!--//app-card-body-->
                    </div><!--//app-card-->
                </div><!--//col-->
            </div><!--//row-->

        </div><!--//container-fluid-->
    </div><!--//app-content-->
<!--generate report-->
    <div class="modal fade" id="generatereport" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase"
                        id="staticBackdropLabel"><?php echo 'Generate Report For' . ' - ' . $rows['tickte_name'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <form class="settings-form" method="post" enctype="multipart/form-data">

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

                        <div class="modal-footer my-5">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn app-btn-primary cel-bgprimary btn-md" name="generate">
                                Continue
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--Transfer Ticket-->
    <div class="modal fade" id="transfer" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase"
                        id="staticBackdropLabel"><?php echo 'Transfer' . ' ' . $rows['tickte_name'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <form class="settings-form" method="post" enctype="multipart/form-data">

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
                                            aria-label="Ticket Statis" name="department" class="text-capitalize"
                                            required>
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
                                    <label for="staff" class="form-label">User</label>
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

                        <div class="modal-footer my-5">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn app-btn-primary cel-bgprimary btn-md" name="transfer">
                                Continue
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--update ticket-->
    <div class="modal fade" id="update" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase"
                        id="staticBackdropLabel"><?php echo 'Update' . ' ' . $rows['tickte_name'] ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <form method="post">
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
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control" placeholder="Type Remarks..."
                                          id="remarks" style="height: 120px" name="remarks" required
                                          maxlength="300"></textarea>
                                <div id="the-count">
                                    <span id="current">0</span>
                                    <span id="maximum">/ 300</span>
                                </div>
                            </div>
                        </div>


                        <div class="modal-footer my-5">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button class="btn app-btn-primary cel-bgprimary" name="update"
                                    onsubmit="return hideForm()">
                                Continue
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--View report ticket files-->
    <div class="modal fade" id="viewreportfile" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase"
                        id="staticBackdropLabel"><?php echo $rows['tickte_name'] . ' - ' . 'File(s)' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row py-3 px-3">
                        <?php
                        $i = 1;
                        $checkreport = $link->query("select * from irp92_ticketreport where ticket_id = '" . $_GET['id'] . "'");
                        $fectkey = $checkreport->fetch_assoc();
                        $fetchimg = $link->query("select *  from irp92_ticketfiles  where file_key = '" . $fectkey['file_key'] . "'");
                        if ($fetchimg->num_rows > 0) {
                            foreach ($fetchimg as $row):
                                $imageURL = "../../cel-plugins/dist/cel-app/images/uploads/forms/" . $row["filename"];
                                ?>
                                <div class="col-md-2 "><a data-animation-effect="true" href="<?php echo $imageURL; ?>"
                                                          data-fancybox="galleryreport"
                                                          data-caption="<?php echo $rows['tickte_name'] . ' ' . 'Image' ?>"
                                                          id="celfancybox">
                                        <img src="<?php echo $imageURL; ?>" class="img-fluid shadow"
                                             style="width: 100px" title="dkkdk">


                                    </a>
                                    <div class="info text-center py-2"><?php echo 'File' . $i++ ?></div>
                                </div>
                            <?php endforeach;
                        } ?>
                    </div>

                </div>

                <div class="modal-footer ">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!--view ticket files-->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase"
                        id="staticBackdropLabel"><?php echo $rows['tickte_name'] . ' - ' . 'File(s)' ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row py-3 px-3">
                        <?php
                        $i = 1;
                        $fetchimg = $link->query("select *  from irp92_ticketfiles  where file_key = '" . $rows['file_key'] . "'");
                        if ($fetchimg->num_rows > 0) {

                        foreach ($fetchimg as $row):
                            $excelimg =  "../../cel-plugins/dist/cel-app/images/excel.png";
                            $pdfimg = "../../cel-plugins/dist/cel-app/images/pdf.png";
                        $imageURL = "../../cel-plugins/dist/cel-app/images/uploads/forms/" . $row['filename'];

                        ?>
<div class="col-md-2 ">
    <a data-animation-effect="true" href="<?php echo $imageURL; ?>" data-fancybox="gallery" data-caption="<?php echo $rows['tickte_name'] . ' ' . 'Image' ?>" id="celfancybox">
                            <img src="<?php
//        echo $pdfimg;
         if (pathinfo($row['filename'] , PATHINFO_EXTENSION) == 'xlsx' || pathinfo($row['filename'] , PATHINFO_EXTENSION) == 'xls'){
                                    echo $excelimg;
         }
                                elseif (pathinfo($row['filename'] , PATHINFO_EXTENSION) == 'pdf')
                                {
                                    echo $pdfimg;
                                }else{
                                    echo $imageURL;
                                }
                                ;?>" class="img-fluid shadow"
                                     style="width: 100px" title="<?php  echo $rows['tickte_name']?>">


                            </a>
                            <div class="info text-center py-2"><?php echo 'File' . $i++ ?></div>
                        </div>
                    <?php endforeach;?>
                    <?php
                    }
                    ?>
                    </div>

                </div>

                <div class="modal-footer ">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script type="text/javascript">

        //transfer ticket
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

        //  reply ticket
        function hideForm() {
            $('#ticketreply').addClass('d-none');
        }

        $('#replyTicket').on('click', function () {
            $('#ticketreply').removeClass('d-none');
            $('#replyTicket').hide();

        })
        //close ticket reply form
        $('#closeticket').on('click', function () {
            $('#ticketreply').addClass('d-none');
            $('#replyTicket').show();

        })
    </script>

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
