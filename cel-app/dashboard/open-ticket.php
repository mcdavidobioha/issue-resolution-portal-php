<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
session_start();
if(empty($_SESSION['stlogin'])){
header('location:login.php');
}
//$uid = intval($_GET['id']);
//if (isset($_GET['id'])) {
//
//    $deleteimg = mysqli_query($link, "select * from irp92_tickets where id ='".$_GET['id']."' limit 1");
//    $record = mysqli_fetch_array($deleteimg);
//
//    $imageUrl = '../../cel-plugins/dist/cel-app/images/uploads/forms/'.$record['ticket_file'];
//
//}
//&& file_exists($imageUrl)
if (isset($_GET['clo'])){
    $resolve = 3;

    $query = mysqli_query($link,"update irp92_tickets set ticket_status = '$resolve'  where id ='".$_GET['id']."'");


    if ($query){
//$remarkdel = mysqli_query($link,"delete from irp92_ticketremarks where id ='".$_GET['id']."'");
//
//        unlink($imageUrl);

        $_SESSION['msg'] = "<script>$(document).ready(function() {
toastr.success('Ticket resolved successfully.')          
        })</script>";
    }

else
    $msg =  "<script>$(document).ready(function() {
toastr.error('Error resolving ticket.')          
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
                                $status = 1;
                                $chk =mysqli_query($link, "select * from irp92_tickets where ticket_status = '$status'");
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
                  <th class="cell">Comments</th>
                <th class="cell">Priority</th>
                <th class="cell">Creation Date</th>
                <th class="cell">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 0;
        $query = mysqli_query($link,"select irp92_tickets.*, irp92_priority.pname from irp92_tickets left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.pcode where irp92_tickets.ticket_status ='$status' order by irp92_tickets.id  ");
//        while ($rows = mysqli_fetch_array($query)){
foreach ($query as $rows):
        $i++;
        ?>
            <tr class="text-center">
                <td class="cell"><?php echo $i ?></td>
                <td class="cell text-uppercase "><?php echo $rows['tickte_name'] ?></td>
                <td class="cell font-weight-lighter">
                    <?php
                    $text = $rows['ticket_comment'];
                    if (strlen($text) < 30) {
                        echo $text;
} else {

   $new = wordwrap($text, 28);
   $new = explode("\n", $new);

   $new = $new[0] . ' ...'.' <a href="'.$viewTicket.'?id='.$rows['id'].'" class="cel-primary">Read More</a>';

   echo $new;
} ?></td>
                <td class="cell"><?php
                     $priority = $rows['pname'];
                    if ($priority == 'Low') echo "<span class='badge bg-primary cel-primaryblue'>$priority</span>";
                    elseif($priority == 'Medium') echo "<span class='badge bg-warning cel-bgprimary'>$priority</span>";
                    else echo "<span class='badge bg-danger'>$priority</span>";
                    ?>
                    </td>
                <td class="cell "><?php echo date('d-M-Y',strtotime($rows['create_date'])) ; ?></td>
                <td class="cell cel-action">
                    <a href="<?php echo $viewTicket?>?id=<?php echo $rows['id']?>" class="btn-sm app-btn-secondary">View</i></a>
                    <?php
                    if ($rows['user_id'] == $_SESSION['id']){
                    ?>
                    <button type="button" onClick="popUpWindow('edit-ticket.php?id=<?php echo $rows['id']?>')"  class="btn-sm app-btn-secondary">Edit</i>
                    </button>
                    <?php } ?>
                      <?php
                    if ($rows['user_id'] == $_SESSION['id']){
                    ?>
                    <a href="open-ticket.php?id=<?php echo $rows['id']?>&clo=close" onClick="return confirm('Are you sure you want to mark <?php echo $rows['tickte_name'] ?> as resolved?')"  class="btn-sm app-btn-secondary">Resolve</a>
                    <?php } ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
						    </div><!--//app-card-body-->

						</div><!--//app-card-->
	                </div>

                </div><!--//row-->
			    
		    </div><!--//container-fluid-->
	    </div><!--//app-content-->


<?php include "../../cel-plugins/library/includes/app/footer.php"?>
