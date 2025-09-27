<?php 	

function AddProduct($ProductID,$ProductPrice,$PurchaseQty)
{
	include('Connection.php');
	$query="SELECT * FROM Products p, Brands b WHERE p.BrandID=b.BrandID AND p.ProductID = '$ProductID' ";
	$result=mysqli_query($connection,$query);
	$count=mysqli_num_rows($result);
	$array=mysqli_fetch_array($result);

	$ProductName=$array['ProductName'];
	$Brand=$array['BrandName'];

	if ($count<1) 
	{
		echo "<p>No Product Found.</p>";
		exit();
	}

	if ($PurchaseQty<1) 
	{
		echo "<script>window.alert('Please Enter Quantity.')</script>";
		exit();
	}

	if (isset($_SESSION['Purchase_Function'])) 
	{
		$Index=IndexOf($ProductID);

		if ($Index == -1) 
		{
			$size=count($_SESSION['Purchase_Function']);
			$_SESSION['Purchase_Function'][$size]['ProductID']=$ProductID;
			$_SESSION['Purchase_Function'][$size]['ProductName']=$ProductName;
			$_SESSION['Purchase_Function'][$size]['Brand']=$Brand;
			$_SESSION['Purchase_Function'][$size]['PurchasePrice']=$ProductPrice;
			$_SESSION['Purchase_Function'][$size]['PurchaseQty']=$PurchaseQty;
		}
		else
		{
			$_SESSION['Purchase_Function'][$Index]['PurchaseQty']+=$PurchaseQty;
		}
	}
	else
	{
		$_SESSION['Purchase_Function']=array();
		$_SESSION['Purchase_Function'][0]['ProductID']=$ProductID;
		$_SESSION['Purchase_Function'][0]['ProductName']=$ProductName;
		$_SESSION['Purchase_Function'][0]['Brand']=$Brand;
		$_SESSION['Purchase_Function'][0]['PurchasePrice']=$ProductPrice;
		$_SESSION['Purchase_Function'][0]['PurchaseQty']=$PurchaseQty;
	}
}

function IndexOf($ProductID)
{
	if (!isset($_SESSION['Purchase_Function'])) 
	{
		return -1;
	}

	if (isset($_SESSION['Purchase_Function'])) 
	{
		$size=count($_SESSION['Purchase_Function']);

		if ($size<1) 
		{
			return -1;
		}
		else
		{
			for ($i=0; $i < $size; $i++) 
			{ 
				if ($ProductID == $_SESSION['Purchase_Function'][$i]['ProductID']) 
				{
					return $i;
				}
			}
			return -1;
		}
	}
}

function CalculateTotalPrice()
{
	if (isset($_SESSION['Purchase_Function'])) 
	{
		$TotalPrice = 0;

		$size=count($_SESSION['Purchase_Function']);

		for ($i=0; $i < $size; $i++) 
		{ 
			$PurchasePrice=$_SESSION['Purchase_Function'][$i]['PurchasePrice'];
			$PurchaseQty=$_SESSION['Purchase_Function'][$i]['PurchaseQty'];
			$TotalPrice += ($PurchasePrice * $PurchaseQty);
		}

		return $TotalPrice;
	}
	else
	{
		$TotalPrice = 0;
		return $TotalPrice;
	}
}

function CalculateTotalQty()
{
	if (isset($_SESSION['Purchase_Function'])) 
	{
		$TotalQty = 0;

		$size=count($_SESSION['Purchase_Function']);

		for ($i=0; $i < $size; $i++) 
		{ 
			$PurchaseQty=$_SESSION['Purchase_Function'][$i]['PurchaseQty'];
			$TotalQty += ($PurchaseQty);
		}

		return $TotalQty;
	}
	else
	{
		$TotalQty = 0;
		return $TotalQty;
	}
}


function RemoveProduct($ProductID)
{
	$Index=IndexOf($ProductID);

	unset($_SESSION['Purchase_Function'][$Index]);

	$_SESSION['Purchase_Function']=array_values($_SESSION['Purchase_Function']);

	echo "<script>window.location='Purchase.php'</script>";
}

 ?>