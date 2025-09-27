<?php 

session_start();

include('Connection.php');

if (isset($_POST['btnSlogin']))
{
	$email=$_POST['txtSemail'];
	$password=$_POST['txtSpassword'];

	$check="SELECT * from Staff where Email = '$email' AND Password='$password' ";
	$query=mysqli_query($connection,$check);
	$count=mysqli_num_rows($query);

	if ($count>0) 
		{
			$array=mysqli_fetch_array($query);
			$sid=$array['StaffID'];
			$sfname=$array['FirstName'];
			$slname=$array['LastName'];
			$semail=$array['Email'];

			$_SESSION['sid']=$sid;
			$_SESSION['sfname']=$sfname;
			$_SESSION['slname']=$slname;
			$_SESSION['semail']=$semail;

			echo "<script>window.alert('Login Successfully!')</script>";
			echo "<script>window.location='Dashboard.php'</script>";
		}
	else
		{
			echo "<script>window.alert('Login Failed.')</script>";
			echo "<script>window.location='StaffLogin.php'</script>";
		}		
	}

 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>NextGen Staff Login</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@500&display=swap" rel="stylesheet">
</head>
<div class="admin">
<body>
<div class="container">
	<form action="StaffLogin.php" method="POST">
		<p>NextGen</p>
		
		<div class="inputbox">
			<input type="email" name="txtSemail" placeholder="Email" required/>
			<i class='bx bxs-envelope'></i>
	    </div>
		
		<div class="inputbox">
			<input type="password" name="txtSpassword" placeholder="Password" required/>
			<i class='bx bxs-lock-alt'></i>
	    </div>

	    <div class="g-recaptcha" data-sitekey="6LeIM1wlAAAAAKK_BxdURzwGgm0-TSSO1bn0u7EN"></div>
		
		<button type="submit" name="btnSlogin" class="btn">Login</button>

		<div class="register">
			<span>Don't have an account? <a href="Staff.php">Register</a></span>
		</div>
	</form>
</div>
</body>
</div>
</html>