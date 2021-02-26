<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
session_start();
if (empty($_SESSION['stlogin'])) {
    header('location:login.php');
}
 if(!isset($_SERVER['HTTP_REFERER'])){

 header('location:../../404.php');
 exit();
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
                                $id = intval($_GET['id']);
                                $query = mysqli_query($link, "select irp92_tickets.*,  irp92_ticketreport.report_remarks as rmark, irp92_ticketreport.report_date as rdate, irp92_ticketreport.report_file as rfile, irp92_department.dept_name as dname, irp92_staff.firstname, irp92_staff.lastname,  irp92_transferredticket.trans_date as trdate, irp92_transferredticket.trans_dept , irp92_transferredticket.trans_user as tuser, irp92_priority.pname, irp92_ticketstatus.tstatus_name as tsname, irp92_ticketremarks.tremarks from irp92_tickets left join irp92_staff on irp92_tickets.user_id=irp92_staff.id left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.id left join irp92_ticketstatus on irp92_tickets.ticket_status=irp92_ticketstatus.id left join irp92_ticketremarks on irp92_tickets.id=irp92_ticketremarks.ticket_id left join irp92_transferredticket on irp92_tickets.id = irp92_transferredticket.ticket_id left join irp92_department on irp92_tickets.dept_id=irp92_department.id left join irp92_ticketreport on irp92_tickets.id=irp92_ticketreport.ticket_id where irp92_tickets.id = '$id'");
                                $rows = mysqli_fetch_array($query);
                                ?>
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
<div class="d-flex justify-content-between align-items-baseline">
            <h1 class="app-page-title"><?php echo $breadcrumb .' - '.$rows['tickte_name']; ?></h1>
            <small>
                <div class="item-label"><strong>Ticket Ref:</strong> <?php echo str_pad($rows['id'], 4, '0', STR_PAD_LEFT);  ?></div>
            </small>
        </div>
            <hr class="mb-4">

            <div class="row gy-4">
                <div class="col-12 col-lg-12">
                    <div class="app-card app-card-account shadow-sm d-flex flex-column align-items-start">

                        <div class="app-card-header p-3 border-bottom-2 cel-card-header text-white bg-secondary" style="width: 100%;">
                            <div class="row  justify-content-between align-items-baseline gx-3">
                                <?php
                                $status = $rows['ticket_status'];
                                if ($status == 2){
                                ?>
                                <div class="col-auto">
                                    <p class="app-card-title text-capitalize"><?php echo ucwords( ''.$rows['firstname'].' '.$rows['lastname']).' '. 'proccessing'; ?></p>
                                </div><!--//col-->
                                <?php } ?>
                                <div class="col-auto">
                                    <div class="item-label "><strong class="mr-1">Creation
                                            date:-</strong><?php echo date('D, d-M-Y', strtotime($rows['create_date'])); ?>
                                    </div>
                                </div><!--//col-->
                                <?php
                                    $tstatus= $rows['trans_status'];
                                    if ($tstatus == 1) {
                                        ?>
                                <div class="col-auto">

                                        <div class="item-label"><strong class="mr-1">Transfer
                                                date:-</strong><?php echo date('D, d-M-Y', strtotime($rows['trdate'])) ?></div>

                                </div><!--//col-->
                                <?php ;
                                    } ?>
                                <?php
                                    $report_stat= $rows['report_status'];
                                    if ($report_stat > 0) {
                                        ?>
                                <div class="col-auto">

                                        <div class="item-label"><strong class="mr-1">Report
                                                date:-</strong><?php echo date('D, d-M-Y', strtotime($rows['rdate'])) ?></div>

                                </div><!--//col-->
                                <?php ;
                                    } ?>
                                   <?php
                                    $lupdate= $rows['lastUpdate'];
                                    if ($lupdate > 0 ) {
                                        ?>
                                <div class="col-auto">

                                        <div class="item-label"><strong class="mr-1">Last update:-</strong><?php echo date('D, d-M-Y H:i A', strtotime($lupdate)) ?></div>

                                </div><!--//col-->
                                <?php ;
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
                                        elseif($status == 'transferred') echo "<div class='item-data'><span class='badge bg-primary  py-2 text-capitalize'>$status</span></div>";
                                        else echo "<div class='item-data'><span class='badge bg-danger py-2 text-capitalize'>$status</span></div>";
                                        ?>
                                    </div><!--//col-->
                                     <?php
                                     $user = mysqli_query($link, "select irp92_transferredticket.*, irp92_staff.firstname as tfname, irp92_staff.lastname as tlname, irp92_department.dept_name as tdname from irp92_transferredticket left join irp92_staff on irp92_transferredticket.trans_user=irp92_staff.id left join irp92_department on irp92_transferredticket.trans_dept = irp92_department.id where irp92_transferredticket.ticket_id ='$id'");
                                     $tuserrow = $user->fetch_assoc();
                                        if ($tstatus  > 0) {
                                     $tuser = $tuserrow['tfname'].' '.$tuserrow['tlname'];
                                     $tdept = $tuserrow['tdname'];
                                        ?>
                                         <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Transfer status</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                                <div class='item-data'><span class='badge bg-primary  py-2 text-capitalize'><?php echo "Transferred to $tuser/$tdept"?></span></div>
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
                                    if ($dept>0){
                                        ?>
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Department</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"><?php echo $dept ;?></div>
                                    </div><!--//col-->
                                    <?php ; } ?>
                                </div><!--//row-->
                            </div><!--//item-->
                            <?php
                            $wallet  = $rows['wallet_id'];
                            $amt  = $rows['amount'];
                            $card6  = $rows['card_first'];
                            $card4  = $rows['card_last'];

                            if ($wallet || $amt || $card6 || $card4 > 0 ){
                            ?>
                            <div class="item border-bottom py-3">
                                <div class="row justify-content-evenly align-items-baseline">
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Wallet ID</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"><?php echo $wallet;?></div>
                                    </div><!--//col-->
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Amount</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data">
                                            <?php
echo '₦'.number_format($amt,2);
                                            ?></div>
                                    </div><!--//col-->
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Card Last Six & Last Four</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"><?php echo $card6 .' - '. $card4;?></div>
                                    </div><!--//col-->
                                </div><!--//row-->
                            </div><!--//item-->
                            <?php } ?>
                               <?php
                                $comm = $rows['ticket_comment'];
                                $remarks = $rows['tremarks'];
                                $report_rmarks = $rows['rmark'];

                                 $getrm=mysqli_query($link,"select * from irp92_ticketremarks where ticket_id='$id' order by id desc limit 1");
                                 $checkrmk = $getrm->fetch_assoc();

                                if ($comm || $remarks || $report_rmarks > 0 ){

                                ?>
                            <div class="item border-bottom py-3">

                                <div class="row justify-content-evenly align-items-baseline">
                                         <?php
                                    if ($comm > 0){
                                    ?>
                                    <div class="col-auto">
                                        <div class="item-label mb-2"><strong>Comment</strong></div>
                                    </div><!--//col-->
                                    <div class="col">
                                        <div class="item-data"><?php echo $comm; ?></div>
                                    </div><!--//col-->
   <?php ;} ?>
     <?php
                                    if ($remarks > 0){
                                         $remk= $checkrmk['tremarks'];
                                    ?>
                                      <div class="col-auto">

                                        <div class="item-label mb-2"><strong>Remarks</strong></div>
                                    </div><!--//col-->

                                    <div class="col">
                                        <div class="item-data"><?php echo $remk; ?></div>
                                    </div><!--//col-->
                                        <?php ;} ?>
                                     <?php
                                    if ($report_rmarks > 0){
                                    ?>
                                      <div class="col-auto">

                                        <div class="item-label mb-2"><strong>Report Remarks</strong></div>
                                    </div><!--//col-->

                                    <div class="col">
                                        <div class="item-data"><?php echo $report_rmarks; ?></div>
                                    </div><!--//col-->
                                        <?php ;} ?>
                                </div><!--//row-->

                            </div><!--//item-->
                                <?php ;} ?>
<?php
 $status = $rows['ticket_status'];
 $img = $rows['ticket_file'];
 $tstatus = $rows['trans_status'];
 $rimg = $rows['rfile'];
    $report_stat = $rows['report_status'];

if( $status || $img || $rimg > 0 ){
?>

                            <div class="item border-bottom py-3">
                                <div class="row justify-content-between align-items-center">
                                    <?php
                                    $s =0;
                                    $fetchimg = mysqli_query($link,"select ticket_file from irp92_tickets where id='".$_GET['id']."' order by id");
                                    if ($img>0){

                                    ?>
                                    <div class="col-auto">
                                            <a class="btn btn-primary cel-bgprimary text-white" data-animation-effect="true"  href="../../cel-plugins/dist/cel-app/images/uploads/forms/<?php while($rw=$fetchimg->fetch_assoc()) echo $img; $s++?>" data-fancybox="gallery" data-caption="<?php echo $rows['tickte_name'].' '.'Image'?>" data-options='{}'>View <i class="bi bi-image"></i></a>
                                    </div>
                                    <?php
                                    } ?>
                                           <?php
                                    $sd =0;
                                    $getimg = mysqli_query($link,"select report_file from irp92_ticketreport where ticket_id='".$_GET['id']."' order by id");
                                    if ($rimg>0){

                                    ?>
                                    <div class="col-auto">
                                            <a class="btn btn-primary cel-bgprimary text-white" data-animation-effect="true"  href="../../cel-plugins/dist/cel-app/images/uploads/forms/<?php while($rw=$getimg->fetch_assoc()) echo $rimg; $sd++?>" data-fancybox="gallery" data-caption="<?php echo $rows['tickte_name'].' '.'Image'?>" data-options='{}'>View Report File <i class="bi bi-image"></i></a>
                                    </div>
                                    <?php
                                    } ?>
                                         <?php


                                    if ($status  == 2 && $rows['user_id'] == $_SESSION['id'] ){
                                    ?>
                                    <div class="col-auto text-center">
                                     <a data-fancybox data-type="iframe" href="transfer-ticket.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">Transfer Ticket <i
                                                    class="bi bi-arrow-left-right"></i></a>
                                    </div>
                                    <?php
                                    } ?>
<?php if ($report_stat > 0){
    echo '                          <div class="col text-right"><button disabled  class="btn-md btn btn-primary cel-bgprimary">
        Report Generated
          </button></div>';
} else{?>
                                    <div class="col text-right">
                                         <?php

                                         if ($status == 3 ){
                                             ?>

                                              <a data-fancybox data-type="iframe" href="generate-report.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">
         Generate Report <i class="bi bi-file-text-fill"></i>
          </a>
                                        <?php
                                         }

                                        elseif($status == 2){
 if ($rows['user_id'] == $_SESSION['id'] || 0 || $rows['trans_dept'] == $_SESSION['id']){
                                        ?>
 <a data-fancybox data-type="iframe" href="update-ticket.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">
    Action <i class="bi bi-arrow-right-short"></i></a>

                                        <?php
 }
                                        }
                                         else{

 ?>
                                         <a data-fancybox data-type="iframe" href="update-ticket.php?id=<?php echo $rows['id'];?>" class="btn-md btn btn-primary cel-bgprimary fancybox">
    Action <i class="bi bi-arrow-right-short"></i></a>
                                        <?php } ?>

                                    </div><!--//col-->
<?php } ?>
                                </div><!--//row-->
                            </div><!--//item-->
                               <?php ; } ?>
                        </div><!--//app-card-body-->
                    </div><!--//app-card-->
                </div><!--//col-->
            </div><!--//row-->

        </div><!--//container-fluid-->
    </div><!--//app-content-->
    <!--create ticket-->
    <script>

    </script>

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
