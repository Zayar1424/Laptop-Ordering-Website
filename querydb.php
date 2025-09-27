<?php

	 include('Connection.php');

	//  $Staff="Create table Staff
	// (
	// 	StaffID int not NULL primary key AUTO_INCREMENT,
	// 	FirstName varchar(30),
	// 	LastName varchar(30),
	// 	PhoneNumber varchar(30),
	// 	Address varchar(50),
	// 	Role varchar(50),
	// 	Email varchar(50),
	// 	Password varchar(30)
	// )";
	// $query=mysqli_query($connection,$Staff);

	// if ($query) 
	// {
	// 	echo "Staff table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	// $Customers="Create table Customers
	// (
	// 	CustomerID int not NULL primary key AUTO_INCREMENT,
	// 	FirstName varchar(30),
	// 	SurName varchar(30),
	// 	PhoneNumber varchar(30),
	// 	Address varchar(50),
	// 	Email varchar(50),
	// 	Password varchar(30)
	// )";
	// $query=mysqli_query($connection,$Customers);

	// if ($query) 
	// {
	// 	echo "Customers table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	// $Suppliers="Create table Suppliers
	// (
	// 	SupplierID int not NULL primary key AUTO_INCREMENT,
	// 	SupplierName varchar(30),
	// 	Email varchar(50),
	// 	PhoneNumber varchar(30),
	// 	Address varchar(50)
	// )";
	// $query=mysqli_query($connection,$Suppliers);

	// if ($query) 
	// {
	// 	echo "Suppliers table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//  $Purchase="Create table Purchase
	// (
	// 	PurchaseID varchar(30) Not Null primary key,
	// 	PurchaseDate date,
	// 	PurchaseQty int,
	// 	TotalPrice int,
	// 	SupplierID int,
	// 	StaffID int,
	// 	Foreign Key(SupplierID) references Suppliers(SupplierID),
	// 	Foreign Key(StaffID) references Staff(StaffID)
	// )";
	// $query=mysqli_query($connection,$Purchase);

	// if ($query) 
	// {
	// 	echo "Purchase table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	// $PurchaseDetail="Create table PurchaseDetail
	// (
	// 	PurchaseID varchar(30),
	// 	ProductID int,
	// 	UnitQty int,
	// 	UnitPrice int,
	// 	Subtotal int,
	// 	Foreign Key(PurchaseID) references Purchase(PurchaseID),
	// 	Foreign Key(ProductID) references Products(ProductID),
	// 	Primary Key(PurchaseID,ProductID)
	// )";
	// $query=mysqli_query($connection,$PurchaseDetail);

	// if ($query) 
	// {
	// 	echo "PurchaseDetial table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//  $Brands="Create table Brands
	// (
	// 	BrandID int not NULL primary key AUTO_INCREMENT,
	// 	BrandName varchar(30)
	// )";
	// $query=mysqli_query($connection,$Brands);

	// if ($query) 
	// {
	// 	echo "Brands table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//  $Products="Create table Products
	// (
	// 	ProductID int not NULL primary key AUTO_INCREMENT,
	// 	ProductName varchar(250),
	// 	BrandID int,
	// 	Type varchar(50),
	// 	SKU varchar(50),
	// 	Warranty varchar(20),
	// 	Description varchar(350),
	// 	Image varchar(255),
	// 	Price int,
	// 	Quantity int,
	// 	Foreign Key(BrandID) references Brands(BrandID)
	// )";
	// $query=mysqli_query($connection,$Products);

	// if ($query) 
	// {
	// 	echo "Products table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//  $Couriers="Create table Couriers
	// (
	// 	CourierID int not NULL primary key AUTO_INCREMENT,
	// 	CourierName varchar(50),
	// 	Email varchar(60),
	// 	PhoneNumber varchar(30)
	// )";
	// $query=mysqli_query($connection,$Couriers);

	// if ($query) 
	// {
	// 	echo "Couriers table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//  $Delivery="Create table Delivery
	// (
	// 	DeliveryID varchar(30) Not Null primary key,
	// 	DeliveryTime varchar(60),
	// 	CourierID int,
	// 	Foreign Key(CourierID) references Couriers(CourierID)
	// )";
	// $query=mysqli_query($connection,$Delivery);

	// if ($query) 
	// {
	// 	echo "Delivery table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//   $Townships="Create table Townships
	// (
	// 	TownshipID int not NULL primary key AUTO_INCREMENT,
	// 	TownshipName varchar(60)
	// )";
	// $query=mysqli_query($connection,$Townships);

	// if ($query) 
	// {
	// 	echo "Townships table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//  	$Customers="Create table Customers
	// (
	// 	CustomerID int not NULL primary key AUTO_INCREMENT,
	// 	FirstName varchar(50),
	// 	SurName varchar(50),
	// 	PhoneNumber varchar(30),
	// 	Email varchar(50),
	// 	Password varchar(30)
	// )";
	// $query=mysqli_query($connection,$Customers);

	// if ($query) 
	// {
	// 	echo "Customers table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	//   $Orders="Create table Orders
	// (
	// 	OrderID varchar(30) Not Null primary key,
	// 	OrderDate date,
	// 	OrderQty int,
	// 	TotalPrice int,
	// 	Contact varchar(60),
	// 	Address varchar(255),
	// 	TownshipID int,
	// 	DeliveryDate date,
	// 	DeliveryID varchar(30),
	// 	CustomerID int,
	// 	Foreign Key(TownshipID) references Townships(TownshipID),
	// 	Foreign Key(DeliveryID) references Delivery(DeliveryID),
	// 	Foreign Key(CustomerID) references Customers(CustomerID)
	// )";
	// $query=mysqli_query($connection,$Orders);

	// if ($query) 
	// {
	// 	echo "Orders table set up successfully.";
	// }
	// else
	// {
	// 	echo "Error in DB statement.";
	// }

	 $OrderDetail="Create table OrderDetail
	(
		OrderID varchar(30),
		ProductID int,
		UnitQty int,
		UnitPrice int,
		Subtotal int,
		Foreign Key(OrderID) references Orders(OrderID),
		Foreign Key(ProductID) references Products(ProductID),
		Primary Key(OrderID,ProductID)
	)";
	$query=mysqli_query($connection,$OrderDetail);

	if ($query) 
	{
		echo "OrderDetail table set up successfully.";
	}
	else
	{
		echo "Error in DB statement.";
	}

?>