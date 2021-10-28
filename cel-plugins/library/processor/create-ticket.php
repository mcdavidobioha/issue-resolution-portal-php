<?php

$create_ticket = new createTicket();

class createTicket {



public function ticketEmail($link, $mail , $site, $sitemail, $track_code, $siteurl, $api_email){

     $users = $link->query( "select * from irp92_users");
        foreach ($users as $record):
                $email = $record['email'];
                $mail->addBCC($email);
            endforeach;
            $subject = 'TICKET CREATION ALERT';
            $date = date("D M j, G:i:s, T Y");
            $url = $siteurl.'app/portal/open-ticket';
            $mail->Subject = $subject;
//            $mail->addAddress($api_email);
            $mail->addAddress($api_email);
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
