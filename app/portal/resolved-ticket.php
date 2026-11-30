<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
checkstlogin();
maintain($link);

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
                                $status = 3;
                                $chk =mysqli_query($link, "select * from irp92_tickets where ticket_status = '$status'");
                                $count = mysqli_num_rows($chk);
                                if (isset($_SESSION['adlogin']) || isset($_SESSION['stlogin']) ){
                                ?>
							    <div class="stats-figure"><?php echo htmlentities($count)?></div>
                                <?php } ?>
                                <?php
                                $userApi = $_SESSION['id'];
                                  $status = 3;
                                $chk = $link->query( "select * from irp92_tickets where ticket_status = '$status' and user_id = '$userApi'");
                                $ct = mysqli_num_rows($chk);
                                if (isset($_SESSION['wlogin']) ){
                                ?>
                                  <div class="stats-figure"><?php echo htmlentities($ct)?></div>
                                <?php } ?>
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

						    <div class="app-card-body py-3 px-3">
<table id="example" class="table app-table-hover"  style="width:100%" title="Open Tickets">
        <thead class="py-5 px-5">
            <tr class="text-center">
                <th class="cell">No</th>
                <th class="cell">Title</th>
                  <th class="cell">Remarks</th>
                  <th class="cell">Tracking Code</th>
                <th class="cell">Priority</th>
                <th class="cell">Creation Date</th>
                <th class="cell"></th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 0;
        $query = mysqli_query($link,"select irp92_tickets.*, irp92_priority.pname from irp92_tickets left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.pcode where irp92_tickets.ticket_status = '$status' order by irp92_tickets.id ASC  ");
  if(isset($_SESSION['adlogin']) || isset($_SESSION['stlogin'])){
            foreach ($query as $rows):
        $i++;
        ?>
             <tr class="text-center">
                <td class="cell"><?php echo $i ?></td>
                <td class="cell text-uppercase "><?php echo $rows['tickte_name'] ?></td>
                <td class="cell font-weight-lighter">
                    <?php
                    $text = $rows['ticket_remarks'];
                    if (strlen($text) < 30) {
                        echo $text;
} else {

   $new = wordwrap($text, 28);
   $new = explode("\n", $new);

   $new = $new[0] . ' ...'.' <a href="'.$viewTicket.'?id='.$rows['id'].'" class="cel-primary">Read More</a>';

   echo $new;
} ?></td>
                  <td>
                    <?php
                    echo $rows['ticket_trackcode'];
                    ?>
                </td>
                <td class="cell"><?php
                     $priority = $rows['pname'];
                    if ($priority == 'Low') echo "<span class='badge bg-primary cel-primaryblue'>$priority</span>";
                    elseif($priority == 'Medium') echo "<span class='badge bg-warning'>$priority</span>";
                    else echo "<span class='badge bg-danger'>$priority</span>";
                    ?>
                    </td>
                <td class="cell"><?php echo date('d-M-Y',strtotime($rows['create_date'])) ; ?></td>
                <td class="cell cel-action">
                    <a href="<?php echo $viewTicket?>?id=<?php echo $rows['id']?>" class="btn-sm app-btn-secondary">View</i></a>
                </td>
            </tr>
        <?php endforeach;
  }?>
          <?php
          $userApi = $_SESSION['id'];
          $i = 0;
        $query = mysqli_query($link,"select irp92_tickets.*, irp92_priority.pname from irp92_tickets left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.pcode where irp92_tickets.ticket_status = '$status' and user_id='$userApi' order by irp92_tickets.id ASC  ");
 if(isset($_SESSION['wlogin'])){
             foreach ($query as $rows):
        $i++;
        ?>
             <tr class="text-center">
                <td class="cell"><?php echo $i ?></td>
                <td class="cell text-uppercase "><?php echo $rows['tickte_name'] ?></td>
                <td class="cell font-weight-lighter">
                    <?php
                    $text = $rows['ticket_remarks'];
                    if (strlen($text) < 30) {
                        echo $text;
} else {

   $new = wordwrap($text, 28);
   $new = explode("\n", $new);

   $new = $new[0] . ' ...'.' <a href="'.$viewTicket.'?id='.$rows['id'].'" class="cel-primary">Read More</a>';

   echo $new;
} ?></td>
                  <td>
                    <?php
                    echo $rows['ticket_trackcode'];
                    ?>
                </td>
                <td class="cell"><?php
                     $priority = $rows['pname'];
                    if ($priority == 'Low') echo "<span class='badge bg-primary cel-primaryblue'>$priority</span>";
                    elseif($priority == 'Medium') echo "<span class='badge bg-warning'>$priority</span>";
                    else echo "<span class='badge bg-danger'>$priority</span>";
                    ?>
                    </td>
                <td class="cell"><?php echo date('d-M-Y',strtotime($rows['create_date'])) ; ?></td>
                <td class="cell cel-action">
                    <a href="<?php echo $viewTicket?>?id=<?php echo $rows['id']?>" class="btn-sm app-btn-secondary">View</i></a>
                </td>
            </tr>
        <?php
 endforeach;
 } ?>
        </tbody>
    </table>
						    </div><!--//app-card-body-->

						</div><!--//app-card-->
	                </div>

                </div><!--//row-->

		    </div><!--//container-fluid-->
	    </div><!--//app-content-->



<?php include "../../cel-plugins/library/includes/app/footer.php"?>
