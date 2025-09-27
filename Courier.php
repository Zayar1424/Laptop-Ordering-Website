<?php  
session_start();
include('Connection.php');

$sfname=$_SESSION['sfname'];
$slname=$_SESSION['slname'];
$semail=$_SESSION['semail'];

if (!isset($_SESSION['sid'])) 
{
	echo "<script>window.alert('Please Login Again')</script>";
	echo "<script>window.location='StaffLogin.php'</script>";
}

if (isset($_POST['btnCouSubmit'])) 
{
	$Couname=$_POST['txtcouname'];
	$Couemail=$_POST['txtcouemail'];
	$Couphone=$_POST['txtcouphone'];

	$check="SELECT * from Couriers where CourierName = '$Couname'";
		$result=mysqli_query($connection,$check);
		$count=mysqli_num_rows($result);

		if ($count>0) 
		{
			echo "<script>window.alert('Courier already exist.')</script>";
			echo "<script>window.location='Courier.php'</script>";
		}
		else
		{
			$insert="INSERT into Couriers(CourierName,Email,PhoneNumber) VALUES('$Couname','$Couemail','$Couphone')";
			$run=mysqli_query($connection,$insert);
			if ($run) 
			{
				echo "<script>window.alert('Saved successfully.')</script>";
				echo "<script>window.location='Courier.php'</script>";
			}
		}
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Couriers</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<div class="admin-panel">
<body>
	<div id="mySide-nav" class="side-nav">
		<p class="logo">NextGen</p>
		<a href="Dashboard.php">Dashboard</a>
		<a href="Product.php">Products</a>
		<a href="Brand.php">Brands</a>
		<a href="Supplier.php">Suppliers</a>
		<a href="Purchase.php">Purchases</a>
		<a href="Order.php">Orders</a>
		<a href="Courier.php">Couriers</a>
		<a href="Delivery.php">Deliveries</a>
		<a href="Township.php">Townships</a>
		<a href="StaffLogin.php">Log Out <i class='bx bx-log-out'></i></a>
	</div>

	<div id="main">
		<div class="top">
			<div class="top-col">
			<span class="nav1">&#9776; Couriers</span>	
			<span class="nav">&#9776; Couriers</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="site-table">

		<div class="container3">
		<form action="Courier.php" method="POST">
		<table>
		<tr>
		<td><label>Courier Name</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtcouname" placeholder="" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Email</label></td>
		<td>
			<div class="inputbox3">
			<input type="email" name="txtcouemail" placeholder="" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Phone</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtcouphone" placeholder="" required/>
			</div>
		</td>
		</tr>

	 	</table>

		<button type="submit" name="btnCouSubmit" class="btn3">Add</button>

		</form>
		</div>

		<div class="table3">
				<div class="contentbox">
					<p>Courier Lists</p>
					<br>
					<div class="scroll1">
					<table>
						<tr>
							<th>ID</th>
							<th>Name</th>
							<th>Email</th>
							<th>Phone</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT * FROM Couriers";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$couid=$data['CourierID'];
				$couname=$data['CourierName'];
				$Email=$data['Email'];
				$Phone=$data['PhoneNumber'];
				echo "<tr>";
					echo "<td>$couid</td>";
					echo "<td>$couname</td>";
					echo "<td>$Email</td>";
					echo "<td>$Phone</td>";
					echo "<td>
					<a href='CourierUpdate.php?COUID=$couid' id='up'>Update</a>
					</td>";
				echo "</tr>";
			}
						 ?>
					</table>
				</div>
				</div>
			</div>
	</div>
	</div>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

	<script type="text/javascript">
		$(".nav").click(function(){
			$("#mySide-nav").css('width','-70px');
			$("#main").css('margin-left','0');
			$(".container3").css('margin-left','450px');
			$(".nav").css('display','none');
			$(".nav1").css('display','block');
		})

		$(".nav1").click(function(){
			$("#mySide-nav").css('width','280px');
			$("#main").css('margin-left','280px');
			$(".container3").css('margin-left','320px');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
		})
	</script>
</body>
</div>
</html>