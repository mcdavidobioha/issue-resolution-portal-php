<?php
//Include database configuration file
include('../../cel-plugins/library/config/database.php');
session_start();
    if (isset($_POST["department_id"])) {
        //Get all state data
        $department_id = $_POST['department_id'];
        $query = "SELECT * FROM irp92_staff WHERE department_id  = '$department_id' 
	ORDER BY id ASC";
        $run_query = mysqli_query($link, $query);

        //Count total number of rows
        $count = mysqli_num_rows($run_query);

        //Display states list
        if ($count > 0) {
            echo '<option value="">Select Staff</option>';
//            while ($row = mysqli_fetch_array($run_query)) {
                foreach ($run_query as $row):
                $staff_id = $row['id'];
                $staff_name = $row['firstname'].''.$row['lastname'];
                if ($staff_id == $_SESSION['id']) echo '<option value="">Staff Not Available</option>';
                 else echo "<option value='$staff_id'>$staff_name</option>";
            endforeach;
        } else {
            echo '<option value="">Staff Not Available</option>';
        }
    }


?>
