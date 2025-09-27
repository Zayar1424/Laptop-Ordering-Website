<?php  
session_start();
include('Connection.php');
include('PurchaseFunction.php');
$sid=$_SESSION['sid'];
$sfname=$_SESSION['sfname'];
$slname=$_SESSION['slname'];
$semail=$_SESSION['semail'];

if (!isset($_SESSION['sid'])) 
{
	echo "<script>window.alert('Please Login Again')</script>";
	echo "<script>window.location='StaffLogin.php'</script>";
}

if (isset($_POST['btnAdd'])) 
{
	$ProductID=$_POST['cboproduct'];
	$ProductPrice=$_POST['txtunitprice'];
	$PurchaseQty=$_POST['txtqty'];

	AddProduct($ProductID,$ProductPrice,$PurchaseQty);
}

if (isset($_GET['action'])) 
{
	$action=$_GET['action'];

	if ($action === 'remove') 
	{
		$ProductID=$_GET['ProductID'];
		RemoveProduct($ProductID);
	}
}

if (isset($_POST['btnPurSave'])) 
{
	$PurchaseID=$_POST['txtpurID'];
	$PDate=$_POST['txtpurdate'];
	$PQty=CalculateTotalQty();
	$TotalPrice=CalculateTotalPrice();
	$SupID=$_POST['cbosupplier'];
	$StaffID=$_POST['txtsid'];

	$insert="INSERT INTO Purchase(PurchaseID,PurchaseDate,PurchaseQty,TotalPrice,SupplierID,StaffID) VALUES('$PurchaseID','$PDate','$PQty','$TotalPrice','$SupID','$StaffID')";
	$query=mysqli_query($connection,$insert);

	$size=count($_SESSION['Purchase_Function']);

	for ($i=0; $i < $size ; $i++) 
	{ 
		$pid=$_SESSION['Purchase_Function'][$i]['ProductID'];
		$qty=$_SESSION['Purchase_Function'][$i]['PurchaseQty'];
		$price=$_SESSION['Purchase_Function'][$i]['PurchasePrice'];
		$subtotal=$qty*$price;

		$insert1="INSERT INTO PurchaseDetail(PurchaseID,ProductID,UnitQty,UnitPrice,Subtotal) VALUES('$PurchaseID','$pid','$qty','$price','$subtotal')";
		$query1=mysqli_query($connection,$insert1);

		$updatePqty="UPDATE Products SET Quantity=Quantity+'$qty' WHERE ProductID='$pid'";
		$Updatequery=mysqli_query($connection,$updatePqty);
	}
	if ($query1) 
	{
		echo "<script>window.alert('Purchase Record Saved successfully.')</script>";
		echo "<script>window.location='Purchase.php'</script>";
	}
}

$idselect="SELECT PurchaseID FROM Purchase ORDER BY PurchaseID DESC Limit 1";
$idquery=mysqli_query($connection,$idselect);
$idrow=mysqli_fetch_array($idquery);
$countid=mysqli_num_rows($idquery);

if ($countid<1) 
{
	$purid= "Pur1";
}
else
{
	$lastid=$idrow['PurchaseID'];
	$purid=substr($lastid, 3);
	$purid= intval($purid);
	$purid= "Pur" . ($purid + 1);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Purchases</title>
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
			<span class="nav1">&#9776; Purchases</span>	
			<span class="nav">&#9776; Purchases</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="site-table">

		<div class="container6">
		<form action="Purchase.php" method="POST">
		<table>
		<tr>
		<td><label>PurchaseID</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtpurID" value="<?php echo $purid ?>" readonly />
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Date</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtpurdate" value="<?php echo date('Y-m-d') ?>" readonly />
			</div>
		</td>
		</tr>

		

			<input type="hidden" name="txtsid" value="<?php echo $sid ?>" />
			

		<tr>
		<td><label>Item</label></td>
		<td>
			<div class="inputbox3">
			<select name="cboproduct">
			<?php 
				$select="SELECT * from Products";
				$run=mysqli_query($connection,$select);
				$count=mysqli_num_rows($run);

				for ($i=0; $i < $count ; $i++)
				{
					$data=mysqli_fetch_array($run);
					$PID=$data['ProductID'];
					$PName=$data['ProductName'];

					echo"<option value='$PID'>$PName</option>";
				}
			 ?>
		</select>
			</div>
		</td>

		<tr>
		<td><label>Unit Price</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtunitprice" placeholder="" required />
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Quantity</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtqty" placeholder="" required />
			</div>
		</td>
		</tr>

	 	</table>

		<button type="submit" name="btnAdd" class="btn3">Add</button>


		<?php 
		if (!isset($_SESSION['Purchase_Function'])) 
		{
			echo "<p>No Record Found!</p>";
		}
		else
		{

		 ?>

		 <table border="1" class="pur-table">
		 	<tr>
		 		<th>ProductID</th>
		 		<th>ProductName</th>
		 		<th>Brand</th>
		 		<th>UnitPrice</th>
		 		<th>Quantity</th>
		 		<th>SubTotal</th>
		 		<th>Action</th>
		 	</tr>

		 	<?php 
		 	$size=count($_SESSION['Purchase_Function']);

		 	for ($i=0; $i < $size; $i++) 
		 	{ 
		 		$PdID=$_SESSION['Purchase_Function'][$i]['ProductID'];
		 		$PdName=$_SESSION['Purchase_Function'][$i]['ProductName'];
		 		$Brand=$_SESSION['Purchase_Function'][$i]['Brand'];
		 		$PurPrice=$_SESSION['Purchase_Function'][$i]['PurchasePrice'];
		 		$PurQty=$_SESSION['Purchase_Function'][$i]['PurchaseQty'];

		 		echo "<tr>";
		 		echo "<td>$PdID</td>";
		 		echo "<td>$PdName</td>";
		 		echo "<td>$Brand</td>";
		 		echo "<td>$PurPrice</td>";
		 		echo "<td>$PurQty</td>";
		 		echo "<td>".$PurPrice*$PurQty."</td>";
		 		echo "<td><a href='Purchase.php?action=remove&ProductID=$PdID'>Remove</a></td>";
		 		echo "</tr>";
		 	}

		 	 ?>

		 	<tr>
		 		<td colspan="3"></td>
		 		<td colspan="4">
		 			Total Quantity: <?php echo CalculateTotalQty(); ?>
		 			<br>
		 			Total Price: <?php echo CalculateTotalPrice(); ?>
		 			<br>
		 			Supplier:
		 			<select name="cbosupplier">

		 			<?php 
				$select="SELECT * from Suppliers";
				$run=mysqli_query($connection,$select);
				$count=mysqli_num_rows($run);

				for ($i=0; $i < $count ; $i++)
				{
					$data=mysqli_fetch_array($run);
					$Suid=$data['SupplierID'];
					$SuName=$data['SupplierName'];

					echo"<option value='$Suid'>$SuName</option>";
				}
			 	?>
			      </select>
		 		</td>
		 	</tr>
		 	<tr>
		 		<td colspan="3"></td>
		 		<td colspan="4">
		 			<button type="submit" name="btnPurSave" class="btn1">Save</button>
		 		</td>
		 	</tr>
		 </table>

		 <?php 	
		}
		  ?>
		</form>
		</div>

		<div class="table5">
				<div class="contentbox">
					<p>Purchase Lists</p>
					<br>
					<div class="scroll3">
					<table>
						<tr>
							<th>ID</th>
							<th>Date</th>
							<th>Total Quantity</th>
							<th>Total Price</th>
							<th>Supplier</th>
							<th>Staff</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT p.*, s.SupplierName, st.FirstName FROM Purchase p, Suppliers s,Staff st 
							WHERE p.SupplierID=s.SupplierID 
							AND  p.StaffID=st.StaffID 
							ORDER BY p.PurchaseID";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$purid=$data['PurchaseID'];
				$purdate=$data['PurchaseDate'];
				$purqty=$data['PurchaseQty'];
				$purprice=$data['TotalPrice'];
				$supplier=$data['SupplierName'];
				$staff=$data['FirstName'];

				echo "<tr>";
					echo "<td>$purid</td>";
					echo "<td>$purdate</td>";
					echo "<td>$purqty</td>";
					echo "<td>$purprice</td>";
					echo "<td>$supplier</td>";
					echo "<td>$staff</td>";
					echo "<td>
					<a href='PurchaseDetail.php?PURID=$purid' id='up'>Detail</a>
					</td>";
				echo "</tr>";
			}
						 ?>
					</table>
				</div>
				</div>
			</div>

		<div class="view-list">
			<p><<< View Puchase Lists</p>
		</div>

		<div class="add-package">
			<p>Add >>></p>
		</div>
	</div>
	</div>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

	<script type="text/javascript">
		$(".nav").click(function(){
			$("#mySide-nav").css('width','-70px');
			$("#main").css('margin-left','0');
			$(".container6").css('margin-left','30px');
			$(".nav").css('display','none');
			$(".nav1").css('display','block');
		})

		$(".nav1").click(function(){
			$("#mySide-nav").css('width','280px');
			$("#main").css('margin-left','280px');
			$(".container6").css('margin-left','30px');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
		})

		$(".view-list").click(function(){
			$("#mySide-nav").css('width','-70px');
			$("#main").css('margin-left','0');
			$(".container6").css('display','none');
			$(".table5").css('display','block');
			$(".table5").css('width','100%');
			$(".nav").css('display','none');
			$(".nav1").css('display','block');
			$(".view-list").css('display','none');
			$(".add-package").css('display','block');
		})

		$(".add-package").click(function(){
			$("#mySide-nav").css('width','280px');
			$("#main").css('margin-left','280px');
			$(".table5").css('display','none');
			$(".container6").css('display','block');
			$(".container6").css('margin-left','30px');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
			$(".view-list").css('display','block');
			$(".add-package").css('display','none');
		})
	</script>
</body>
</div>
</html>