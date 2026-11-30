<?php
//Send Email notification
                    $subject = 'IRP LOGIN CONFIRMATION';
                    /******Email Variables*****/
                    $name = $site;
                    $date = date("D M j, G:i:s, T Y");
                    $from = $sitemail;
                    $mail->Subject = "$subject";
                    /***** Email phpmailer global variables*****/
                    $mail->setFrom("$from", "$name"); // From email and name
                    $mail->addAddress("$email"); // to email and name
                    $mail->isHTML(true);
                    $mail->msgHTML("Hello $fname, <br><br> \n IRP LOG IN CONFIRMATION <br><br> \n Please be informed that your IRP account was accessed at $date. <br><br> \n if you didn't log into your IRP account at this time, kinldy log in and reset your password via http://127.0.0.1:8000/"); //Read an HTML
                    $mail->send();
?>
