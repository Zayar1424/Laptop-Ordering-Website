<?php 	

session_start();
include('Connection.php');

if (isset($_POST['btnCReg'])) 
{
	$cfrname=$_POST['txtCfname'];
	$csrname=$_POST['txtCsname'];
	$cremail=$_POST['txtCemail'];
	$crphone=$_POST['txtCphone'];
	$crpassword=$_POST['txtCpassword'];

	$checkemail="SELECT * from Customers where Email = '$cremail'";
		$result=mysqli_query($connection,$checkemail);
		$count=mysqli_num_rows($result);

		if ($count>0) 
		{
			echo "<script>window.alert('Email already exist! Please register again.')</script>";
			echo "<script>window.location='Account.php'</script>";
		}
		else
		{
			$insert="INSERT into Customers(FirstName,Surname,PhoneNumber,Email,Password) VALUES('$cfrname','$csrname','$crphone','$cremail','$crpassword')";
			$reginsert=mysqli_query($connection,$insert);
			if ($reginsert) 
			{
				echo "<script>window.alert('Registered successfully.')</script>";
				echo "<script>window.location='Account.php'</script>";
			}
		}
}

if (isset($_POST['btnClogin']))
{
	$email=$_POST['txtCloginemail'];
	$password=$_POST['txtCloginpassword'];

	$check="SELECT * from Customers where Email = '$email' AND Password='$password'";
	$query=mysqli_query($connection,$check);
	$count=mysqli_num_rows($query);

	if ($count>0) 
		{
			$array=mysqli_fetch_array($query);
			$cid=$array['CustomerID'];
			$cfname=$array['FirstName'];
			$csname=$array['SurName'];
			$cemail=$array['Email'];

			$_SESSION['cid']=$cid;
			$_SESSION['cfname']=$cfname;
			$_SESSION['csname']=$csname;
			$_SESSION['cemail']=$cemail;

			echo "<script>window.alert('Login Successfully!')</script>";
			echo "<script>window.location='HomePage.php'</script>";
		}
	else
		{
			echo "<script>window.alert('Login Failed.')</script>";
			echo "<script>window.location='Account.php'</script>";
		}	
}		

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>NextGen | My Account</title>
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



	<div class="account-page">
		<div class="head-content">
			<div class="head-col1">
		
			<img src="images/img9.png">
		
		</div>

		<div class="head-col1">
			<div class="form-container">
			<div class="form-btn">
				<span id="clicklogin">Login</span>
				<span id="clickreg">Register</span>
				<hr id="indicator">
			</div>

			<form id="LoginForm" action="Account.php" method="POST">
				<input type="email" name="txtCloginemail" placeholder="Email" required/>
				<input type="password" name="txtCloginpassword" placeholder="Password" required/>
				<button type="submit" name="btnClogin" class="btn-account">Login</button>
			</form>

			<form id="RegForm" action="Account.php" method="POST">
				<input type="text" name="txtCfname" placeholder="Enter First Name" required/>
				<input type="text" name="txtCsname" placeholder="Enter Surname" required/>
				<input type="text" name="txtCphone" placeholder="Enter Phone Number" required/>
				<input type="email" name="txtCemail" placeholder="Enter Email" required/>
				<input type="text" name="txtCpassword" placeholder="Enter Password" required/>
				<button type="submit" name="btnCReg" class="btn-account">Register</button>
			</form>

			</div>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!---Js For Form--->

<script type="text/javascript">
	$("#clicklogin").click(function(){
			$("#LoginForm").css('margin-left','300px');
			$("#RegForm").css('margin-left','300px');
			$("#indicator").css('margin-left','-100px');
		})
	$("#clickreg").click(function(){
			$("#LoginForm").css('margin-left','0px');
			$("#RegForm").css('margin-left','0px');
			$("#indicator").css('margin-left','0px');
		})
	// var LoginForm = document.getElementByID('LoginForm');
	// var RegForm = document.getElementByID('RegForm');
	// var indicator = document.getElementByID('indicator');

	// function register(){
	// 	RegForm.style.transform = "translateX(0px)";
	// 	LoginForm.style.transform = "translateX(0px)";
	// }

	// function login(){
	// 	RegForm.style.transform = "translateX(300px)";
	// 	LoginForm.style.transform = "translateX(300px)";
	// }
</script>

</body>
</html>