<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
checkstlogin();
maintain($link);



//Greeting
$hour = date('H');
if ($hour >= 16) {
    $greetings = "Good Evening";
} elseif ($hour >= 11) {
    $greetings = "Good Afternoon";
} elseif ($hour < 12) {
    $greetings = "Good Morning";
}
if (isset($_POST['create'])){
    $staff_id= $_SESSION['id'];
    $status = 1;
    $title = htmlspecialchars($_POST['title']);
    $doc = htmlspecialchars($_POST['doc']);
    $priority = htmlspecialchars($_POST['priority']);
    $comment = htmlspecialchars($_POST['comment']);
    $file = $_FILES['file']['name'];
      move_uploaded_file($_FILES["file"]["tmp_name"], "../../cel-plugins/dist/cel-app/images/uploads/forms/" . $_FILES["file"]["name"]);

          $query = mysqli_query($link, "insert into irp92_tickets(user_id,tickte_name,ticket_status,ticket_priority,ticket_date,ticket_file,ticket_comment) values('$staff_id','$title','$status','$priority','$doc','$file','$comment')");

          if ($query == 1){
              $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Success",
     text: "Ticket created successfully",
     icon: "success",
     showConfirmButton: false
      
  })
})
</script>';
          }

else {
     $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Error",
     text: "Ticket creation failed! Try again.",
     icon: "error",
     showConfirmButton: false
      
  })
})
</script>';
}
}

?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <title><?php echo "Portal -  $sitename" ?></title>
	<?php include "../../cel-plugins/library/includes/app/head.php"?>

</head> 

<body class="app">
<?php
//Welcome Message
if (isset($_SESSION['msg'] ) && ! empty($_SESSION['msg'])) {
                        echo '<div class="text-capitalize">'.strtolower($_SESSION['msg']).'</div>';
                        unset($_SESSION['msg']);
                    }

?>
<div class="loading" id="loader">Loading</div>
   <?php include "../../cel-plugins/library/includes/app/top-nav.php"?>
    
    <div class="app-wrapper">
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">

                <div class="d-flex justify-content-between">
                    <?php

                        $query = mysqli_query($link, "select firstname from irp92_users where id='" .$_SESSION['id']."'");
                        $rows = mysqli_fetch_array($query);
                        if (isset($_SESSION['stlogin']) || isset($_SESSION['adlogin'])){
                     ?>
			    <h1 class="app-page-title"><?php echo $greetings.' '. ucwords($rows['firstname']);
                    ?></h1>
<?php
                        }
                        else {

?>
                             <h1 class="app-page-title text-capitalize"><?php echo $greetings.' '. strtolower($mysuserdata->fullname);
                    ?></h1>
                    <?php
                        }
                    $chklgin = mysqli_query($link,"select * from irp92_accountlog where uid ='".$_SESSION['id']."'  order by id DESC");
                    $trow = $chklgin->fetch_assoc();
                    $lastlogin = date('D d.m.Y h:i A',strtotime($trow['login_time']));
                    ?>
                    <div class="p small"><strong class="mr-1">Last Login:</strong><?php echo $lastlogin; ?></div>

                </div>

			    <div class="row g-4 mb-4">
				    <div class="col-6 col-lg-3 ">

					    <div class="app-card app-card-stat shadow-sm h-100 flex-column justify-content-center align-items-center">
<!--                             <span class="badge cel-bgprimary" style="float: right;">Create New</span>-->
						    <div class="app-card-body p-3 p-lg-4 pt-4">
							    <h4 class="stats-type mb-1">Create New</h4>
                                <div class="stats-figure">
                                    <i class="bi bi-plus"></i>
                                    </div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $createTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div>
                    <!--//col-->

				    <div class="col-6 col-lg-3">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Open Tickets</h4>

                                <?php

                                $ticket_st = 1;
                                $ot = mysqli_query($link, "select * from irp92_tickets where ticket_status = 1");
                             $count = mysqli_num_rows($ot);
                             if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])){
                                ?>
							   <div class="stats-figure">
                                    <?php echo $count; ?>
                                    </div>
                                <?php } ?>
                                <?php
                                $ticket_st = 1;
                                $result = $link->query("select * from irp92_tickets where ticket_status ='$ticket_st' and user_id = '".$_SESSION['id']."'");
                                $count = $result->num_rows;
                                 if (isset($_SESSION['wlogin'])){
                                ?>
                                   <div class="stats-figure">
                                    <?php
                                    if (!empty($count))
                                    echo $count;
                                    else echo 0;?>
                                    </div>
                                <?php } ?>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $openTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
				    <div class="col-6 col-lg-3">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Processing Tickets</h4>

                                <?php
                                $ticket_st = 2;
                                $ot = mysqli_query($link, "select * from irp92_tickets where ticket_status = '$ticket_st'");
                             $count = mysqli_num_rows($ot);
                                ?>
							  <div class="stats-figure">

                                     <?php
                                      if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])){
                                     echo $count; }
                                        if (isset($_SESSION['wlogin'])){
                                    $ticket_st = 2;
                                $result = $link->query("select * from irp92_tickets where ticket_status ='$ticket_st' and user_id = '".$_SESSION['id']."'");
                                $count2 = $result->num_rows;
                                echo $count2;
                                }
                                      ?>
                                    </div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $processingTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
				    <div class="col-6 col-lg-3">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Resolved Tickets</h4>

                                <?php
                                $ticket_st = 3;
                                $ot = mysqli_query($link, "select * from irp92_tickets where ticket_status = '$ticket_st'");
                            $count = $ot->num_rows;
                             if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])){
                             ?>

                                	<div class="stats-figure">
                                 <?php echo $count;?>
                                    </div>
                               <?php } ?>
<?php
                               if (isset($_SESSION['wlogin'])){
                                    $ticket_st = 3;
                                $result = $link->query("select * from irp92_tickets where ticket_status ='$ticket_st' and user_id = '".$_SESSION['id']."'");
                                $count3 = $result->num_rows;
                             ?>
						<div class="stats-figure">
                                 <?php echo $count3;?>
                                    </div>
                                <?php   } ?>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $resolvedTicket;?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
                    <?php
                    if (isset($_SESSION['stlogin']) || isset($_SESSION['adlogin'])){
                    ?>
                      <div class="col-6 col-lg-3 h-50">
					    <div class="app-card app-card-stat shadow-sm h-100">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1">Transferred Tickets</h4>

                                <?php
                                $query = $link->query("select * from irp92_users where  id = '".$_SESSION['id']."'");
                                $record = $query->fetch_assoc();
                                $userdept = $record['department_id'];
                                $chk =mysqli_query($link, "select * from irp92_transferredticket where trans_dept ='$userdept'");

                                $count = mysqli_num_rows($chk)
                                ?>
						<div class="stats-figure">
                                    <?php echo $count; ?>
                                    </div>
						    </div><!--//app-card-body-->
						    <a class="app-card-link-mask" href="<?php echo $transferredTicket; ?>"></a>
					    </div><!--//app-card-->
				    </div><!--//col-->
                    <?php } ?>
			    </div><!--//row-->
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->
<!--create ticket-->
<!---->
<!---->

 <script type="text/javascript">



</script>
<?php include "../../cel-plugins/library/includes/app/footer.php"?>


