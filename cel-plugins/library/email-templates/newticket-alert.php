<?php
        $subject = 'TICKET CREATION ALERT';
        $name = $site;
        $date = date("D M j, G:i:s, T Y");;
        $from = $sitemail;
// Email Variables
        $mail->Subject = "$subject";
        $mail->setFrom("$from", "$name"); // From email and name
        $mail->addAddress("$email"); // to email and name
        //$mail->isHTML(true);
        $mail->msgHTML("
    Hello $fname $lname,
    <br>
    <br>  \n
   TICKET CREATION ALERT
<br>
<br> \n
A was created on  $date.
<br>
<br> \n
Login to view ticket and take action

"); //Read an HTML
$mail->send();
?>
