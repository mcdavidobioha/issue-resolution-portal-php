<?php
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";
notfoundhome();
/** @var TYPE_NAME $link */
maintain($link);

if (isset($_REQUEST['find'])){

    $trackcode = $_GET['trackcode'];

    $query = $link->query(" select * from irp92_tickets where ticket_trackcode = '$trackcode' ");


    $result = $query ->fetch_assoc();
    if ($result == false ){
          $_SESSION['msg']='<script>
$(document).ready(function() {
  swal.fire("Error","Ticket not found, please check tracking code and try again.", "error");
})
</script>';
    header("location:index.php");
    }
}
else{
    $_SESSION['msg']='<script>
$(document).ready(function() {
  swal.fire("Error","Ticket not found, please check tracking code and try again.", "error");
})
</script>';
    header("location:index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php /** @var TYPE_NAME $pageTitle */
    echo $pageTitle ?></title>
<?php include "cel-plugins/library/includes/header.php" ?>
    <style>
         .ticket-header {
        font-weight: 500;
        text-transform: uppercase;
        font-size: small;
    }
    .ticket-header span {
        color:#df083c ;
        margin-left: 0.2em;
    }
    .ticket-body {
        font-weight: 500;
        text-transform: capitalize ;
         font-size: small;
        margin-bottom: 0.3em;
    }
    .ticket-body span {
        margin-left: 0.2em;
    }

    </style>
</head>
<body class="app">
<?php include "cel-plugins/library/includes/app/htop-nav.php" ?>
<!--<div class="loading" id="loader">Loading</div>-->

<div class="container mb-5">
    <div class="row">
        <div class="app-content pt-3 p-md-3 p-lg-4">
            <div class="container-xl">
  
                 <h1 class="app-page-title d-flex align-items-center"><?php echo '<a href="../../'.$home.'" title="home" class="cel-primary small mr-1"><i class="bi bi-arrow-left"></i></a>'.$breadcrumb;
                    ?></h1>

                <?php
                if (isset($msg)) echo $msg;
                ?>
                
                <div class="row g-4 settings-section d-flex justify-content-center align-items-center mt-3">
                    <div class="col-12 col-md-12 ">
                        <div class="app-card app-card-settings shadow-sm p-4">
<div class="app-card-header row d-flex justify-content-between py-3 ">
    <div class="col-auto mb-3">
        <div class="ticket-header">Ticket Title:<span> <?php echo $result['tickte_name']?></span></div>
    </div>
    <div class="col-auto mb-3">
        <div class="ticket-header">Tracking Code:<span><?php echo $result['ticket_trackcode']?></span></div>
    </div>
    <div class="col-auto mb-3">
        <div class="ticket-header">Created on:<span><?php echo date('D, d.M.Y h:i A',strtotime($result['create_date']))?></span></div>
    </div>
    <div class="col-auto mb-3">
        <div class="ticket-header">Last updated on: <span><?php if ($result['lastUpdate']) echo date('D, d.M.Y h:i A',strtotime($result['lastUpdate'])); else echo 'Ticket has not been updated yet.'?></span></div>
    </div>
</div>
                            <div class="app-card-body  py-3">
<div class="row d-flex justify-content-between item-data align-items-baseline py-3">
    <div class="col-auto ticket-body ">Priorty:
        <?php
        if ($result['ticket_priority'] == 1) echo '<span class="badge bg-primary py-1">Low</span>';
        elseif ($result['ticket_priority'] == 2) echo '<span class="badge bg-warning py-1">Medium</span>';
        else  echo '<span class="badge cel-bgprimary py-1">High</span>';
        ?>
        </div>
    <div class="col-auto ticket-body">Status:
       <?php
        if ($result['ticket_status'] == 1) echo '<span class="badge bg-primary py-1">Open</span>';
        elseif ($result['ticket_status'] == 2) echo '<span class="badge bg-warning py-1">Processing</span>';
        elseif ($result['ticket_status'] == 3) echo '<span class="badge cel-bgprimary py-1">Resolved</span>';
        else echo '<span class="badge bg-warning py-1">Processing</span>';
        ?>
    </div>
    <div class="col-auto ticket-body"><span class="badge cel-bgprimary py-1"></span></div>
    <div class="col-auto ticket-body"><span class="badge cel-bgprimary py-1"></span></div>

</div>
                                   <hr class="mb-4 " title="Comments">
       <div class="d-flex justify-content-between row item-data py-3">
    <div class="col-auto ticket-body">Ticket Comments: <span class="display"><?php if ($result['ticket_comment']) echo $result['ticket_comment']; else echo 'Cpmments not available'; ?></span></div>
    <div class="col-auto ticket-body">Update Remarks: <span class="display"><?php if ($result['ticket_remarks'])echo $result['ticket_remarks'];else echo 'Remarks not available'; ?></span></div>
    <div class="col-auto ticket-body"> <span class="badge cel-bgprimary py-1"></span></div>
    <div class="col-auto ticket-body"><span class="badge cel-bgprimary py-1"></span></div>

</div>
</div>
                            </div><!--//app-card-body-->

                        </div><!--//app-card-->
                    </div>
                </div><!--//row-->

            </div><!--//container-fluid-->
        </div><!--//app-content-->
    </div><!--//row-->
</div><!--//container-->

<?php include "cel-plugins/library/includes/app/hbottom-nav.php" ?>
<footer class="app-footer">
    <div class="container text-center py-3">

        <small class="copyright"> <?php include "cel-plugins/library/includes/app/footer.php"; ?></small>

    </div>
</footer><!--//app-footer-->

</body>
</html> 

