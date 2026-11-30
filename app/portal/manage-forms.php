<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";
checkstlogin();
maintain($link);
if(isset($_GET['st'])) {
    $st = mysqli_query($link, "update irp92_forms set status=1  where id = '" . $_GET['id'] . "'");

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
    $stp = mysqli_query($link,"update irp92_forms set status=0  where id = '".$_GET['id']."'");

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
    <title><?php echo "$pageTitle" ?></title>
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
                        <span class="badge cel-bgprimary" style="float: right;">Add New</span>
                        <div class="app-card-body p-3 p-lg-4">
                            <h4 class="stats-type mb-1"><?php echo $breadcrumb; ?></h4>
                            <?php
                            $chk = mysqli_query($link, "select * from irp92_forms");
                            $count = mysqli_num_rows($chk);
                            ?>
                            <div class="stats-figure"><?php echo htmlentities($count) ?></div>
                        </div><!--//app-card-body-->
                        <a class="app-card-link-mask d-none" href="#" data-bs-toggle="modal" data-bs-target="#createnew"></a>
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
                                        $query = mysqli_query($link, "select * from irp92_forms");
                                        foreach ($query as $rows):
                                            $i++;
                                            ?>
                                            <tr class="text-center">
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $rows['form_name']?></td>
                                                <td> <?php echo $rows['form_desc']; ?></td>
                                                <td><?php if( $rows['status']==0) echo '<div class="badge bg-danger">Not active</div>'; else echo '<div class="badge bg-success">Active</div>';?></td>
                                        <td>
                                           <?php
                                         $id=$rows['id'];
                                         $stats = $rows['status'];
                                            if($stats==1) echo "<a href='manage-forms.php?id=$id&stp=stop' onClick=\"return confirm('Do you want to disable form ".$rows['form_name']."?')\" class='badge bg-danger'><i class='fa fa-stop'></i> Stop</a>"; else echo "<a href='manage-forms.php?id=$id&st=start' onClick=\"return confirm('Do you want to enable form ".$rows['form_name']."?')\" class='badge bg-primary'><i class='fa fa-play'></i> Start</a>";
                                           ?>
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
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title text-capitalize" id="createNewStaff">add new staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-5">
                    <form class="auth-form login-form" name="myform" method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="fname" class="form-label">Firstname</label>
                                <input type="text" class="form-control" id="fname" name="fname" placeholder="Mark"
                                       required>
                            </div>
                            <div class="col-md-6">
                                <label for="lname" class="form-label">Lastname</label>
                                <input type="text" class="form-control" id="lname" name="lname" placeholder="Okon"
                                       required>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="dselect" class="form-label">Department</label>
                            <select class="form-select" id="dselect" name="dselect">
                                <option value="">Select Department</option>
                                <?php $query = mysqli_query($link, "select * from irp92_department");
                                foreach ($query as $row):
                                    ?>
                                    <option value="<?php echo $row['id'] ?>"><?php echo $row['dept_name']; ?></option>

                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="user@example.invalid"
                                       required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="09037377373"
                                       required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input check" type="radio" name="exampleRadios"
                                           id="setpassword" onclick="show1()" value="1" checked>
                                    <label class="form-check-label" for="exampleRadios1">
                                        Set new staff password
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input check" type="radio" name="exampleRadios"
                                           id="setpassword" onclick="show2()" value="2">
                                    <label class="form-check-label" for="exampleRadios2">
                                        Allow staff to set password
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3" id="enterpassword">
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" size="40" name="row_password" id="password"
                                       placeholder="Password"
                                       aria-label="Password" aria-describedby="password">
                                <div class="input-group-append">
                                    <button type="button" class="input-group-text btn btn-primary py-2 cel-bgprimary"
                                            id="password" onClick="randomPassword(10);" tabindex="2">Generate
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 py-3">
                                <div class="form-check">
                                    <input class="form-check-input cel-primary" type="checkbox" value=""
                                           onclick="shwpass()">
                                    <label class="form-check-label">
                                        Show password
                                    </label>
                                </div>
                            </div><!--//col-6-->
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
    <script>
        function shwpass() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        //    Random password
        function randomPassword(length) {
            var chars = "abcdefghijklmnopqrstuvwxyz!@#$%^&*()-+<>ABCDEFGHIJKLMNOP1234567890";
            var pass = "";
            for (var x = 0; x < length; x++) {
                var i = Math.floor(Math.random() * chars.length);
                pass += chars.charAt(i);
            }
            myform.row_password.value = pass;
        }

        function show1() {
            document.getElementById('enterpassword').style.display = 'block';
        }

        function show2() {
            document.getElementById('enterpassword').style.display = 'none';
        }
    </script>
    <?php include "../../cel-plugins/library/includes/app/footer.php" ?>
