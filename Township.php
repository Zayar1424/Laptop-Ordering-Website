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

if (isset($_POST['btnTNsubmit'])) 
{
	$TNname=$_POST['txttownshipname'];

	$check="SELECT * from Townships where TownshipName = '$TNname'";
		$result=mysqli_query($connection,$check);
		$count=mysqli_num_rows($result);

		if ($count>0) 
		{
			echo "<script>window.alert('Township already exist.')</script>";
			echo "<script>window.location='Township.php'</script>";
		}
		else
		{
			$insert="INSERT into Townships(TownshipName) VALUES('$TNname')";
			$result=mysqli_query($connection,$insert);
			if ($result) 
			{
				echo "<script>window.alert('Saved successfully.')</script>";
				echo "<script>window.location='Township.php'</script>";
			}
		}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Townships</title>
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
		<form action="Township.php" method="POST">
		<table>
		<tr>
		<td><label>Township Name</label></td>
		<td>
			<div class="inputbox4">
			<input type="text" name="txttownshipname" placeholder="" required/>
			</div>
		</td>
		</tr>
	 	</table>

		<button type="submit" name="btnTNsubmit" class="btn5">Add</button>

		</form>
		</div>

	<div class="table4">
				<div class="contentbox">
					<p>Township Lists</p>
					<br>
					<div class="scroll2">
					<table>
						<tr>
							<th>ID</th>
							<th>Township Name</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT * FROM Townships";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$tid=$data['TownshipID'];
				$tname=$data['TownshipName'];

				echo "<tr>";
					echo "<td>$tid</td>";
					echo "<td>$tname</td>";
					echo "<td>
					<a href='TownshipUpdate.php?TID=$tid' id='up'>Update</a>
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