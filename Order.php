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
	<title>Orders</title>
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
			<span class="nav1">&#9776; Orders</span>	
			<span class="nav">&#9776; Orders</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="type-table">

	<div class="table4">
				<div class="contentbox">
					<p>Order Lists</p>
					<br>
					<div class="scroll2">
					<table>
						<tr>
							<th>ID</th>
							<th>Date</th>
							<th>Quantity</th>
							<th>Price</th>
							<th>Contact</th>
							<th>Address</th>
							<th>Township</th>
							<th>DeliveryDate(ID)</th>
							<th>Customer</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT o.*, t.TownshipName, c.FirstName FROM Orders o, Townships t, Customers c 
							WHERE o.TownshipID=t.TownshipID 
							AND o.CustomerID=c.CustomerID
							ORDER BY o.OrderID";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$orid=$data['OrderID'];
				$ordate=$data['OrderDate'];
				$orqty=$data['OrderQty'];
				$price=$data['TotalPrice'];
				$contact=$data['Contact'];
				$address=$data['Address'];
				$Township=$data['TownshipName'];
				$delidate=$data['DeliveryDate'];
				$delid=$data['DeliveryID'];
				$customer=$data['FirstName'];

				echo "<tr>";
					echo "<td>$orid</td>";
					echo "<td>$ordate</td>";
					echo "<td>$orqty</td>";
					echo "<td>$price</td>";
					echo "<td>$contact</td>";
					echo "<td>$address</td>";
					echo "<td>$Township</td>";
					echo "<td>

					$delidate($delid)

					</td>";
					echo "<td>$customer</td>";
					echo "<td>
					<a href='OrderDetail.php?ORID=$orid' id='up'>Detail</a>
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
			$(".container5").css('margin-left','450px');
			$(".nav").css('display','none');
			$(".nav1").css('display','block');
		})

		$(".nav1").click(function(){
			$("#mySide-nav").css('width','280px');
			$("#main").css('margin-left','280px');
			$(".container5").css('margin-left','320px');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
		})
	</script>
</body>
</div>
</html>