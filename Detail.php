<?php 	

session_start();
include('Connection.php');

if (isset($_GET['PID'])) 
{
	$PID=$_GET['PID'];
	$query="SELECT p.*, b.BrandName FROM Products p, Brands b 
	WHERE p.BrandID=b.BrandID 
	AND p.ProductID='$PID'";
	$run=mysqli_query($connection,$query);
	$data=mysqli_fetch_array($run);

	$pid=$data['ProductID'];
	$pname=$data['ProductName'];
	$bname=$data['BrandName'];
	$type=$data['Type'];
	$SKU=$data['SKU'];
	$warranty=$data['Warranty'];
	$desc=$data['Description'];
	$img=$data['Image'];
	$price=$data['Price'];
	$qty=$data['Quantity'];
}
else
{
	echo "<p>No Detail Found.</p>";
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>NextGen | Product Detail</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<script src="https://kit.fontawesome.com/0b0dd10713.js" crossorigin="anonymous"></script>
</head>
<body>

	<div class="header">
	<div class="navbar">
		<div class="logo1">
			<a href="HomePage.php"><p>NextGen</p></a>
		</div>

		<nav>
			<ul>
				<li><a href="HomePage.php">Home</a></li>
				<li><a href="ProductDisplay.php">Products</a></li>
				<li><a href="About.php">About</a></li>
				<li><a href="Contact.php">Contact</a></li>
				<li><a href="Account.php">My Account</a></li>
			</ul>
		</nav>
		<a href="ShoppingCart.php"><i class="fa-solid fa-basket-shopping"></i></a>
		
	</div>

	</div>


	<form action="ShoppingCart.php" method="POST">

	<div class="detail-container">
		<div class="row">
			<div class="detail-col1">
			<img src="images/<?php echo $img ?>"></img>
			</div>

			<div class="detail-col2">
				<h4><?php echo $pname ?></h4>
					<div class="detail-info">
						<p>Brand : <?php echo $bname ?></p>
						<p>Type : <?php echo $type ?></p>
						<p>SKU : <?php echo $SKU ?></p>
						<p>Warranty : <?php echo $warranty ?></p>
						<small>K<?php echo $price ?></small>
						<br>
								<?php 
									if ($qty==0) 
									{
										echo "<p class='stockout'>Out of stock</p>";
										exit();
									}

								 ?>

						 <input type="hidden" name="txtProductID" value="<?php echo $pid ?>">
						 <input type="hidden" name="txtProductQty" value="<?php echo $qty ?>">
						 <input type="number" name="txtOrderQty" class="quantity-box" min="1" max="20" value="1">
						 <input type="submit" name="btnAdd" class="btn8" value="Add to Cart &#8594;">
					</div>
			</div>

		</div>
	</div>
</form>

<div class="desc">
	<div class="desc-content">
	<p>Description</p>
	<div class="desc-info">
		<h4><?php echo $pname ?></h4>
		<span><?php echo $desc ?></span>
	</div>
	</div>
</div>

<div class="featured">
	<div class="featured-head">
	<div class="featured-head-col">
	<h1>Related Products</h1>
    </div>
    
    </div>

	<div class="featured-content related-product">
		<?php 
	$query="SELECT * FROM Products WHERE Type='$type' AND NOT ProductID= $PID ";
	$ret=mysqli_query($connection,$query);
	$count=mysqli_num_rows($ret);

	if ($count==0) 
	{
		echo "<p>No product found.</p>";
	}
	else
	{
		for ($i=0; $i < $count ; $i+=1) 
		{
			$query1="SELECT * FROM Products WHERE Type='$type' AND NOT ProductID= $PID ORDER BY ProductID LIMIT $i,1";
			$ret1=mysqli_query($connection,$query1);
			$count1=mysqli_num_rows($ret1);

			echo "<div class='featured-col'>";

			for ($j=0; $j < $count1; $j++) 
			{
				$data=mysqli_fetch_array($ret1);
				$pid=$data['ProductID'];
				$pname=$data['ProductName'];
				$sku=$data['SKU'];
				$price=$data['Price'];
				$image=$data['Image'];

			?>

			<a href="Detail.php?PID=<?php echo $pid ?>" class="click-btn2"><img src="images/<?php echo $image ?>" alt=""></a>
				<h3><a href="Detail.php?PID=<?php echo $pid ?>" class="click-btn2"><?php echo $pname ?></a></h3>
				<span><?php echo $sku ?></span>
				<p>K<?php echo $price ?></p>
		

	<?php 
		}
	echo "</div>";
	}
}
	 ?>
	</div>
	</div>

	<div class="footer">
		
		<div class="footer-row">

			<div class="footer2">
				<h3>Useful Links</h3>
				<ul>
					<li><a href="ProductDisplay.php">Products</a></li>
                    <li><a href="About.php">About</a></li>
                    <li><a href="Contact.php">Contact</a></li>
                    <li><a href="Account.php">My Account</a></li>
				</ul>
			</div>
			<div class="footer1">
				<div class="footer1-content">
					<div class="logo1">
					<a href="HomePage.php"><p>NextGen</p></a>
					</div>
				</div>
				<div class="footer1-content">
					<div class="info">
				<div class="icongroup">
					<div class="icon">
						<i class="fa-solid fa-phone"></i>
					</div>
					<div class="detail">
						<span>Phone</span>
						<span>+00 110 111 00</span>
					</div>
				</div>
					<div class="icongroup">
					<div class="icon">
						<i class="fa-solid fa-envelope"></i>
					</div>
					<div class="detail">
						<span>Email</span>
						<span>info@nextgen.com</span>
					</div>
				</div>
			</div>
				</div>
			</div>
</div>
<hr>
<div class="last">
		<span class="copy">
			&copy;2023 NextGen, Inc. All Right Reserved |
		</span>
		<span class="media">
			<a href=""><i class="fa-brands fa-facebook"></i></a>
			<a href=""><i class="fa-brands fa-instagram"></i></a>
			<a href=""><i class="fa-brands fa-linkedin"></i></a>
			<a href=""><i class="fa-brands fa-square-twitter"></i></a>
		</span>
		
</div>
	</div>
</body>
</html>