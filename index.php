<?php

// Basic Variables
$name = "Davizy";
$age = 12;
$email = "davizy@example.com";
$gpa = 3.5;

$pizzaPrice = 10.99;
$quantity = 10;
$taxRate = 0.07; // 7%

// Calculations
$totalPrice = $pizzaPrice * $quantity;
$totalWithTax = $totalPrice + ($totalPrice * $taxRate);

// Other variables 
$orderTotal = 109.9;
$users = 1000;
$onlineStatus = "Offline";
$employmentStatus = "Employed";
$forSale = "Yes";

echo "The total price of the order is $$orderTotal <br>";

echo "This is $name <br>";
echo "This is my $age year old <br>";

echo "hello $name <br>";
echo "I like pizza <br>";

echo "My email is $email <br>";

echo "My name is $name and I am $age years old. <br>";

echo "The price of the pizza is $$pizzaPrice <br>";

echo "You are $age years old and your email is $email <br>";

echo "There are $users users and the quantity is $quantity <br>";

echo "The total price is $$totalPrice <br>";

echo "$quantity You would like to order $quantity pizzas and the total price is $$totalPrice <br>";

echo "Your GPA is $gpa <br>";

echo "Your pizza is $$pizzaPrice <br>";

echo "The tax is 7% <br>";

echo "The total price with tax is $$totalWithTax <br>";

echo "The total price for $quantity pizzas with tax is $$totalWithTax <br>";

echo "Online status: $onlineStatus <br>";
echo "Employment status: $employmentStatus <br>";
echo "For sale: $forSale <br>";

echo "You have ordered $quantity pizzas and the total price with tax is $$totalWithTax <br>";

echo "You have ordered $quantity x pizzas <br>";

echo "Your total price with tax is $$totalWithTax <br>";

?>