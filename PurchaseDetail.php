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

$PurID=$_REQUEST['PURID'];

?>

<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PurchaseDetail</title>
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
			<span class="nav1">&#9776; Purchase</span>	
			<span class="nav">&#9776; Purchase</span>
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
					<p>Purchase Detail of <?php echo $PurID ?></p>
					<br>
					<div class="scroll1">
					<table>
						<tr>
							<th>Product</th>
							<th>Unit Quantity</th>
							<th>Unit Price</th>
							<th>Subtotal</th>
						</tr>

						<?php 	
							$select="SELECT pd.*, p.ProductName FROM PurchaseDetail pd, Products p WHERE pd.ProductID=p.ProductID AND pd.PurchaseID='$PurID'";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$product=$data['ProductName'];
				$qty=$data['UnitQty'];
				$price=$data['UnitPrice'];
				$subtotal=$data['Subtotal'];
				echo "<tr>";
					echo "<td>$product</td>";
					echo "<td>$qty</td>";
					echo "<td>$price</td>";
					echo "<td>$subtotal</td>";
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