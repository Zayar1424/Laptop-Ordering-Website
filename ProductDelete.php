<?php 	
include('Connection.php');

$PID=$_REQUEST['PDID'];

$delete="DELETE FROM Products WHERE ProductID='$PID'";
$statement=mysqli_query($connection,$delete);

if ($statement) 
{
	echo "<script>window.alert('Delete successful.')</script>";
	echo "<script>window.location='Product.php'</script>";
}
else
{
	echo "<script>window.alert('Delete Failed.')</script>";
}

?>