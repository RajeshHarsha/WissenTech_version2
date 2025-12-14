<?php
 use PHPMailer\PHPMailer\PHPMailer;
 use PHPMailer\PHPMailer\Exception;
 require 'PHPMailer-master/src/Exception.php';
 require 'PHPMailer-master/src/PHPMailer.php';
 require 'PHPMailer-master/src/SMTP.php';
class mail {
    public $to;
    public $subject;
    public $txt;
  
    function __construct($to, $subject, $txt) {
      $this->$to = $to;
      $this->$subject = $subject;
      $this->$txt = $txt;
      $this->sentmail();
    }
    function get_to() {
      return $this->to;
    }
    function get_subject() {
      return $this->subject;
    }
    function get_txt() {
        return $this->txt;
      }
     
  function sentmail(){
    global $to, $subject, $body;
$mail = new PHPMailer();
$mail->IsSMTP();
$mail->Mailer = "smtp";

$mail->SMTPDebug  = false;  
$mail->SMTPAuth   = TRUE;
$mail->SMTPSecure = "tls";
$mail->Port       = 587;
$mail->Host       = "tls://smtp.gmail.com";
$mail->Username   = "dvvkishore0@gmail.com";
$mail->Password   = "zmxziimjvotdmruc";

$mail->IsHTML(false);
$mail->ContentType = 'text/plain'; 
$mail->AddAddress($to);
$mail->SetFrom("wissentechnologies.k@gmail.com", "Wissen_Tech");
// $mail->AddReplyTo("reply-to-email@domain", "reply-to-name");
// $mail->AddCC("cc-recipient-email@domain", "cc-recipient-name");
$mail->Subject = $subject;

$mail->Body = ($body); 
//$mail->MsgHTML($txt); 
if(!$mail->Send()) {
//   echo "Error while sending Email.";
  var_dump($mail);
} else {
//   echo "We have received your request. Our team will reach you soon.";
}
  }
}
?>