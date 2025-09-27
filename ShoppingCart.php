<?php
session_start();
include('Connection.php');
include('ShoppingCartFunction.php');

if (!isset($_SESSION['cid'])) 
{
    echo "<script>window.alert('Please Login First')</script>";
    echo "<script>window.location='Account.php'</script>";
}

 if(isset($_POST['btnAdd'])) 
 {
     $ProductID=$_POST['txtProductID'];
     $OrderQty=$_POST['txtOrderQty'];
     $PQty=$_POST['txtProductQty'];
     if($OrderQty>$PQty)
     {
         echo "<script>alert('Not enough items available.')</script>";            
         echo "<script>window.location='ProductDisplay.php'</script>";
     }
     else
     {
     AddProduct($ProductID,$OrderQty);
     }
 }

 if(isset($_REQUEST['action'])) 
 {
     $action=$_REQUEST['action'];

     if ($action === 'remove') 
     {
         $ProductID=$_REQUEST['PID'];
         RemoveProduct($ProductID);
     }   
 }
?>

<?php  
        if(!isset($_SESSION['ShoppingCartFunctions'])) 
        {
        echo "<p>No Record Found!</p>";
        }
        else
        {
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NextGen | Cart</title>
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
<div class="cart-container">
<table class="cart-table">
    <thead>
            <tr>           
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Sub-Total</th>
            </tr>
        </thead>
            <?php  
                $size=count($_SESSION['ShoppingCartFunctions']);

            for ($i=0; $i < $size; $i++) 
            { 
                $ProductID=$_SESSION['ShoppingCartFunctions'][$i]['ProductID'];
                $ProductName= $_SESSION['ShoppingCartFunctions'][$i]['ProductName'];
                $Price=$_SESSION['ShoppingCartFunctions'][$i]['ProductPrice'];
                $Quantity=$_SESSION['ShoppingCartFunctions'][$i]['ProductQuantity'];
                $ProductImage=$_SESSION['ShoppingCartFunctions'][$i]['ProductImage'];

                ?>
                <tbody>
                <tr>           
                <td data-label="Product">
                    <div class="cart-info">
                    <img src='images/<?php echo $ProductImage ?>'>
                    <div class="cart-product">
                        <p><?php echo $ProductName ?></p>
                        <a href='ShoppingCart.php?action=remove&PID= <?php echo $ProductID ?>'>Remove</a>
                    </div>
                    </div>
                </td>
                <td data-label="Price"><p>K<?php echo $Price ?></p></td>
                <td data-label="Quantity"><p><?php echo $Quantity ?></p></td>
                <td data-label="Sub-Total"><p>K<?php echo $Price*$Quantity ?> </p></td>
                </tr>
            </tbody>
                <?php
            }
            ?>
            

</table>
<table>
            <tr>
                <td><p>Total Quantity : <?php  echo CalculateTotalQty(); ?></p></td>
            </tr>
            <tr>
                <td><p>Total Price : K<?php  echo CalculateTotalPrice(); ?></p></td>
            </tr>
            <tr>
                <td>
                    <a href='ProductDisplay.php'>Continue Shopping</a>
        |
        <a href='CheckOut.php'>Checkout</a>
        </td>
        </tr>
</table>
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
        <?php
        }
        ?>