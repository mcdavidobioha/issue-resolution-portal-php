<?php
ob_start();
include 'database.php';
 session_start();



//AutoLogout
$inactive = 20000;
if(isset($_SESSION['timeout']) ) {
$session_life = time() - $_SESSION['timeout'];

if($session_life > $inactive) {
    
    session_unset();
session_destroy();
    }
}
$_SESSION['timeout'] = time();

// check user login
function checkstlogin()
{
    if ( empty($_SESSION['id']) ) {
        header("location:../../login.php?go_to=" . $_SERVER['REQUEST_URI']);
    }
}
function adlogin(){
    if ( empty($_SESSION['adlogin']) ) {
        header("location:../../login.php");
    }
}

//Generate Avatar on user registration
function createAvatarImage($string){

    $imageFilePath = "../../cel-plugins/dist/cel-app/images/users/".$string . ".png";

    //base avatar image that we use to center our text string on top of it.
    $avatar = imagecreatetruecolor(60,60);

    $bg_color = imagecolorallocate($avatar, 211, 211, 211);

    imagefill($avatar,0,0,$bg_color);
    $avatar_text_color = imagecolorallocate($avatar, 0, 0, 0);
	// Load the gd font and write
    $font = imageloadfont('../../cel-plugins/library/gd-files/gd-font.gdf');
    imagestring($avatar, $font, 10, 10, $string, $avatar_text_color);

    imagepng($avatar, $imageFilePath);

    imagedestroy($avatar);

    return $imageFilePath;
}

//Form validation


//Check if maintenance is enabled

function maintain($link)
{
    $maint = mysqli_query($link, "select * from irp92_settings");

    $rows = $maint->fetch_assoc();

    if ($rows['maintenance'] == 1 && !isset($_SESSION['adlogin'])) {

        header("location:../../maintenance.php");

    }

}
//Check if maintenance is disabled
function checkmaintain($link){

$maint = mysqli_query($link, "select * from irp92_settings");

$rows = $maint->fetch_assoc();
if ($rows['maintenance'] == 0 ){
 header("location:../../index.php");
    }
}


//deny access if no referrer
function notfound(){
     if(!isset($_SERVER['HTTP_REFERER'])){

 header("location:../../app/404.php");

 }
}

//deny access if no referrer
function notfoundhome(){
     if(!isset($_SERVER['HTTP_REFERER'])){

 header("location:404.php");

 }
}
$general_config = new generalConfig();

class generalConfig {

    function validate($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = strip_tags($data);
  $data = htmlspecialchars($data);
  return $data;
}

function trackCode(){
           $length = 3;
   $code =     substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'),1,$length).'-'.random_int(10000, 10000000);
   return $code;
}

function fileKey(){

        $key = md5(rand(0, 100));

        return $key;
}
function userRegEmail($site, $sitemail, $mail,$email, $fname,$lname, $siteurl, $key){
         require_once __DIR__."/../PHPMailer/mailer.php";
   require_once __DIR__."/../config/properties.php";

   $subject = 'IRP ACCOUNT ACTIVATION';

        $date = date("D M j, G:i:s, T Y");;
// Email Variables
        $mail->Subject = $subject;
        $mail->setFrom($sitemail, $site); // From email and name
        $mail->addAddress($email); // to email and name
        //$mail->isHTML(true);
        $mail->msgHTML("
    Hello $fname $lname,
    <br>
    <br>  \n
  IRP ACCOUNT ACTIVATION
<br>
<br> \n
Account creation was successful, kindly reset password to gain access to account through this link $siteurl.reset-password.php?email=$email&secret_key=$key
<br>
<br> \n
Thank you

"); //Read an HTML
$mail->send();
}

function formTicketEmail($site, $sitemail, $mail, $email, $track_code, $siteurl){


                $subject = 'TICKET CREATION SUCCESSFUL';
                $date = date("D M j, G:i:s, T Y");;
                $mail->Subject = $subject;
                $mail->setFrom($sitemail, $site); // From email and name
                $mail->addAddress($sitemail); // to email and name
                $mail->isHTML(true);
                $mail->msgHTML("
   
    <br>  \n
   Hello,
<br>
<br> \n
This is to notify you, that your ticket has been created on $date and your tracking number is 
<br>
<br> \n
<span class='badge bg-celprimary' role='alert'>$track_code</span>
<br>
<br> \n
We will contact you within 24 hrs of creating this ticket or you can simply track ticket via $siteurl

"); //Read an HTML
                $mail->send();
}

public function ticketEmail($link, $mail , $site, $sitemail, $track_code, $siteurl, $email){

     $users = $link->query( "select * from irp92_users");
        foreach ($users as $record):
                $users_email = $record['email'];
                $mail->addBCC($users_email);
            endforeach;
            $subject = 'TICKET CREATION ALERT';
            $date = date("D M j, G:i:s, T Y");
            $url = $siteurl.'app/portal/open-ticket';
            $mail->Subject = $subject;
//            $mail->addAddress($api_email);
            $mail->addAddress($email);
            $mail->setFrom($sitemail, $site); // From email and name
            $mail->isHTML(true);
            $mail->msgHTML("
<br>  \n TICKET CREATION ALERT
<br>
<br> \n
This is to notify your Ticket with tracking code $track_code was created on $date.
<br>
<br>
 You can view ticket via $url. Thank you

"); //Read an HTML

            $mail->send();
  return $users;
    }
}


?>

