<?php
include "../../cel-plugins/library/config/functions.php";
include "../../cel-plugins/library/config/properties.php";
include "../../cel-plugins/library/PHPMailer/mailer.php";
checkstlogin();
maintain($link);
$email = " ";
$phone = " ";


if (isset($_POST['create'])) {
    $staff_id = $_SESSION['id'];
    $status = 1;
//    $key = password_hash(rand(0,1000), PASSWORD_DEFAULT);
    $key = md5(rand(0, 1000));
    $fname = mysqli_real_escape_string($link, $general_config->validate($_POST['fname']));
    $lname = mysqli_real_escape_string($link, $general_config->validate($_POST['lname']));
    $dselect = mysqli_real_escape_string($link, $general_config->validate($_POST['dselect']));
    $rselect = mysqli_real_escape_string($link, $general_config->validate($_POST['rselect']));
    $email = mysqli_real_escape_string($link, $general_config->validate($_POST['email']));
    $phone = mysqli_real_escape_string($link, $general_config->validate($_POST['phone']));
    $sendlink = mysqli_real_escape_string($link,$general_config->validate($_POST['exampleRadios']));
    $chk = mysqli_query($link, "select * from irp92_users where email = '$email'");
    $chk2 = mysqli_query($link, "select * from irp92_users where phone = '$phone'");
    // Allow +, - and . in phone number
    $filtered_phone_number = filter_var($phone, FILTER_SANITIZE_NUMBER_INT);
    // Remove "-" from number
    $phone_to_check = str_replace("-", "", $filtered_phone_number);
// Remove all illegal characters from email
    $email_check = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (mysqli_num_rows($chk) > 0) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Email already used, please correct and try again");
})
</script>';
    }
    elseif (mysqli_num_rows($chk2) > 0) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Phone already used, please correct and try again");
})
</script>';
    }
    elseif (preg_match("/([%\$#\*]+)/", $fname)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Invalid firstname, please correct and try again");
})
</script>';
    }
    elseif (empty($fname)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide firstname");
})
</script>';
    }
    elseif (preg_match("/([%\$#\*]+)/", $lname)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Invalid lastname, please correct and try again");
})
</script>';
    }
    elseif (empty($lname)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide lastname");
})
</script>';
    }
    elseif (strlen($phone_to_check) < 11 || strlen($phone_to_check) > 11) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Phone number must be 11 digists, please correct and try again");
})
</script>';
    }
    elseif (empty($phone)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide phone number");
})
</script>';
    }
    elseif ($email_check == false) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Invalid email, please correct and try again");
})
</script>';
    }
    elseif (empty($email)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide email");
})
</script>';
    }
    elseif (empty($dselect)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide department");
})
</script>';
    }
    elseif (empty($rselect)) {
        $msg = '<script type="text/javascript">

$(document).ready(function() {
  swal.fire("Error", "Please provide department");
})
</script>';
    }

    else {

        if($sendlink = 2) {
$general_config->userRegEmail($site, $sitemail, $mail, $email, $fname, $lname, $siteurl, $key);
    }
// Generate Avatar
        $nameFirstChar = $fname[0];
    $target_path = createAvatarImage($nameFirstChar);

           $password = $_POST['row_password'];
       $passhash = sha1($password);
        $query = mysqli_query($link, "insert into irp92_users(firstname,lastname,email,phone,password,department_id,acc_role,avatar,acc_status,createdby, secret_key) values('$fname','$lname','$email','$phone','$passhash','$dselect','$rselect','$target_path','$status','$staff_id','$key')");

        if ($query) {

            $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Success",
     text: "User created successfully",
     icon: "success",
    
      
  })
})
</script>';
        }
        else {
            $msg = '<script type="text/javascript">
$(document).ready(function() {
  swal.fire({
      title: "Error",
     text: "Failure creating user! Try again.",
     icon: "error",
     showConfirmButton: true
      
  })
})
</script>';
        }
    }
}
if (isset($_GET['id'])) {

    $deleteimg = mysqli_query($link, "select * from irp92_users where id ='".$_GET['id']."' limit 1");

    $row = $deleteimg->fetch_assoc();



}

if (isset($_GET['del']) && file_exists($row['avatar'])){


    $query = mysqli_query($link, "delete from irp92_users where id ='" .$_GET['id']."'");


    if ($query){

        unlink($row['avatar']);

        $msg = "<script>$(document).ready(function() {
toastr.success('User deleted successfully.')          
        })</script>";
    }

else
    $msg =  "<script>$(document).ready(function() {
toastr.error('Error deleting user.')  
        
        })</script>";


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
                            $role = 2;
                            $chk = mysqli_query($link, "select * from irp92_users");
                            $count = mysqli_num_rows($chk);
                            ?>
                            <div class="stats-figure"><?php echo htmlentities($count) ?></div>
                        </div><!--//app-card-body-->
                        <a class="app-card-link-mask" href="#" data-bs-toggle="modal" data-bs-target="#createnew"></a>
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
<table id="example" class="table app-table-hover "  style="width:100%" title="Open Tickets">
                                        <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Fullname</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 0;
                                        $query = mysqli_query($link, "select irp92_users.*, irp92_department.dept_name as deptname from irp92_users left join irp92_department on irp92_users.department_id = irp92_department.id");
                                        foreach ($query as $rows):
                                            $i++;
                                            ?>
                                            <tr class="text-center">
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $rows['firstname'] . ' ' . $rows['lastname'] ?></td>
                                                <td> <?php echo $rows['email']; ?></td>
                                                <td> <?php
                                                    if ($rows['acc_role'] == 1) echo 'Admin';
                                                    else echo 'Staff'; ?></td>
                                                <td><?php echo $rows['deptname']; ?></td>
                                                   <td>
                                                    <a href="view-profile.php?id=<?php echo $rows['id'] ?>" class="btn-sm app-btn-secondary"><i class="bi bi-eye"></i></a>
                                                    <a data-fancybox data-type="iframe" href="edit-profile.php?id=<?php echo $rows['id'] ?>" class="btn-sm app-btn-secondary fancybox"><i class="bi bi-pencil"></i></a>
                                                    <a href="manage-users.php?id=<?php echo $rows['id'] ?>&del=delete" class="btn-sm app-btn-secondary" onClick="return confirm('Are you sure, you want to delete <?php echo $rows['firstname'] ?> ?')"><i class="bi bi-trash"></i></a>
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
                        <div class="row mb-3" >
                               <div class="col-md-6">
                            <label for="rselect" class="form-label">Role</label>
                            <select class="form-select" id="rselect" name="rselect">
                                <option value="">Select User Role</option>
                                <option value="1">Admin</option>
                                <option value="2">Staff</option>
                            </select>
                        </div>
                               <div class="col-md-6">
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
                                    <label class="form-check-label" for="setpassword">
                                        Set new staff password
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input check" type="radio" name="exampleRadios"
                                           id="setpassword" onclick="show2()" value="2">
                                    <label class="form-check-label" for="setpassword">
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
