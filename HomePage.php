<?php  
session_start();
include('Connection.php');
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>NextGen | Home</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<script src="https://kit.fontawesome.com/0b0dd10713.js" crossorigin="anonymous"></script>
</head>
<body>
	<div class="head-container">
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

	<div class="head-content">
		<div class="head-col1">
			<div class="col1-content">
			<h1>Explore Now!</h1>
			<p>
				Discover our latest collection of high-performance laptops at unbeatable prices. Shop now and elevate your computing experience!
			</p>
			<a href="ProductDisplay.php" class="btn9">Explore</a>
		</div>
		</div>
		<div class="head-col1">
		
			<img src="images/img3.png">
		
		</div>
	</div>
	</div>
	</div>
	
		<div class="offer">
		<h1>What We Offer</h1>
		<div class="offer-content">
		<div class="offer-col">
			<img src="images/img2.jpg" alt=""><h3>Window Laptops</h3>
		</div>
		<div class="offer-col">
			<img src="images/img4.jpg" alt=""><h3>Gaming Laptops</h3>
		</div>
		<div class="offer-col">
			<img src="images/img5.jpg" alt=""><h3>MacBooks</h3><p>
		</div>
		</div>
		</div>

	<div class="featured">
	<div class="featured-head">
	<div class="featured-head-col">
	<h1>Featured Products</h1>
    </div>
    <div class="featured-head-col">
	<h2><a href="ProductDisplay.php">View All <i class="fa-solid fa-arrow-right"></i></a></h2>
    </div>
    </div>

	<div class="featured-content">
		<?php 

		$query="SELECT * FROM Products p, Brands b WHERE p.BrandID=b.BrandID";
		$ret=mysqli_query($connection,$query);
		$count=mysqli_num_rows($ret);

		if ($count==0) 
		{
			echo "<p>No information found.</p>";
		}
		else
		{
			for ($i=0; $i < $count ; $i+=1) 
			{
				$query1="SELECT * FROM Products p, Brands b WHERE p.BrandID=b.BrandID ORDER BY ProductID LIMIT $i, 1";
				$ret1=mysqli_query($connection,$query1);
				$count1=mysqli_num_rows($ret1);

				echo "<div class='featured-col'>";

				for ($j=0; $j < $count1; $j++) 
				{ 
					$data=mysqli_fetch_array($ret1);
					$pid=$data['ProductID'];
					$pname=$data['ProductName'];
					$bname=$data['BrandName'];
					$Price=$data['Price'];
					$Image=$data['Image'];
				?>
				<a href="Detail.php?PID=<?php echo $pid ?>"><img src="images/<?php echo $Image ?>" alt=""></a>
				<span><?php echo $bname ?></span>
				<h3><a href="Detail.php?PID=<?php echo $pid ?>" class="click-btn2"><?php echo $pname ?></a></h3>
				<p>K<?php echo $Price ?></p>

				<?php
				}

				echo "</div>";
		}
	}
	?>
	</div>
	</div>

	<div class="special">
	<div class="special-content">
		<div class="special-col1">
		
			<img src="images/img8.webp">
		
		</div>
		<div class="special-col1">
			<div class="col1-content">
				<span>Exclusively Available on NextGen!</span>
			<h1>Apple MacBook Air 2023 15-Inch</h1>
			<p>Unleash your productivity with the Apple MacBook Air 2023. Elevate your computing experience with cutting-edge technology and exceptional performance, available exclusively at our store.
		    </p>
			<?php 
			$query2="SELECT * FROM Products WHERE ProductID='5'";
			$run=mysqli_query($connection,$query2);
			$data1=mysqli_fetch_array($run);

			$pid=$data1['ProductID'];


			 ?>
 			<a href="Detail.php?PID=<?php echo $pid ?>" class="btn9">Buy Now</a>

		</div>
	</div>
	</div>
	</div>

	<div class="offer">
		<h1>Some of Our Happy Customers</h1>
		<div class="testimonial-content">
		<div class="testimonial-col">
			<i class="fa fa-quote-left"></i>
			<p>Excellent Shopping Experience!</p>
			<p>Customer Services are so damn good and responsive.I had bought a lot of high price of products and didn't have any problems so far. So Satisfied with the services so far.</p>
			<div class="rating">
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star-o"></i>
			</div>
			<h3>Jack</h3>
		</div>
		<div class="testimonial-col">
			<i class="fa fa-quote-left"></i>
			<p>
				Absolutely thrilled with my purchase from NextGen. The laptop arrived quickly and performs like a dream. The customer service was outstanding, making the whole experience smooth and hassle-free. Will definitely be returning for future tech needs!
			</p>
			<div class="rating">
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star-o"></i>
			</div>
			<h3>Frank</h3>
		</div>
		<div class="testimonial-col">
			<i class="fa fa-quote-left"></i>
			<p>
			My experience with NextGen was exceptional. The laptop I ordered not only met but exceeded my expectations. From browsing to checkout, the process was seamless. I highly recommend NextGen to anyone looking for quality laptops and excellent service.
			</p>
			<div class="rating">
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			<i class="fa fa-star"></i>
			</div>
			<h3>Daniel James</h3>
		</div>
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