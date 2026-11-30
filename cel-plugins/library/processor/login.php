<?php
session_start();





$loginParam = new  loginEmail();
class loginEmail{

       function validate($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = strip_tags($data);
  $data = htmlspecialchars($data);
  return $data;
}

 function out(){


     $access = 'app/portal/';
        // Check if the user is already logged in, if yes then redirect him to homepage
if(!empty($_SESSION['id'] )){
//header("location: $access");
    session_unset();
    session_destroy();
}

}

 function checkLogin(){


     $access = 'app/portal/';
        // Check if the user is already logged in, if yes then redirect him to homepage
if(!empty($_SESSION['stlogin'] ) && !empty($_GET['location'])){
header("location: $access");}
elseif (!empty($_SESSION['adlogin']) && !empty($_GET['location'])) {
    header("location:$access");
}
elseif (!empty($_SESSION['wlogin']) && !empty($_GET['location'])){
    header("location:$access");
}

}

    public function sendEmail($mail, $site, $email, $sitemail,$fname, $siteurl){

   require_once __DIR__."/../PHPMailer/mailer.php";
   require_once __DIR__."/../config/properties.php";


   //Send Email notification
                    $subject = 'IRP LOGIN CONFIRMATION';
                    /******Email Variables*****/
                    $date = date("D M j, G:i:s, T Y");
                    $mail->Subject = $subject;
                    /***** Email phpmailer global variables*****/
                    $mail->setFrom($sitemail, $site); // From email and name
                    $mail->addAddress($email); // to email and name
                    $mail->isHTML(true);
                    $mail->msgHTML("Hello $fname, <br><br> \n IRP LOG IN CONFIRMATION <br><br> \n Please be informed that your IRP account was accessed at $date. <br><br> \n if you didn't log into your IRP account at this time, kinldy log in and reset your password via $siteurl"); //Read an HTML

//        $mail->send();
    }


    public function passResetEmail($mail, $site, $email, $sitemail,$fname, $siteurl,$key){

             require_once __DIR__."/../PHPMailer/mailer.php";
   require_once __DIR__."/../config/properties.php";


   //Send Email notification
                    $subject = 'IRP PASSWORD RESET';
                    /******Email Variables*****/
                    $date = date("D M j, G:i:s, T Y");
                    $mail->Subject = $subject;
                    /***** Email phpmailer global variables*****/
                    $mail->setFrom($sitemail, $site); // From email and name
                    $mail->addAddress($email); // to email and name
                    $mail->isHTML(true);
                    $mail->msgHTML("Hello $fname,  <br>
    <br>\n
   IRP PASSWORD RESET
<br>
<br>
Kindly reset your password {$siteurl}reset-password.php?email=$email&secret_key=$key
<br> \n
<br> \n
You requested a password reminder on $date .if you make this request, kinldy contact Issue Resolution Portal support via $siteurl"); //Read an HTML


    }


}

?>
