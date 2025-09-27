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

if (isset($_POST['btnPReg'])) 
	{
		$Pname=$_POST['txtpname'];
		$Brand=$_POST['cbobrand'];
		$Type=$_POST['txttype'];
		$SKU=$_POST['txtsku'];
		$Warranty=$_POST['txtwarranty'];
		$Desc=$_POST['txtdesc'];

		$Image=$_FILES['Img']['name'];
		$folder="images/";
		$filename=$folder."".$Image;

		$copy=copy($_FILES['Img']['tmp_name'], $filename);

		if (!$copy) 
		{
			echo "<p>Cannot Upload Image</p>";
			exist();
		}

		$Price=$_POST['txtprice'];

		$check="SELECT * from Products WHERE ProductName='$Pname'";
		$query=mysqli_query($connection,$check);
		$count=mysqli_num_rows($query);

		if ($count>0) 
	{
		echo "<script>window.alert('Duplicate!')</script>";
		echo "<script>window.location='Product.php'</script>";
	}
	else
	{
		$insert="INSERT INTO Products(ProductName, BrandID, Type, SKU, Warranty, Description, Image, Price, Quantity) VALUES('$Pname', '$Brand', '$Type', '$SKU', '$Warranty', '$Desc', '$Image', '$Price', '0')";
		$query=mysqli_query($connection,$insert);
		if ($query) {
			echo "<script>window.alert('Product added successfully.')</script>";
				echo "<script>window.location='Product.php'</script>";
		}
	}

	}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Products</title>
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
			<span class="nav1">&#9776; Products</span>	
			<span class="nav">&#9776; Products</span>
			</div>

			<div class="user">
			<i class='bx bxs-user-circle'></i>
			<p><?php echo $sfname; ?><span><?php echo $semail; ?></span></p>
			</div>

			<div class="clear"></div>
		</div>

		<div class="container4">
		<form action="Product.php" method="POST" enctype="multipart/form-data">
			<table>

		<tr>
		<td><label>Product Name</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtpname" required/>
			</div>
		</td>
		<td><label>Warranty</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtwarranty" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Brand Name</label></td>
		<td>
			<div class="inputbox3">
			<select name="cbobrand">
			<?php 
				$select="SELECT * from Brands";
				$run=mysqli_query($connection,$select);
				$count=mysqli_num_rows($run);

				for ($i=0; $i < $count ; $i++)
				{
					$data=mysqli_fetch_array($run);
					$BrandID=$data['BrandID'];
					$BrandName=$data['BrandName'];

					echo"<option value='$BrandID'>$BrandName</option>";
				}
			 ?>
		</select>
			</div>
		</td>
		<td><label>Description</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtdesc" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>Type</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txttype" required/>
			</div>
		</td>
		<td><label>Image</label></td>
		<td>
			<div class="inputbox3">
			<input type="file" name="Img" required/>
			</div>
		</td>
		</tr>

		<tr>
		<td><label>SKU</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtsku" required/>
			</div>
		</td>
		<td><label>Price</label></td>
		<td>
			<div class="inputbox3">
			<input type="text" name="txtprice" required/>
			</div>
		</td>
		</tr>


			</table>

			<button type="submit" name="btnPReg" class="btn4">Add</button>

		</form>
		</div>


		<div class="table5">
				<div class="contentbox">
					<p>Product Lists</p>
					<br>
					<div class="scroll3">
					<table>
						<tr>
							<th>ID</th>
							<th>Product Name</th>
							<th>Brand</th>
							<th>Type</th>
							<th>SKU</th>
							<th>Warranty</th>
							<th>Price</th>
							<th>Quantity</th>
							<th>Action</th>
						</tr>

						<?php 	
							$select="SELECT p.*, b.BrandName FROM Products p, Brands b WHERE p.BrandID=b.BrandID ORDER BY p.ProductID";
							$query=mysqli_query($connection,$select);
							$count=mysqli_num_rows($query);

							if ($count==0) 
								{
									echo "<p>No Record</p>";
								}

							for ($i=0; $i < $count; $i++) 
			{ 
				$data=mysqli_fetch_array($query);
				$productid=$data['ProductID'];
				$productname=$data['ProductName'];
				$producttype=$data['Type'];
				$productsku=$data['SKU'];
				$productwarranty=$data['Warranty'];
				$productprice=$data['Price'];
				$productquantity=$data['Quantity'];
				$productbrand=$data['BrandName'];

				echo "<tr>";
					echo "<td>$productid</td>";
					echo "<td>$productname</td>";
					echo "<td>$productbrand</td>";
					echo "<td>$producttype</td>";
					echo "<td>$productsku</td>";
					echo "<td>$productwarranty</td>";
					echo "<td>$productprice <a href='PriceUpdate.php?PDID=$productid' id='up'>Update</a></td>";
					echo "<td>$productquantity</td>";
					echo "<td>

					
					<a href='ProductDelete.php?PDID=$productid' id='del'>Delete</a>

					</td>";
				echo "</tr>";
				
			}
						 ?>
					</table>
				</div>
				</div>
			</div>

		<div class="view-list">
			<p><<< View Product Lists</p>
		</div>

		<div class="add-package">
			<p>Add >>></p>
		</div>
</div>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

	<script type="text/javascript">
		$(".nav").click(function(){
			$("#mySide-nav").css('width','-70px');
			$("#main").css('margin-left','0');
			$(".container4").css('margin-left','140px');
			$(".container4").css('width','80%');
			$(".nav").css('display','none');
			$(".nav1").css('display','block');
			$(".btn4").css('margin-left','260px');
		})

		$(".nav1").click(function(){
			$("#mySide-nav").css('width','280px');
			$("#main").css('margin-left','280px');
			$(".container4").css('margin-left','60px');
			$(".container4").css('width','90%');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
			$(".btn4").css('margin-left','220px');
		})

		$(".view-list").click(function(){
			$("#mySide-nav").css('width','-70px');
			$("#main").css('margin-left','0');
			$(".container4").css('display','none');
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
			$(".container4").css('display','block');
			$(".container4").css('margin-left','60px');
			$(".container4").css('width','90%');
			$(".nav1").css('display','none');
			$(".nav").css('display','block');
			$(".view-list").css('display','block');
			$(".add-package").css('display','none');
		})
	</script>
</body>
</div>
</html>