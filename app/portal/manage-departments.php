<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";
checkstlogin();
maintain($link);
if (isset($_POST['create'])){
    $deptname = validate($_POST['name']);
    $deptdesc = validate($_POST['desc']);
    $status = 1;

    $query = mysqli_query($link, "insert into irp92_department(dept_name, dept_description, status) values ('$deptname','$deptdesc','$status')");
    if ($query){
         $msg = "<script>$(document).ready(function() {
toastr.success('Department created successfully.')          
        })</script>";
    }
    else{
         $msg = "<script>$(document).ready(function() {
toastr.error('Failure creating deparment.')          
        })</script>";
    }
}

if(isset($_GET['st'])) {
    $st = mysqli_query($link, "update irp92_department set status=1  where id = '" . $_GET['id'] . "'");

    if ($st) {
        $msg = "<script>$(document).ready(function() {
toastr.success('Form enabled successfully.')          
        })</script>";
    }else {
      $msg =  "<script>$(document).ready(function() {
toastr.error('Error enabling form.')          
        })</script>";
    }
}
if(isset($_GET['stp']))
{
    $stp = mysqli_query($link,"update irp92_department set status=0  where id = '".$_GET['id']."'");

    if ($stp){
         $msg = "<script>$(document).ready(function() {
toastr.success('Form disabled successfully.')          
        })</script>";
    }
else{
       $msg =  "<script>$(document).ready(function() {
toastr.error('Error disabling form.')          
        })</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $pageTitle ?></title>
    <?php include "../../cel-plugins/library/includes/app/head.php" ?>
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
                    <div class="app-card app-card-stat shadow-sm">
                        <span class="badge cel-bgprimary" style="float: right;">Create New</span>
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1"><?php echo 'Departments' ?></h4>
                            <?php
                            $chk = mysqli_query($link, "select * from irp92_department");
                            $count = mysqli_num_rows($chk);
                            ?>
                            <div class="stats-figure"><?php echo htmlentities($count) ?></div>
                        </div><!--//app-card-body-->
                        <a class="app-card-link-mask " href="#" data-bs-toggle="modal" data-bs-target="#createnew"></a>
                    </div><!--//app-card-->
                </div><!--//col-->
            </div><!--//row-->
            <?php
            if (isset($msg))
                echo $msg;
            ?>
            <div class="row g-4 settings-section">
                <div class="col-12 col-md-12">
                    <div class="app-card app-card-orders-table shadow-sm mb-5">

                        <div class="app-card-body py-3 px-3">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="example" class="table table-hover display  pb-30">
                                        <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 0;
                                        $query = mysqli_query($link, "select * from irp92_department");
                                        foreach ($query as $rows):
                                            $i++;
                                            ?>
                                            <tr class="text-center">
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $rows['dept_name']?></td>
                                                <td> <?php echo $rows['dept_description']; ?></td>
                                                <td><?php if( $rows['status']==0) echo '<div class="badge bg-danger">Not active</div>'; else echo '<div class="badge bg-success">Active</div>';?></td>
                                        <td>
                                           <?php
                                         $id=$rows['id'];
                                         $stats = $rows['status'];
                                            if($stats==1) echo "<a href='manage-forms.php?id=$id&stp=stop' onClick=\"return confirm('Do you want to disable form ".$rows['dept_name']."?')\" class='badge bg-danger'><i class='fa fa-stop'></i> Disable</a>"; else echo "<a href='manage-forms.php?id=$id&st=start' onClick=\"return confirm('Do you want to enable form ".$rows['dept_name']."?')\" class='badge bg-primary'><i class='fa fa-play'></i> Enable</a>";
                                           ?>
                                            <a class="px-2"><i class="bi bi-pen text-danger" ></i></a>
                                            <a class="px-2"> <i class="bi  bi-trash text-danger"></i></a>
                                        </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div><!--//app-card-body-->

                    </div><!--//app-card-->
                </div>

            </div><!--//row-->

        </div><!--//container-fluid-->
    </div><!--//app-content-->

    <!--Quick Ticket Modal -->
    <div class="modal fade" id="createnew" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
         aria-labelledby="createNewStaff" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title text-capitalize" id="createNewStaff">Create new department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-5">
                    <form class="auth-form login-form" method="post">
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">Department Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="ICT department"
                                       required>
                            </div>
                             <div class="col-md-12 mb-3">
                                <label for="lname" class="form-label">Department Description</label>
                                <textarea class="form-control" id="desc" name="desc" style="height: 100px;" placeholder="this is for .."
                                          required></textarea>
                            </div>
                        <div class="modal-footer border-bottom-0 py-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary cel-bgprimary" name="create">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
