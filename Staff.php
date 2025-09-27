<?php 	

include('Connection.php');

if (isset($_POST['btnSReg'])) 
{
	$sfname=$_POST['txtSfname'];
	$slname=$_POST['txtSlname'];
	$PhoneNo=$_POST['txtSphone'];
	$Address=$_POST['txtSaddress'];
	$Role=$_POST['txtSrole'];
	$Email=$_POST['txtSemail'];
	$Password=$_POST['txtSpassword'];

	$checkemail="SELECT * from Staff where Email = '$Email'";
		$result=mysqli_query($connection,$checkemail);
		$count=mysqli_num_rows($result);

		if ($count>0) 
		{
			echo "<script>window.alert('Email already exist! Please register again.')</script>";
			echo "<script>window.location='Staff.php'</script>";
		}
		else
		{
			$insert="INSERT into Staff(FirstName, LastName, PhoneNumber, Address, Role, Email, Password) VALUES('$sfname','$slname','$PhoneNo','$Address', '$Role','$Email','$Password')";
			$reginsert=mysqli_query($connection,$insert);
			if ($reginsert) 
			{
				echo "<script>window.alert('Registered successfully.')</script>";
				echo "<script>window.location='StaffLogin.php'</script>";
			}
		}
}

 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>NextGen Staff Register</title>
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
	<form action="Staff.php" method="POST">
		<p>NextGen</p>
		
		<div class="inputbox2">
			<input type="text" name="txtSfname" placeholder="Enter First Name" required/>
		</div>

		<div class="inputbox2">
			<input type="text" name="txtSlname" placeholder="Enter Last Name" required/>
		</div>

		<div class="inputbox2">
			<input type="text" name="txtSphone" placeholder="Phone Number" required/>
		</div>

		<div class="inputbox2">
			<input type="text" name="txtSaddress" placeholder="Address" required/>
		</div>

		<div class="inputbox2">
			<input type="email" name="txtSemail" placeholder="Email" required/>
		</div>
		
		<div class="inputbox2">
			<input type="password" name="txtSpassword" placeholder="Password" required/>
		</div>

		<div class="inputbox2">
			<div class="role">
			<label>Choose Role:</label>
			<select name="txtSrole">
				<option>Admin</option>
				<option>Manager</option>
			</select>
			</div>
		</div>

		<!-- <div class="g-recaptcha" data-sitekey="6LeIM1wlAAAAAKK_BxdURzwGgm0-TSSO1bn0u7EN"></div> -->
		
		<button type="submit" name="btnSReg" class="btn2">Register</button>
		
		<div class="login">
			<span>Already have an account? <a href="StaffLogin.php">Login</a></span>
		</div>
		
	</form>
</div>
</body>
</div>
</html>