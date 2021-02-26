<?php
include "../../cel-plugins/library/config/database.php";
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";
session_start();
if (empty($_SESSION['stlogin'])) {
    header('location:login.php');
}
if (isset($_POST['create'])){
    $staff_id= $_SESSION['id'];
    $status = 1;
   $title = mysqli_real_escape_string($link, trim(strip_tags($_POST['title'])));
    $doc = mysqli_real_escape_string($link, strip_tags(trim($_POST['doc'])));
    $priority =mysqli_real_escape_string($link, strip_tags(trim($_POST['priority'])));
    $comment =mysqli_real_escape_string( $link,strip_tags(trim($_POST['comment'])));
    $countfiles = count($_FILES['files']['name']);

    for ($i = 0; $i < $countfiles; $i++) {

        $files = $_FILES['files']['name'][$i];
        move_uploaded_file($_FILES["files"]["tmp_name"][$i], "../../cel-plugins/dist/cel-app/images/uploads/forms/".$files);
    }
          $query = mysqli_query($link, "insert into irp92_tickets(user_id,tickte_name,ticket_status,ticket_priority,ticket_date,ticket_file,ticket_comment) values('$staff_id','$title','$status','$priority','$doc','$files','$comment')");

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
toastr.success("Ticket created successfully")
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
toastr.error("Failure creating ticket, try again.")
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
      <style>

    .Filelist img {
      padding: 8px;
      max-width: 100px;
    }
  </style>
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
            <div class="row g-4 settings-section">
                <div class="col-12 col-md-8">
                    <div class="app-card app-card-settings shadow-sm p-4">

                        <div class="app-card-body">
                            <form class="settings-form" method="post" enctype="multipart/form-data">
                                <div class=" mb-3">
                                     <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control form-control-sm" name="title" id="title"
                                           placeholder="Ticket Title" required>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                             <label for="doc" class="form-label">Date of error</label>
                                            <input class="form-control" type="date" id="doc" name="doc" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
 <label for="priority" class="form-label">Priority</label>
                                            <select class="form-select" id="priority"
                                                    aria-label="Priority" name="priority" required>
                                                <option selected>Select priority</option>
                                                <?php $cel_priority = mysqli_query($link, "select * from irp92_priority");
                                                while ($prt = mysqli_fetch_array($cel_priority)) {
                                                    ?>
                                                    <option value="<?php echo $prt['pcode']; ?>"><?php echo $prt['pname']; ?></option>
                                                <?php } ?>
                                            </select>


                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                     <label for="comment" class="form-label">Comments (optional)</label>
                                    <textarea class="form-control" placeholder="Type case description..."
                                              id="comment" style="height: 100px" name="comment" required maxlength="300"></textarea>
                                     <div id="the-count">
                                        <span id="current">0</span>
                                         <span id="maximum">/ 300</span>
                                     </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="py-2 form-label">Optional upload</label>
                                    <div class="field" align="left">
                                        <label class="file">
                                            <input type="file" id="files" name="files[]" multiple
                                                   aria-label="File browser example" class="custom-file-input">
                                            <span class="file-custom"></span>
                                        </label>
                                    </div>
                                </div>


                                <div class="d-flex justify-content-end py-3">
                                <button type="submit"
                                        class="btn app-btn-primary cel-bgprimary" name="create">Continue
                                </button>
                                </div>
                            </form>
                        </div><!--//app-card-body-->

                    </div><!--//app-card-->
                </div>
                <div class="col-12 col-md-4">
                    <div class="app-card app-card-stat shadow-sm">
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1">Total Tickets</h4>
                            <?php
                            $ot = mysqli_query($link, "select * from irp92_tickets where dept_id = '".$_SESSION['stlogin']."'");
                             $count = mysqli_num_rows($ot);
                            ?>
                            <div class="stats-figure"><?php echo $count ?></div>
                        </div><!--//app-card-body-->

                    </div><!--//app-card-->
                </div>
            </div><!--//row-->

        </div><!--//container-fluid-->
    </div><!--//app-content-->
    <!--create ticket-->

    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
