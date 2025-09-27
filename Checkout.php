<?php
session_start();
include('Connection.php');
include('ShoppingCartFunction.php');

if(!isset($_SESSION['cid']))
{
    echo"<script>alert('Please Login Again')</script>";
    echo"<script>window.location='Account.php'</script>";
}

if(isset($_POST['btnOrder']))
{
    $OrderID=$_POST['txtOrderID'];
    $OrderDate=$_POST['txtOrderDate'];
    $Contact=$_POST['txtContact'];
    $Address=$_POST['txtAddress'];
    $Township=$_POST['cboTownship'];
    $DeliDate=$_POST['txtDeliveryDate'];
    $Delid=$_POST['cboDelivery'];
    $CustomerID=$_POST['txtCustomerID'];
    $TotalQty=$_POST['txtTotalQuantity'];
    $TotalPrice=$_POST['txtTotalPrice'];
    $Insert1="INSERT INTO Orders(OrderID,OrderDate,OrderQty,TotalPrice,Contact,Address,TownshipID,DeliveryDate,DeliveryID,CustomerID)
              VALUES
              ('$OrderID','$OrderDate','$TotalQty','$TotalPrice','$Contact','$Address','$Township','$DeliDate','$Delid','$CustomerID')
              ";
    $result=mysqli_query($connection,$Insert1);

    $size=count($_SESSION['ShoppingCartFunctions']);

        for ($i=0; $i < $size; $i++) 
        { 
            $productid=$_SESSION['ShoppingCartFunctions'][$i]['ProductID'];
            $price=$_SESSION['ShoppingCartFunctions'][$i]['ProductPrice'];
            $quantity=$_SESSION['ShoppingCartFunctions'][$i]['ProductQuantity'];
            $subtotal=$price*$quantity;

            $insert1="INSERT  INTO OrderDetail values('$OrderID','$productid','$quantity','$price','$subtotal')";
            $query1=mysqli_query($connection,$insert1);

             $update="UPDATE Products set Quantity=Quantity-$quantity where ProductID='$productid'";
            $query2=mysqli_query($connection,$update);
        }
        if($query1)
        {
            echo"<script>alert('Ordered Successfully!')</script>";
            echo"<script>window.location='HomePage.php'</script>";
        }
}

$idselect="SELECT OrderID FROM Orders ORDER BY OrderID DESC Limit 1";
$idquery=mysqli_query($connection,$idselect);
$idrow=mysqli_fetch_array($idquery);
$countid=mysqli_num_rows($idquery);

if ($countid<1) 
{
    $orderid= "Odr1";
}
else
{
    $lastid=$idrow['OrderID'];
    $orderid=substr($lastid, 3);
    $orderid= intval($orderid);
    $orderid= "Odr" . ($orderid + 1);
}
$cid=$_SESSION['cid'];
$cemail=$_SESSION['cemail'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NextGen | Checkout</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src="https://kit.fontawesome.com/0b0dd10713.js" crossorigin="anonymous"></script>
</head>
<body>

    <div class="header">
    <div class="navbar checkout-nav">
        <div class="logo1">
            <a href="HomePage.php"><p>NextGen</p></a>
        </div>

        <div class="checkout-cart">
        <a href="ShoppingCart.php"><i class="fa-solid fa-basket-shopping"></i></a>
    </div>

    </div>
<hr>

<div class="checkout-content">

<form class="checkout" action="Checkout.php" method="POST">



        <input type="hidden" name="txtOrderID" value="<?php echo $orderid ?>" readonly />
        <input type="hidden" name="txtCustomerID" value="<?php echo $cid ?>" readonly />
        <input type="hidden" name="txtTotalQuantity" value="<?php echo CalculateTotalQty() ?>" readonly />
        <input type="hidden" name="txtTotalPrice" value="<?php echo CalculateTotalPrice() ?>" readonly />

        <div class="checkout-input">
            <label>Contact</label><br>
            <input type="text" name="txtContact" value="" placeholder="Enter Phone Number" required />
        </div>

        <div class="checkout-input">
            <label>Order Date</label><br>
            <input type="text" name="txtOrderDate" value="<?php echo date('Y-m-d') ?>" readonly />
        </div>

       

        <div class="checkout-input">
            <label>Address</label><br>
            <input type="text" name="txtAddress" value="" placeholder="Enter Address" required />
        </div>

        <div class="checkout-input">
            <label>Township</label>
            <select name="cboTownship" class="township-box">
            <?php 
                $select="SELECT * from Townships";
                $run=mysqli_query($connection,$select);
                $count=mysqli_num_rows($run);

                for ($i=0; $i < $count ; $i++)
                {
                    $data=mysqli_fetch_array($run);
                    $TownshipID=$data['TownshipID'];
                    $TownshipName=$data['TownshipName'];

                    echo"<option value='$TownshipID'>$TownshipName</option>";
                }
             ?>
        </select>
        </div>

         <div class="checkout-input">
            <label>Delivery Date</label><br>
            <input type="text" name="txtDeliveryDate" value="<?php echo date('Y-m-d', strtotime('+3 days')) ?>" readonly />
        </div>

        <div class="checkout-input">
            <label>Delivery</label>
            <select name="cboDelivery" class="township-box">
            <?php 
                $select1="SELECT * from Delivery";
                $run1=mysqli_query($connection,$select1);
                $count1=mysqli_num_rows($run1);

                for ($i=0; $i < $count1 ; $i++)
                {
                    $data1=mysqli_fetch_array($run1);
                    $DeliveryID=$data1['DeliveryID'];
                    $Time=$data1['DeliveryTime'];

                    echo"<option value='$DeliveryID'>$Time</option>";
                }
             ?>
        </select>
        </div>

        <div class="checkout-input">
            <label>Payment</label>
            <p>Cash on Delivery (COD)</p>
        </div>

        <input type="submit" name="btnOrder" class="btn7" value="Complete Order">



    
</form>
<hr>
<div class="order-summary">
    <p>Order Summary</p>

    <table>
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
                   <img src='images/<?php echo $ProductImage ?>'>
                </td>
                <td>
                        <p><?php echo $ProductName ?></p>
                        <span>Quantity-<?php echo $Quantity ?></span>
                    
                </td>
                <td data-label="Sub-Total"><p>K<?php echo $Price*$Quantity ?> </p></td>
                </tr>
            </tbody>
                <?php
            }
            ?>
    </table>
    <table>
        <tr>
            <td>
                <p>Delivery - Free<p>
            </td>
        </tr>
        <tr>
            <td class="total">
                Total - K<?php echo CalculateTotalPrice() ?>
            </td>
        </tr>
    </table>
     <input type="submit" name="btnOrder" class="btn7 btn7-1" value="Complete Order">
</div>

</div>

</body>
</html>