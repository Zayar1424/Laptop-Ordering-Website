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

if (isset($_POST['btnDeliSubmit'])) 
{
	$Delid=$_POST['txtdelid'];
	// $Delidate=$_POST['delidate'];
	$Delitime=$_POST['txtdelitime'];
	$Courier=$_POST['cbocourier'];

	
			$insert="INSERT into Delivery(DeliveryID,DeliveryTime,CourierID) VALUES('$Delid','$Delitime','$Courier')";
			$run=mysqli_query($connection,$insert);
			if ($run) 
			{
				echo "<script>window.alert('Saved successfully.')</script>";
				echo "<script>window.location='Delivery.php'</script>";
			}
		
}

$idselect="SELECT DeliveryID FROM Delivery ORDER BY DeliveryID DESC Limit 1";
$idquery=mysqli_query($connection,$idselect);
$idrow=mysqli_fetch_array($idquery);
$countid=mysqli_num_rows($idquery);

if ($countid<1) 
{
    $delid= "Del1";
}
else
{
    $lastid=$idrow['DeliveryID'];
    $delid=substr($lastid, 3);
    $delid= intval($delid);
    $delid= "Del" . ($delid + 1);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Deliveries</title>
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
			<span class="nav1">&#9776; Deliveries</span>	
			<span class="nav">&#9776; Deliveries</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="site-table">

		<div class="container3">
		<form action="Delivery.php" method="POST">
			<input type="hidden" name="txtdelid" value="<?php echo $delid ?>" readonly />
		<table>

		<tr>
		<td><label>Delivery Time</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtdelitime" placeholder="" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Courier</label></td>
		<td>
			<div class="inputbox3">
			<select name="cbocourier">
			<?php 
				$select="SELECT * from Couriers";
				$run=mysqli_query($connection,$select);
				$count=mysqli_num_rows($run);

				for ($i=0; $i < $count ; $i++)
				{
					$data=mysqli_fetch_array($run);
					$CourierID=$data['CourierID'];
					$CourierName=$data['CourierName'];

					echo"<option value='$CourierID'>$CourierName</option>";
				}
			 ?>
		</select>
			</div>
		</td>
		</tr>

	 	</table>

		<button type="submit" name="btnDeliSubmit" class="btn3">Add</button>

		</form>
		</div>

		<div class="table3">
				<div class="contentbox">
					<p>Delivery Lists</p>
					<br>
					<div class="scroll1">
					<table>
						<tr>
							<th>ID</th>
							
							<th>Time</th>
							<th>Courier</th>
						</tr>

						<?php 	
							$select="SELECT d.*, c.CourierName FROM Delivery d, Couriers c WHERE d.CourierID=c.CourierID";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$deliid=$data['DeliveryID'];
				
				$delitime=$data['DeliveryTime'];
				$couriername=$data['CourierName'];
				echo "<tr>";
					echo "<td>$deliid</td>";
					
					echo "<td>$delitime</td>";
					echo "<td>$couriername</td>";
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