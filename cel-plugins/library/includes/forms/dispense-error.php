<?php
include "cel-plugins/library/config/database.php";
include "cel-plugins/library/config/functions.php";
include "cel-plugins/library/config/properties.php";

if (isset($_POST['dispenseform'])){


    $formTitle = $breadcrumb;
    $formDesc = $descText;
    $formId = 1;
    $status = 1;
    $priority = 3;
    $wallet = $_POST['walletid'];
    $card6 = $_POST['card6'];
    $card4 = $_POST['card4'];
    $amt = $_POST['amount'];
    $date = $_POST['doc'];
    $file = $_FILES['file']['name'];
    $comm = $_POST['comment'];



    move_uploaded_file($_FILES["file"]["tmp_name"], "cel-plugins/dist/cel-app/images/uploads/forms/" . $_FILES["file"]["name"]);

    $query = mysqli_query($link, "insert into irp92_tickets(tickte_name,form_desc,form_id,ticket_status,ticket_priority,wallet_id,card_first,card_last,amount,ticket_date,ticket_file,ticket_comment) values('$formTitle','$formDesc','$formId','$status','$priority','$wallet','$card6','$card4','$amt','$date','$file','$comm')");


 }

?>
