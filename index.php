<?php
require_once 'config/db.php';
require_once 'controllers/restaurantController.php';
require_once 'controllers/orderController.php';

echo "<h1>Food Delivery System</h1>";
echo "<a href='views/add_restaurant.php'>Add Restaurant</a> | ";
echo "<a href='views/add_order.php'>Add Order</a>";
?>
