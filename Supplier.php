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

if (isset($_POST['btnSpSubmit'])) 
{
	$Sname=$_POST['txtspname'];
	$Semail=$_POST['txtspemail'];
	$Sphone=$_POST['txtspphone'];
	$Saddress=$_POST['txtspaddress'];

	$check="SELECT * from Suppliers where SupplierName = '$Sname'";
		$result=mysqli_query($connection,$check);
		$count=mysqli_num_rows($result);

		if ($count>0) 
		{
			echo "<script>window.alert('Supplier already exist.')</script>";
			echo "<script>window.location='Supplier.php'</script>";
		}
		else
		{
			$insert="INSERT into Suppliers(SupplierName,Email,PhoneNumber,Address) VALUES('$Sname','$Semail','$Sphone','$Saddress')";
			$run=mysqli_query($connection,$insert);
			if ($run) 
			{
				echo "<script>window.alert('Saved successfully.')</script>";
				echo "<script>window.location='Supplier.php'</script>";
			}
		}
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Suppliers</title>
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
			<span class="nav1">&#9776; Suppliers</span>	
			<span class="nav">&#9776; Suppliers</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="site-table">

		<div class="container3">
		<form action="Supplier.php" method="POST">
		<table>
		<tr>
		<td><label>Supplier Name</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtspname" placeholder="" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Email</label></td>
		<td>
			<div class="inputbox3">
			<input type="email" name="txtspemail" placeholder="" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Phone</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtspphone" placeholder="" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Address</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtspaddress" placeholder="" required/>
			</div>
		</td>
		</tr>

	 	</table>

		<button type="submit" name="btnSpSubmit" class="btn3">Add</button>

		</form>
		</div>

		<div class="table3">
				<div class="contentbox">
					<p>Supplier Lists</p>
					<br>
					<div class="scroll1">
					<table>
						<tr>
							<th>ID</th>
							<th>Name</th>
							<th>Email</th>
							<th>Phone</th>
							<th>Address</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT * FROM Suppliers";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$spid=$data['SupplierID'];
				$spname=$data['SupplierName'];
				$Email=$data['Email'];
				$Phone=$data['PhoneNumber'];
				$Address=$data['Address'];

				echo "<tr>";
					echo "<td>$spid</td>";
					echo "<td>$spname</td>";
					echo "<td>$Email</td>";
					echo "<td>$Phone</td>";
					echo "<td>$Address</td>";
					echo "<td>

					<a href='SupplierUpdate.php?SPID=$spid' id='up'>Update</a>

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