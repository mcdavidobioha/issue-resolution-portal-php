<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
session_start();
if (empty($_SESSION['stlogin'])) {
    header('location:login.php');
}
if (isset($_GET['del'])){
    $query = mysqli_query($link,"delete from irp92_tickets where id ='".$_GET['id']."'");
    if ($query)
        $_SESSION['msg'] = "<script>$(document).ready(function() {
toastr.success('Ticket deleted successfully.')          
        })</script>";

else
    $msg =  "<script>$(document).ready(function() {
toastr.error('Error deleting ticket.')          
        })</script>";
}

if (isset($_GET['trans'])){
    $query = mysqli_query($link,"select * from irp92_tickets where id ='".$_GET['id']."'");
       if ($query)
        $_SESSION['msg'] = "<script>$(document).ready(function() {
toastr.success('Ticket transferred successfully.')          
        })</script>";

else
    $msg =  "<script>$(document).ready(function() {
toastr.error('Error transferring ticket.')          
        })</script>";

}
?>
<!DOCTYPE html>
<html lang="en"> 
<head>
    <title><?php echo "$pageTitle" ?></title>
	<?php include "../../cel-plugins/library/includes/app/head.php"?>
</head>

<body class="app">

   <?php include "../../cel-plugins/library/includes/app/top-nav.php"?>
 <div class="loading" id="loader">Loading</div>
    <div class="app-wrapper">
	    
	    <div class="app-content pt-3 p-md-3 p-lg-4">
		    <div class="container-xl">
			    
			    <h1 class="app-page-title"><?php echo $breadcrumb; ?></h1>
		    <hr class="mb-4">

			    <div class="row g-4 mb-4 d-flex justify-content-center">
				    <div class="col-6 col-lg-3">
 <div class="app-card app-card-stat shadow-sm">
						    <div class="app-card-body p-3 p-lg-4">
							    <h4 class="stats-type mb-1"><?php echo $breadcrumb .'s'; ?></h4>
                                <?php
                                $status = 4;
                                $chk =mysqli_query($link, "select * from irp92_transferredticket where trans_dept  ='".$_SESSION['id']."'");
                                $count = mysqli_num_rows($chk);
                                ?>
							    <div class="stats-figure"><?php echo htmlentities($count)?></div>
						    </div><!--//app-card-body-->
<!--						    <a class="app-card-link-mask" href="#"></a>-->
					    </div><!--//app-card-->
				    </div><!--//col-->
			    </div><!--//row-->
<?php
if (isset($_SESSION['msg']))
    echo $_SESSION['msg'];
unset($_SESSION['msg'])
?>
                <div class="row g-4 settings-section">
                    <div class="col-12 col-md-12">
		                <div class="app-card app-card-orders-table shadow-sm mb-5">

						    <div class="app-card-body">
<table id="example" class="table app-table-hover"  style="width:100%" title="Open Tickets">
        <thead class="py-5 px-5">
            <tr class="text-center">
                <th class="cell">No</th>
                <th class="cell">Title</th>
                  <th class="cell">Remarks</th>
                <th class="cell">Priority</th>
                <th class="cell">Transfer Date</th>
                <th class="cell">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 0;
        $login = $_SESSION['id'];
        $query = mysqli_query($link,"select irp92_transferredticket.*, irp92_tickets.tickte_name as tname, irp92_tickets.ticket_priority from irp92_transferredticket left join irp92_tickets on irp92_transferredticket.ticket_id=irp92_tickets.id where irp92_transferredticket.trans_dept = '$login'");
//        while ($rows = mysqli_fetch_array($query)){
foreach ($query as $rows):
        $i++;
        ?>
            <tr class="text-center">
                <td class="cell"><?php echo $i ?></td>
                <td class="cell text-capitalize"><?php echo $rows['tname'] ?></td>
                <td class="cell"><?php echo $rows['trans_remark'] ?></td>
                <td class="cell"><?php
                     $priority = $rows['ticket_priority'];
                    if ($priority == 1) echo "<span class='badge bg-primary cel-primaryblue'>Low</span>";
                    elseif($priority == 2) echo "<span class='badge bg-warning'>Medium</span>";
                    else echo "<span class='badge bg-danger'>High</span>";
                    ?>
                    </td>
                <td class="cell"><?php echo date('d-M-Y',strtotime($rows['trans_date'])) ; ?></td>
                <td class="cell cel-action">
                    <a href="<?php echo $viewTicket?>?id=<?php echo $rows['id']?>" class="btn-sm btn app-btn-secondary">View</i></a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
						    </div><!--//app-card-body-->

						</div><!--//app-card-->
	                </div>

                </div><!--//row-->
			    
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->

<?php include "../../cel-plugins/library/includes/app/footer.php"?>
