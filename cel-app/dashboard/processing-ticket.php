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
  <script language="javascript" type="text/javascript">
        var popUpWin = 0;

        function popUpWindow(URLStr, left, top, width, height) {
            if (popUpWin) {
                if (!popUpWin.closed) popUpWin.close();
            }
            popUpWin = open(URLStr, 'popUpWin', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width=' + 600 + ',height=' + 600 + ',left=' + left + ', top=' + top + ',screenX=' + left + ',screenY=' + top + '');
        }

    </script>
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
                                $status = 2;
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
                  <th class="cell">Remarks</th>
                <th class="cell">Priority</th>
                <th class="cell">Creation Date</th>
                <th class="cell"></th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 0;
        $query = mysqli_query($link,"select irp92_tickets.*, irp92_priority.pname, irp92_ticketremarks.tremarks from irp92_tickets left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.pcode left join irp92_ticketremarks on irp92_tickets.id=irp92_ticketremarks.ticket_id where irp92_tickets.ticket_status = '$status' order by irp92_tickets.id ASC  ");
//        while ($rows = mysqli_fetch_array($query)){
foreach ($query as $rows):
        $i++;
        ?>
            <tr class="text-center">
                <td class="cell"><?php echo $i ?></td>
                <td class="cell text-capitalize"><?php echo $rows['tickte_name'] ?></td>
                <td class="cell">  <?php
                    $text = $rows['tremarks'];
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
                    elseif($priority == 'Medium') echo "<span class='badge bg-warning'>$priority</span>";
                    else echo "<span class='badge bg-danger'>$priority</span>";
                    ?>
                    </td>
                <td class="cell"><?php echo date('d-M-Y',strtotime($rows['create_date'])) ; ?></td>
                <td class="cell cel-action">
                    <a href="<?php echo $viewTicket?>?id=<?php echo $rows['id']?>" class="btn-sm app-btn-secondary">View</i></a>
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


<!--        <script>-->
<!--         $(document).ready(function () {-->
<!--      $('.dele').click( function (e) {-->
<!--  e.preventDefault();-->
<!---->
<!--  var id = $(this).parent('a').attr('id');-->
<!---->
<!--  swal.fire({-->
<!--    title: "Are you sure?",-->
<!--    text: "You will not be able to recover this imaginary file!",-->
<!--    type: "warning",-->
<!--    showCancelButton: true,-->
<!--    confirmButtonColor: "#DD6B55",-->
<!--    confirmButtonText: "Yes, delete it!",-->
<!--    cancelButtonText: "No, cancel plx!",-->
<!--    closeOnConfirm: false,-->
<!--    closeOnCancel: false-->
<!--  },-->
<!--    function (data) {-->
<!--      if (data) {-->
<!--        $.ajax({-->
<!--          type: 'POST',-->
<!--          url: 'open-ticket.php',-->
<!--          data: {-->
<!--              id:id-->
<!--          },-->
<!--          success: function (data) {-->
<!--            swal("Deleted!", "Your imaginary file has been deleted.", "success");-->
<!--          },-->
<!--          error: function (data) {-->
<!--            swal("NOT Deleted!", "Something blew up.", "error");-->
<!--          }-->
<!--        });-->
<!--      } else {-->
<!--        swal("Cancelled", "Your imaginary file is safe :)", "error");-->
<!--      }-->
<!--    });-->
<!---->
<!--  return false;-->
<!--});-->
<!---->
<!--         })-->
<!--        </script>-->
<?php include "../../cel-plugins/library/includes/app/footer.php"?>
