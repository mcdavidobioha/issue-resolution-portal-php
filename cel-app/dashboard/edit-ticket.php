<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";
session_start();
if (empty($_SESSION['stlogin'])) {
    header('location:login.php');
}
 if(!isset($_SERVER['HTTP_REFERER'])){

 header('location:../404.php');}

if (isset($_POST['edit'])){
      $id = intval($_GET['id']);
    $staff_id= $_SESSION['id'];
    $date = date( 'd-m-Y h:i:s A', time () );;
    $title = $_POST['title'];
    $doc = $_POST['doc'];
    $priority =$_POST['priority'];
    $comment = $_POST['comment'];
    $files = array_filter($_FILES['files']['name']);

      $total_count = count($_FILES['files']['name']);
    for ($i = 0; $i < $total_count; $i++) {

        $files = $_FILES['files']['name'][$i];
move_uploaded_file($_FILES["files"]["tmp_name"][$i], "../../cel-plugins/dist/cel-app/images/uploads/forms/".$files);
    }

          $query = mysqli_query($link, "update irp92_tickets set user_id = '$staff_id', tickte_name = '$title',ticket_priority = '$priority',ticket_date = '$doc',ticket_file = '$files',ticket_comment ='$comment', lastUpdate='$date' where id ='$id'");
          if ($query == 1){
              $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Success",
//     text: "Ticket created successfully",
//     icon: "success",
//     showConfirmButton: false
//      
//  })
toastr.success("Ticket modified successfully")
})
</script>';
          }

else {
     $msg = '<script type="text/javascript">
$(document).ready(function() {
//  swal.fire({
//      title: "Error",
//     text: "Ticket creation failed! Try again.",
//     icon: "error",
//     showConfirmButton: false
//      
//  })
toastr.error("Failure modifying ticket, try again.")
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
    <script language="javascript" type="text/javascript">
    function f2() {
        window.close();
    }

    ser

    function f3() {
        window.print();
    }
</script>
</head>

<body class="app">

<?php include "../../cel-plugins/library/includes/app/top-nav.php" ?>
 <div class="loading" id="loader">Loading</div>
<div class="app-wrapper">

    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">

            <h1 class="app-page-title"><?php echo $breadcrumb; ?></h1>
            <hr class="mb-4">

            <div class="row g-4 mb-4 d-flex justify-content-center">
                <div class="col-6 col-lg-3">

                </div><!--//col-->
            </div><!--//row-->
 <?php
                                    if (isset($msg)) echo $msg;
                                    ?>
            <div class="row g-4 settings-section d-flex justify-content-center">
                <div class="col-12 col-md-8">
                    <div class="app-card app-card-settings shadow-sm p-4">
 <?php
                                $id = intval($_GET['id']);
                                $query = mysqli_query($link, "select irp92_tickets.*, irp92_transferredticket.trans_date as trdate, irp92_priority.pname, irp92_ticketstatus.tstatus_name as tsname from irp92_tickets left join irp92_transferredticket on irp92_tickets.trans_status=irp92_transferredticket.trans_status left join irp92_priority on irp92_tickets.ticket_priority=irp92_priority.id left join irp92_ticketstatus on irp92_tickets.ticket_status=irp92_ticketstatus.id where irp92_tickets.id = '$id'");
                                $rows = mysqli_fetch_array($query);
                                ?>
                        <div class="app-card-body">
                            <form class="settings-form" method="post" enctype="multipart/form-data">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control form-control-sm" name="title" id="title"
                                           placeholder="Ticket Title" value="<?php echo $rows['tickte_name']; ?>">
                                    <label for="title">Title</label>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input class="form-control" type="date" id="doc" name="doc" value="<?php echo $rows['ticket_date']; ?>">
                                            <label for="doc">Date of error</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">

                                            <select class="form-select" id="priority"
                                                    aria-label="Priority" name="priority">
                                                <option>Edit Priority</option>
                                                <?php $cel_priority = mysqli_query($link, "select * from irp92_priority");
                                                while ($prt = mysqli_fetch_array($cel_priority)) {
                                                    ?>

                                                    <option value="<?php echo $prt['pcode']; ?>" selected><?php echo $prt['pname']; ?></option>
                                                <?php } ?>
                                            </select>

                                            <label for="priority">Priority</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" placeholder="Leave a comment here"
                                              id="floatingTextarea2" style="height: 100px" name="comment">
                                        <?php echo $rows['ticket_comment']; ?>
                                    </textarea>
                                    <label for="floatingTextarea2">Comments (optional)</label>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                    <span class="btn cel-primaryblue  text-white bg-primary fileinput-button">
            <span>Optional upload</span>
            <input type="file" name="files[]" id="files" class="form-control form-file" multiple accept="image/jpeg, image/png, image/gif,"><br />
        </span>
                                        <output id="Filelist"></output>
                                    </div>
                                    <div class="col-md-6">
                                           <?php

                                    $img = $rows['ticket_file'];
                                    if ($img){

                                    ?>
                                        <a class="btn btn-primary cel-primaryblue text-white" href="../../cel-plugins/dist/cel-app/images/uploads/forms/<?php echo $img?>" data-lightbox="<?php echo $img?>" data-title="<?php echo $rows['tickte_name'].' '.'Image'?>">View <i
                                                    class="bi bi-image"></i></a>
                                        <?php }  ?>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end btn-group py-3">
                                    <button type="button" class="btn btn-secondary" onclick="f2()">Close</button>
                                <button type="submit"
                                        class="btn app-btn-primary cel-bgprimary" name="edit" >Continue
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
