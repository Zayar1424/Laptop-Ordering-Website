<?php 

session_start();

include('Connection.php');

if (isset($_POST['btnClogin']))
{
	$email=$_POST['txtCemail'];
	$password=$_POST['txtCpassword'];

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
			echo "<script>window.location='ProductDisplay.php'</script>";
		}
	else
		{
			echo "<script>window.alert('Login Failed.')</script>";
		if (isset($_SESSION['loginError'])) 
		{
			$counterror=$_SESSION['loginError'];
			if ($counterror==1) 
			{
				$_SESSION['loginError']=2;
				echo "<script>window.alert('Login Failed(Attemp2)')</script>";
			}
			elseif ($counterror==2) 
			{
				$_SESSION['loginError']=3;
				echo "<script>window.alert('Login Failed(Attemp3)')</script>";
				echo "<script>window.location='Timer.php'</script>";
			}

		}
		else
		{
			$_SESSION['loginError']=1;
			echo "<script>window.alert('Login Failed(Attemp1)')</script>";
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
<div class="container">
<form action="CustomerLogin.php" method="POST">
	<p>NextGen</p>

	<div class="inputbox">
	<input type="email" name="txtCemail" placeholder="Email" required/>
	<i class='bx bxs-envelope'></i>
	</div>

	<div class="inputbox">
	<input type="password" name="txtCpassword" placeholder="Password" required/>
	<i class='bx bxs-lock-alt'></i>
 	</div>

 	<div class="g-recaptcha" data-sitekey="6LeIM1wlAAAAAKK_BxdURzwGgm0-TSSO1bn0u7EN"></div>

	<button type="submit" name="btnClogin" class="btn">Login</button>

	<div class="register">
			<span>Don't have an account? <a href="Customer.php">Register</a></span>
		</div>
</form>
</div>
</body>
</div>
</html>