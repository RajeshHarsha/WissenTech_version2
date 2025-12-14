<?php

include 'components/connect.php';
include 'components/mail.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
}

if(isset($_POST['submit'])){

   $name = $_POST['name']; 
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $qual = $_POST['qual']; 
   $qual = filter_var($qual, FILTER_SANITIZE_STRING);
   $email = $_POST['email']; 
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number']; 
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $msg = $_POST['msg']; 
   $msg = filter_var($msg, FILTER_SANITIZE_STRING);

   $select_contact = $conn->prepare("SELECT * FROM `contact` WHERE name = ? AND qualification = ? AND email = ? AND number = ? AND message = ?");
   $select_contact->execute([$name, $qual, $email, $number, $msg]);
   if($select_contact->rowCount() > 0){
      $message[] = 'message sent already!';
   }else{
       // send email
   $body= sprintf("NAME :: ". $name ."\n"."Qualification :: ". $qual ."\n"."Phone Number :: ". $number ."\n"."Email Id :: ". $email) ;
   //$body = wordwrap($body,300);
   $to = "kesava.kishore.wissen@gmail.com";
   $subject = "New Student Alert";
   
   new mail($to,$subject,$body);


      $insert_message = $conn->prepare("INSERT INTO `contact`(name, qualification, email, number, message) VALUES(?,?,?,?,?)");
      $insert_message->execute([$name, $qual, $email, $number, $msg]);
      $message[] = 'We have received your request. Our team will reach you soon.! &#128522';
      $msg = wordwrap($msg,70);
   }

  

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>contact</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- contact section starts  -->

<section class="contact">

   <div class="row">
      <div id="comp-l8lso46i" class="comp-l8lso46i WzbAF8 focus-within">
          <ul class="no-bullets" mpGTIt focus-within aria-label="Social Bar" >
             <li id="dataItem-l8lso49s-comp-l8lso46i" class="O6KwRn"><a data-testid="linkElement" href="https://www.instagram.com/" target="_blank" rel="noreferrer noopener" class="oRtuWN"><wow-image id="img_0_comp-l8lso46i" class="HlRz5e YaS0jR" data-image-info="{&quot;containerId&quot;:&quot;dataItem-l8lso49s-comp-l8lso46i&quot;,&quot;displayMode&quot;:&quot;fill&quot;,&quot;imageData&quot;:{&quot;width&quot;:200,&quot;height&quot;:200,&quot;uri&quot;:&quot;40898a93cfff4578b1779073137eb1b4.png&quot;,&quot;name&quot;:&quot;&quot;,&quot;displayMode&quot;:&quot;fill&quot;}}" data-bg-effect-name="" data-has-ssr-src="" style="--wix-img-max-width:max(200px, 100%)" data-src="https://static.wixstatic.com/media/40898a93cfff4578b1779073137eb1b4.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/40898a93cfff4578b1779073137eb1b4.png"><img alt="Instagram" fetchpriority="high" src="https://static.wixstatic.com/media/40898a93cfff4578b1779073137eb1b4.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/40898a93cfff4578b1779073137eb1b4.png" style="width: 39px; height: 39px; object-fit: cover;"></wow-image></a></li>
             <li id="dataItem-l8lso4a3-comp-l8lso46i" class="O6KwRn"><a data-testid="linkElement" href="https://www.facebook.com/" target="_blank" rel="noreferrer noopener" class="oRtuWN"><wow-image id="img_1_comp-l8lso46i" class="HlRz5e YaS0jR" data-image-info="{&quot;containerId&quot;:&quot;dataItem-l8lso4a3-comp-l8lso46i&quot;,&quot;displayMode&quot;:&quot;fill&quot;,&quot;imageData&quot;:{&quot;width&quot;:200,&quot;height&quot;:200,&quot;uri&quot;:&quot;aebe5b6fd55f471a936c72ff2c8289d7.png&quot;,&quot;name&quot;:&quot;&quot;,&quot;displayMode&quot;:&quot;fill&quot;}}" data-bg-effect-name="" data-has-ssr-src="" style="--wix-img-max-width:max(200px, 100%)" data-src="https://static.wixstatic.com/media/aebe5b6fd55f471a936c72ff2c8289d7.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/aebe5b6fd55f471a936c72ff2c8289d7.png"><img alt="Facebook" fetchpriority="high" src="https://static.wixstatic.com/media/aebe5b6fd55f471a936c72ff2c8289d7.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/aebe5b6fd55f471a936c72ff2c8289d7.png" style="width: 39px; height: 39px; object-fit: cover;"></wow-image></a></li>
             <li id="dataItem-l8lso4a4-comp-l8lso46i" class="O6KwRn"><a data-testid="linkElement" href="https://www.twitter.com/" target="_blank" rel="noreferrer noopener" class="oRtuWN"><wow-image id="img_2_comp-l8lso46i" class="HlRz5e YaS0jR" data-image-info="{&quot;containerId&quot;:&quot;dataItem-l8lso4a4-comp-l8lso46i&quot;,&quot;displayMode&quot;:&quot;fill&quot;,&quot;imageData&quot;:{&quot;width&quot;:200,&quot;height&quot;:200,&quot;uri&quot;:&quot;aeb686ff41244d85bc1232fcf7325ec0.png&quot;,&quot;name&quot;:&quot;&quot;,&quot;displayMode&quot;:&quot;fill&quot;}}" data-bg-effect-name="" data-has-ssr-src="" style="--wix-img-max-width:max(200px, 100%)" data-src="https://static.wixstatic.com/media/aeb686ff41244d85bc1232fcf7325ec0.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/aeb686ff41244d85bc1232fcf7325ec0.png"><img alt="Twitter" fetchpriority="high" src="https://static.wixstatic.com/media/aeb686ff41244d85bc1232fcf7325ec0.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/aeb686ff41244d85bc1232fcf7325ec0.png" style="width: 39px; height: 39px; object-fit: cover;"></wow-image></a></li>
             <li id="dataItem-l8lso4a44-comp-l8lso46i" class="O6KwRn focus-within"><a data-testid="linkElement" href="https://www.youtube.com/" target="_blank" rel="noreferrer noopener" class="oRtuWN focus-within"><wow-image id="img_3_comp-l8lso46i" class="HlRz5e YaS0jR" data-image-info="{&quot;containerId&quot;:&quot;dataItem-l8lso4a44-comp-l8lso46i&quot;,&quot;displayMode&quot;:&quot;fill&quot;,&quot;imageData&quot;:{&quot;width&quot;:200,&quot;height&quot;:200,&quot;uri&quot;:&quot;a1fed5f687844a6e8f42e017f71dfcb4.png&quot;,&quot;name&quot;:&quot;&quot;,&quot;displayMode&quot;:&quot;fill&quot;}}" data-bg-effect-name="" data-has-ssr-src="" style="--wix-img-max-width:max(200px, 100%)" data-src="https://static.wixstatic.com/media/a1fed5f687844a6e8f42e017f71dfcb4.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/a1fed5f687844a6e8f42e017f71dfcb4.png"><img alt="YouTube" fetchpriority="high" src="https://static.wixstatic.com/media/a1fed5f687844a6e8f42e017f71dfcb4.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/a1fed5f687844a6e8f42e017f71dfcb4.png" style="width: 39px; height: 39px; object-fit: cover;"></wow-image></a></li>
             <li id="dataItem-la42qxy5-comp-l8lso46i" class="O6KwRn"><a data-testid="linkElement" href="https://wa.me/919533068069" target="_blank" rel="noreferrer noopener" class="oRtuWN"><wow-image id="img_4_comp-l8lso46i" class="HlRz5e YaS0jR" data-image-info="{&quot;containerId&quot;:&quot;dataItem-la42qxy5-comp-l8lso46i&quot;,&quot;displayMode&quot;:&quot;fill&quot;,&quot;imageData&quot;:{&quot;width&quot;:201,&quot;height&quot;:201,&quot;uri&quot;:&quot;11062b_708ed96dfeaf4cdb82d8a2299d7625dc~mv2.png&quot;,&quot;name&quot;:&quot;&quot;,&quot;displayMode&quot;:&quot;fill&quot;}}" data-bg-effect-name="" data-has-ssr-src="" style="--wix-img-max-width:max(201px, 100%)" data-src="https://static.wixstatic.com/media/11062b_708ed96dfeaf4cdb82d8a2299d7625dc~mv2.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/11062b_708ed96dfeaf4cdb82d8a2299d7625dc~mv2.png"><img alt="" fetchpriority="high" src="https://static.wixstatic.com/media/11062b_708ed96dfeaf4cdb82d8a2299d7625dc~mv2.png/v1/fill/w_39,h_39,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/11062b_708ed96dfeaf4cdb82d8a2299d7625dc~mv2.png" style="width: 39px; height: 39px; object-fit: cover;"></wow-image></a></li>
           </ul>
       </div>
      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>

      <form action="" method="post">
         <h3>Get in touch</h3>
         <input type="text" placeholder="enter your name" required maxlength="100" name="name" class="box">
         <input type="text" placeholder="enter your highest qualification" required maxlength="25" name="qual" class="box">
         <input type="email" placeholder="enter your email" required maxlength="100" name="email" class="box">
         <input type="number" min="0" max="9999999999" placeholder="enter your number" required maxlength="10" name="number" class="box">
         <textarea name="msg" class="box" placeholder="enter your message" required cols="30" rows="10" maxlength="1000"></textarea>
         <input type="submit" value="send message" class="inline-btn" name="submit">
      </form>

   </div>

   <div class="box-container">

      <div class="box">
         <i class="fas fa-phone"></i>
         <h3>phone number</h3>
         <a href="tel:1234567890">+91 8977719323</a>
         <a href="tel:1112223333">+91 9533068069</a>
      </div>

      <div class="box">
         <i class="fas fa-envelope"></i>
         <h3>email address</h3>
         <a href="wissentechnologies.k@gmail.com">wissentechnologies.k@gmail.com</a>
      </div>

      <div class="box">
         <i class="fas fa-map-marker-alt"></i>
         <h3>office address</h3>
         <a href="https://goo.gl/maps/SehSVyVwtGTNqD2i7">CBM Compound, Asilmetta, Near Timpany School, Visakhapatnam, Andhara Pradesh 530003 </a>
      </div>


   </div>

</section>

<!-- contact section ends -->

<?php include 'components/footer.php'; ?>  

<!-- custom js file link  -->
<script src="js/script.js"></script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DVW1ZLBK2M">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-DVW1ZLBK2M');
</script>   
</body>
</html>