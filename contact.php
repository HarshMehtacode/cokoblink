<?php
include("includes/header.php");
include("includes/db.php");

if(isset($_POST['send'])){

$name=mysqli_real_escape_string($conn,$_POST['name']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$phone=mysqli_real_escape_string($conn,$_POST['phone']);
$message=mysqli_real_escape_string($conn,$_POST['message']);

$query="INSERT INTO contact_messages
(name,email,phone,message)
VALUES
('$name','$email','$phone','$message')";

mysqli_query($conn,$query);

echo "<script>alert('Message sent successfully');</script>";

}
?>

<section class="contact-form-section">

<div class="container">

<div class="contact-title">

<h1>Contact Us</h1>

<p>
Let us know how we can improve your shopping experience,
or ask any questions about your order.
</p>

</div>

<form method="POST">

<div class="row">

<input type="text"
name="name"
placeholder="Name"
required>

<input type="email"
name="email"
placeholder="E-mail"
required>

</div>

<input type="text"
name="phone"
placeholder="Phone Number"
required>

<textarea
name="message"
placeholder="Message"
required></textarea>

<button type="submit" name="send">
SEND MESSAGE
</button>

</form>

</div>

</section>



<section class="contact-info">

<div class="container info-container">

<div class="left-image">

<img src="assets/images/thrth.jpg">

</div>

<div class="right-details">

<div class="detail">

<h3>Phone No:</h3>

<p>+91 7211150519</p>

</div>


<div class="detail">

<h3>✉ Email:</h3>

<p>support@cokoblink.com</p>

<p>Other Enquiries:harsh15220@gmail.com</p>

</div>


<div class="detail">

<h3>Address:</h3>

<p>
 From Jamnagar city , Gujrat -India.
</p>

</div>

</div>

</div>

</section>

<?php include("includes/footer.php"); ?>