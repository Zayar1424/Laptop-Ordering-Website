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

$TID=$_REQUEST['TID'];

$Select="SELECT * FROM Townships WHERE TownshipID='$TID'";
$statement=mysqli_query($connection,$Select);
$row=mysqli_fetch_array($statement);

$ID=$row['TownshipID'];
$name=$row['TownshipName'];

if (isset($_POST['btnUpdate'])) 
{
	$Uptname=$_POST['txttownshipname'];
	$Uptid=$_POST['txttID'];

	$Update="UPDATE Townships SET TownshipName='$Uptname' WHERE TownshipID='$Uptid'";
	$UpdateStatement=mysqli_query($connection,$Update);

	if ($UpdateStatement) 
	{
		echo "<script>window.alert('Update successful.')</script>";
		echo "<script>window.location='Township.php'</script>";
	}
}

?>

<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>TownshipUpdate</title>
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
			<span class="nav1">&#9776; Townships</span>	
			<span class="nav">&#9776; Townships</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="type-table">
	<div class="container5">
		<form action="TownshipUpdate.php" method="POST">
			<input type="hidden" name="txttID" value=" <?php echo $ID; ?>"> 
		<table>
		<tr>
		<td><label>Township Name</label></td>
		<td>
			<div class="inputbox4">
			<input type="text" name="txttownshipname" value="<?php echo $name; ?>"> 
			</div>
		</td>
		</tr>
	 	</table>

		<input type="submit" name="btnUpdate" class="btn5" value="Update">

		</form>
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