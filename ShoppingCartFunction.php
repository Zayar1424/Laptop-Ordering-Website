<?php 

function AddProduct($ProductID,$OrderQty)
    {
        include('Connection.php');
	$query="SELECT * FROM Products
     WHERE ProductID='$ProductID'";
	$result=mysqli_query($connection,$query);
	$count=mysqli_num_rows($result);
	$arr=mysqli_fetch_array($result);
    $productname=$arr['ProductName'];
	$ProductImage=$arr['Image'];
    $ProductPrice=$arr['Price'];
   

	if($count < 1) 
	{
		echo "<p>No Product Found!</p>";
		exit();
	}

	if($OrderQty < 1) 
	{
		echo "<script>window.alert('Please enter correct Quantity.')</script>";
		exit();
	}

    if(isset($_SESSION['ShoppingCartFunctions'])) 
	{
		$Index=IndexOf($ProductID);

		if($Index == -1) 
		{
			$size=count($_SESSION['ShoppingCartFunctions']);
			$_SESSION['ShoppingCartFunctions'][$size]['ProductID']=$ProductID;
            $_SESSION['ShoppingCartFunctions'][$size]['ProductName']=$productname;
		    $_SESSION['ShoppingCartFunctions'][$size]['ProductPrice']=$ProductPrice;
		    $_SESSION['ShoppingCartFunctions'][$size]['ProductQuantity']=$OrderQty;
			$_SESSION['ShoppingCartFunctions'][$size]['ProductImage']=$ProductImage;
			
		}
		else
		{
			$_SESSION['ShoppingCartFunctions'][$Index]['ProductQuantity']+=$OrderQty;
		}
	}

    else
    {
        $_SESSION['ShoppingCartFunctions']=array(); //Create Session Array        
		$_SESSION['ShoppingCartFunctions'][0]['ProductID']=$ProductID;
        $_SESSION['ShoppingCartFunctions'][0]['ProductName']=$productname;
		$_SESSION['ShoppingCartFunctions'][0]['ProductPrice']=$ProductPrice;
		$_SESSION['ShoppingCartFunctions'][0]['ProductQuantity']=$OrderQty;
		$_SESSION['ShoppingCartFunctions'][0]['ProductImage']=$ProductImage;

		
    }


}

function IndexOf($ProductID)
{
	if(!isset($_SESSION['ShoppingCartFunctions'])) 
	{
		return -1;
	}
	if(isset($_SESSION['ShoppingCartFunctions'])) 
	{
		$size=count($_SESSION['ShoppingCartFunctions']);
		if ($size < 1) 
		{
			return -1;
		}
		else
		{
			for ($i=0; $i < $size; $i++) 
			{ 
				if($ProductID == $_SESSION['ShoppingCartFunctions'][$i]['ProductID']) 
				{
					return $i;
				}
			}
			return -1;
		}
	}
}

function CalculateTotalQty()
{
	if(isset($_SESSION['ShoppingCartFunctions'])) 
	{
		$TotalQuantity=0;

		$size=count($_SESSION['ShoppingCartFunctions']);

		for ($i=0; $i < $size; $i++) 
		{ 
			$ProductQuantity=$_SESSION['ShoppingCartFunctions'][$i]['ProductQuantity'];
			$TotalQuantity += ($ProductQuantity);
		}

		return $TotalQuantity;
	}
	else
	{
		$TotalQuantity=0;

		return $TotalQuantity;
	}
}

function CalculateTotalPrice()
{
	if(isset($_SESSION['ShoppingCartFunctions'])) 
	{
		$TotalAmount=0;

		$size=count($_SESSION['ShoppingCartFunctions']);

		for ($i=0; $i < $size; $i++) 
		{ 
			$ProductQuantity=$_SESSION['ShoppingCartFunctions'][$i]['ProductQuantity'];
			$ProductPrice=$_SESSION['ShoppingCartFunctions'][$i]['ProductPrice'];
			$TotalAmount += ($ProductQuantity * $ProductPrice);
		}

		return $TotalAmount;
	}
	else
	{
		$TotalAmount=0;

		return $TotalAmount;
	}
}

function RemoveProduct($ProductID)
{
	$Index=IndexOf($ProductID);

	unset($_SESSION['ShoppingCartFunctions'][$Index]);

	$_SESSION['ShoppingCartFunctions']=array_values($_SESSION['ShoppingCartFunctions']);

	echo "<script>window.location='ShoppingCart.php'</script>";
}
 ?>