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
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin Dashboard</title>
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
			<span class="nav1">&#9776; Dashboard</span>	
			<span class="nav">&#9776; Dashboard</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="dash-head">
			<div class="box">
				<p><?php 	

					$select="SELECT * FROM Products";
					$query=mysqli_query($connection,$select);
					$count=mysqli_num_rows($query);

					echo "$count";

				 ?><br><span>Products</span></p>
			</div>

			<div class="box">
				<p><?php 	

					$select="SELECT * FROM Suppliers";
					$query=mysqli_query($connection,$select);
					$count=mysqli_num_rows($query);

					echo "$count";

				 ?><br><span>Suppliers</span></p>
			</div>

			<div class="box">
				<p><?php 	

					$select="SELECT * FROM Orders";
					$query=mysqli_query($connection,$select);
					$count=mysqli_num_rows($query);

					echo "$count";

				 ?><br><span>Orders</span></p>
			</div>
		</div>

		<div class="dash-table">
			<div class="table1">
				<div class="contentbox">
					<p>Staff Lists</p>
					<br>
					<div class="scroll">
					<table>
						<tr>
							<th>ID</th>
							<th>First Name</th>
							<th>Last Name</th>
							<th>Phone</th>
							<th>Address</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT * FROM Staff";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$sid=$data['StaffID'];
				$sfname=$data['FirstName'];
				$slname=$data['LastName'];
				$sphone=$data['PhoneNumber'];
				$saddress=$data['Address'];

				echo "<tr>";
					echo "<td>$sid</td>";
					echo "<td>$sfname</td>";
					echo "<td>$slname</td>";
					echo "<td>$sphone</td>";
					echo "<td>$saddress</td>";
					echo "<td>

					<a href='StaffUpdate.php?SID=$sid' id='up'>Update</a>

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
			$(".nav").css('display','none');
			$(".nav1").css('display','block');
		})

		$(".nav1").click(function(){
			$("#mySide-nav").css('width','280px');
			$("#main").css('margin-left','280px');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
		})
	</script>

</body>
</div>
</html>