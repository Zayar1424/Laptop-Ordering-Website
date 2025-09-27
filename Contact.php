<?php 	

session_start();
include('Connection.php');

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>NextGen | Contact</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<script src="https://kit.fontawesome.com/0b0dd10713.js" crossorigin="anonymous"></script>
</head>
<body>
	<div class="header">
	<div class="navbar">
		<div class="logo1">
			<a href="HomePage.php"><p>NextGen</p></a>
		</div>

		<nav>
			<ul>
				<li><a href="HomePage.php">Home</a></li>
				<li><a href="ProductDisplay.php">Products</a></li>
				<li><a href="About.php">About</a></li>
				<li><a href="Contact.php">Contact</a></li>
				<li><a href="Account.php">My Account</a></li>
			</ul>
		</nav>
		<a href="ShoppingCart.php"><i class="fa-solid fa-basket-shopping"></i></a>
		
	</div>

	</div>

	<div class="contact-container">
	<div class="contact-row">
		<div class="col-left">
			<div class="contact-title">
				<h2>Get In Touch</h2>
				<p>
					Our dedicated support team is here to assist you every step of the way. Have questions about our products or services? Need help with your order? Don't hesitate to reach out to us via phone or email. We are committed to providing prompt and personalized assistance to ensure your satisfaction.
				</p>
			</div>
			<div class="info">
				<div class="icongroup">
					<div class="icon">
						<i class="fa-solid fa-phone"></i>
					</div>
					<div class="detail">
						<span>Phone</span>
						<span>+00 110 111 00</span>
					</div>
				</div>
					<div class="icongroup">
					<div class="icon">
						<i class="fa-solid fa-envelope"></i>
					</div>
					<div class="detail">
						<span>Email</span>
						<span>info@nextgen.com</span>
					</div>
				</div>
			</div>
		</div>
	

		<div class="col-right">
			<form action="Contact.php" method="POST" class="contact-form">
				<div class="contact-input">
					<input type="text" name="txtemail" placeholder="Email" required/>
				</div>
				<div class="contact-input">
					<textarea type="text" name="txtmessage" placeholder="Say Something" required/></textarea>
				</div>
				<div class="contact-input">
					<button name="btnContact" class="btn8">Send Message</button>
				</div>
			</form>
		</div>
	</div>
	</div>

	<div class="footer">
		
		<div class="footer-row">

			<div class="footer2">
				<h3>Useful Links</h3>
				<ul>
					<li><a href="ProductDisplay.php">Products</a></li>
                    <li><a href="About.php">About</a></li>
                    <li><a href="Contact.php">Contact</a></li>
                    <li><a href="Account.php">My Account</a></li>
				</ul>
			</div>
			<div class="footer1">
				<div class="footer1-content">
					<div class="logo1">
					<a href="HomePage.php"><p>NextGen</p></a>
					</div>
				</div>
				<div class="footer1-content">
					<div class="info">
				<div class="icongroup">
					<div class="icon">
						<i class="fa-solid fa-phone"></i>
					</div>
					<div class="detail">
						<span>Phone</span>
						<span>+00 110 111 00</span>
					</div>
				</div>
					<div class="icongroup">
					<div class="icon">
						<i class="fa-solid fa-envelope"></i>
					</div>
					<div class="detail">
						<span>Email</span>
						<span>info@nextgen.com</span>
					</div>
				</div>
			</div>
				</div>
			</div>
</div>
<hr>
<div class="last">
		<span class="copy">
			&copy;2023 NextGen, Inc. All Right Reserved |
		</span>
		<span class="media">
			<a href=""><i class="fa-brands fa-facebook"></i></a>
			<a href=""><i class="fa-brands fa-instagram"></i></a>
			<a href=""><i class="fa-brands fa-linkedin"></i></a>
			<a href=""><i class="fa-brands fa-square-twitter"></i></a>
		</span>
		
</div>
	</div>

</body>
</html>