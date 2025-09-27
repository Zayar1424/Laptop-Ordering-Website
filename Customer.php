<?php 

include('Connection.php');

if (isset($_POST['btnCReg'])) 
{
	$cfname=$_POST['txtCfname'];
	$csname=$_POST['txtCsname'];
	$cemail=$_POST['txtCemail'];
	$cphone=$_POST['txtCphone'];
	$cpassword=$_POST['txtCpassword'];

	$checkemail="SELECT * from Customers where Email = '$cemail'";
		$result=mysqli_query($connection,$checkemail);
		$count=mysqli_num_rows($result);

		if ($count>0) 
		{
			echo "<script>window.alert('Email already exist! Please register again.')</script>";
			echo "<script>window.location='Customer.php'</script>";
		}
		else
		{
			$insert="INSERT into Customers(FirstName,Surname,PhoneNumber,Email,Password) VALUES('$cfname','$csname','$cphone','$cemail','$cpassword')";
			$reginsert=mysqli_query($connection,$insert);
			if ($reginsert) 
			{
				echo "<script>window.alert('Registered successfully.')</script>";
				echo "<script>window.location='CustomerLogin.php'</script>";
			}
		}
}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@500&display=swap" rel="stylesheet">
</head>
<div class="admin">
<body>
	<div class="container2">
	<form action="Customer.php" method="POST">
		<p>NextGen</p>

		<div class="inputbox2">
		<input type="text" name="txtCfname" placeholder="Enter First Name" required/>
	</div>

		<div class="inputbox2">
		<input type="text" name="txtCsname" placeholder="Enter Surname" required/>
	</div>

		<div class="inputbox2">
		<input type="text" name="txtCphone" placeholder="Enter Phone Number" required/>
	</div>

		<div class="inputbox2">
		<input type="text" name="txtCemail" placeholder="Enter Email" required/>
	</div>

		<div class="inputbox2">
		<input type="text" name="txtCpassword" placeholder="Enter Password" required/>
	</div>

	<!-- <div class="g-recaptcha" data-sitekey="6LeIM1wlAAAAAKK_BxdURzwGgm0-TSSO1bn0u7EN"></div> -->

		<button type="submit" name="btnCReg" class="btn2">Register</button>

		<div class="login">
			<span>Already have an account? <a href="CustomerLogin.php">Login</a></span>
		</div>
	</form>
</div>
</body>
</div>
</html>