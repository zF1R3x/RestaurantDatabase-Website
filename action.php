<!-- Programmer Name: 26 -->
<!-- Handle all the actions chosen by the user -->
<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Order</title>
    <link href="https://fonts.googleapis.com" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="mainmenu.css">
</head>
<body>
<h1>Result</h1>
<main>
<?php
include 'connecttodb.php';
// Error Messages
function displayError($message) {
    echo "<p style='color: red;'>Error: $message</p>";
    exit();
}

// Success Messages
function displaySuccess($message) {
    echo "<p style='color: green;'>Success: $message</p>";
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    switch ($action) {
        case 'list_menu_items':
            // Handle listing menu items
            $orderBy = $_POST['order_by'] ?? 'dishname';
            $orderDir = $_POST['order_dir'] ?? 'asc';

            // Validate order direction
            if (!in_array($orderDir, ['asc', 'desc'])) {
                displayError("Invalid order direction.");
            }

            // Query to fetch menu items
            $query = "SELECT * FROM menuitem ORDER BY $orderBy $orderDir";
            $result = mysqli_query($connection, $query);

            if (!$result) {
                displayError("Failed to fetch menu items: " . mysqli_error($connection));
            }

            echo "<h2>Menu Items</h2>";
            echo "<table border='1'>
                    <tr>
			<th>ID</th>
                        <th>Dish Name</th>
                        <th>Price</th>
                        <th>Calories</th>
			<th>Vegetarian</th>
                    </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
			<td>{$row['menuitemid']}</td>
                        <td>{$row['dishname']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['caloriecount']}</td>
			<td>{$row['veggie']}</td>
                      </tr>";
            }
            echo "</table>";
            break;

	case 'insert_order':
	    // Handle inserting a new order
	    $orderId = $_POST['orderid'];
	    $deladdress = $_POST['deladdress'];
	    $dateplaced = $_POST['dateplaced'];
	    $timeplaced = $_POST['timeplaced'];
	    $timedelivered = $_POST['timedelivered'];
	    $pickuporder = $_POST['pickuporder'];
	    $deliveryrating = $_POST['deliveryrating'];
	    $driverId = $_POST['driverid'];
	    $customerId = $_POST['cusid'];
	    $itemId = $_POST['menu_item_id'];
	    $quantity = $_POST['menu_item_quantity'];

	    // Check ID uniqueness
	    $checkQuery = "SELECT * FROM cusorder WHERE orderid = '$orderId'";
	    $checkResult = mysqli_query($connection, $checkQuery);

	    if (mysqli_num_rows($checkResult) > 0) {
	        displayError("Order ID already exists.");
	    }

	    // Check timeplaced is before timedelivered
	    $datetimePlaced = "$dateplaced $timeplaced";
	    $datetimeDelivered = "$dateplaced $timedelivered"; // Assuming delivery is on the same day
	    if (strtotime($datetimePlaced) >= strtotime($datetimeDelivered)) {
	        displayError("Time placed must be before time delivered.");
	    }

	    // Insert order into cusorder table
	    $insertQuery = "INSERT INTO cusorder (orderid, deladdress, dateplaced, timeplaced, timedelivered, pickuporder, deliveryrating, driverid, cusid) 
	                    VALUES ('$orderId', '$deladdress', '$dateplaced', '$timeplaced', '$timedelivered', '$pickuporder', '$deliveryrating', '$driverId', '$customerId')";
	    if (!mysqli_query($connection, $insertQuery)) {
	        displayError("Failed to insert order: " . mysqli_error($connection));
	    }

	    // Insert order item into overallorder table
	    $itemQuery = "INSERT INTO overallorder (orderid, menuitemid, quantity) 
	                  VALUES ('$orderId', '$itemId', '$quantity')";
	    if (!mysqli_query($connection, $itemQuery)) {
	        displayError("Failed to insert order item: " . mysqli_error($connection));
	    }

	    displaySuccess("Order inserted successfully.");
	    // Fetch order details
	    $orderQuery = "SELECT cusorder.*, customer.firstname AS cust_firstname, customer.lastname AS cust_lastname, 
	                          driver.firstname AS driver_firstname, driver.lastname AS driver_lastname 
	                   FROM cusorder 
	                   JOIN customer ON cusorder.cusid = customer.cusid 
	                   JOIN driver ON cusorder.driverid = driver.driverid 
	                   WHERE cusorder.orderid = '$orderId'";
	    $orderResult = mysqli_query($connection, $orderQuery);

	    if (mysqli_num_rows($orderResult) == 0) {
	        displayError("Order not found.");
	    }

	    $order = mysqli_fetch_assoc($orderResult);

	    // Fetch order item
	    $itemQuery = "SELECT menuitem.dishname, menuitem.price, overallorder.quantity 
	                  FROM overallorder 
	                  JOIN menuitem ON overallorder.menuitemid = menuitem.menuitemid 
	                  WHERE overallorder.orderid = '$orderId'";
	    $itemResult = mysqli_query($connection, $itemQuery);

	    if (!$itemResult) {
	        displayError("Failed to fetch order item: " . mysqli_error($connection));
	    }

	    $item = mysqli_fetch_assoc($itemResult);

	    // Display order details
	    echo "<h2>Order Details</h2>";
	    echo "<p><strong>Order ID:</strong> {$order['orderid']}</p>";
	    echo "<p><strong>Customer:</strong> {$order['cust_firstname']} {$order['cust_lastname']}</p>";
	    echo "<p><strong>Driver:</strong> {$order['driver_firstname']} {$order['driver_lastname']}</p>";
	    echo "<p><strong>Delivery Address:</strong> {$order['deladdress']}</p>";
	    echo "<p><strong>Date Placed:</strong> {$order['dateplaced']}</p>";
	    echo "<p><strong>Time Placed:</strong> {$order['timeplaced']}</p>";
	    echo "<p><strong>Time Delivered:</strong> {$order['timedelivered']}</p>";
	    echo "<p><strong>Pickup Order:</strong> {$order['pickuporder']}</p>";
	    echo "<p><strong>Delivery Rating:</strong> {$order['deliveryrating']}</p>";

	    // Display order item
	    echo "<h3>Menu Item</h3>";
	    echo "<table border='1'>
	            <tr>
	                <th>Dish Name</th>
	                <th>Price</th>
	                <th>Quantity</th>
	                <th>Total</th>
	            </tr>";

	    $itemTotal = $item['price'] * $item['quantity'];
	    echo "<tr>
	            <td>{$item['dishname']}</td>
	            <td>{$item['price']}</td>
	            <td>{$item['quantity']}</td>
	            <td>$itemTotal</td>
	          </tr>";
	    echo "</table>";
	    break;
        case 'delete_menu_item':
            // Handle deleting a menu item
            $menuItemId = $_POST['menu_item_id'];

            // Check if the menu item exists
            $checkQuery = "SELECT * FROM menuitem WHERE menuitemid = '$menuItemId'";
            $checkResult = mysqli_query($connection, $checkQuery);

            if (mysqli_num_rows($checkResult) == 0) {
                displayError("Menu item does not exist.");
            }

            // Check if the menu item is in any orders
            $orderCheckQuery = "SELECT * FROM overallorder WHERE menuitemid = '$menuItemId'";
            $orderCheckResult = mysqli_query($connection, $orderCheckQuery);

            if (mysqli_num_rows($orderCheckResult) > 0) {
                displayError("Cannot delete menu item: It is associated with existing orders.");
            }

            // Delete the menu item
            $deleteQuery = "DELETE FROM menuitem WHERE menuitemid = '$menuItemId'";
            if (!mysqli_query($connection, $deleteQuery)) {
                displayError("Failed to delete menu item: " . mysqli_error($connection));
            }

            displaySuccess("Menu item deleted successfully.");
            break;

        case 'modify_menu_item':
            // Handle modifying a menu item
            $menuItemId = $_POST['modify_menu_item_id'];
            $newPrice = $_POST['new_price'];
            $newCalories = $_POST['new_calories'];

            // Check if the menu item exists
            $checkQuery = "SELECT * FROM menuitem WHERE menuitemid = '$menuItemId'";
            $checkResult = mysqli_query($connection, $checkQuery);

            if (mysqli_num_rows($checkResult) == 0) {
                displayError("Menu item does not exist.");
            }

            // Update the menu item
            $updateQuery = "UPDATE menuitem 
                            SET price = '$newPrice', caloriecount = '$newCalories' 
                            WHERE menuitemid = '$menuItemId'";
            if (!mysqli_query($connection, $updateQuery)) {
                displayError("Failed to update menu item: " . mysqli_error($connection));
            }

            displaySuccess("Menu item updated successfully.");
            break;

        case 'list_inactive_drivers':
            // Handle listing drivers with no deliveries
            $query = "SELECT driverid, firstname, lastname 
                      FROM driver 
                      WHERE NOT EXISTS
                      (SELECT * FROM cusorder WHERE driver.driverid = cusorder.driverid)";
            $result = mysqli_query($connection, $query);

            if (!$result) {
                displayError("Failed to fetch inactive drivers: " . mysqli_error($connection));
            }

            echo "<h2>Drivers with No Deliveries</h2>";
            echo "<table border='1'>
                    <tr>
                        <th>Driver ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                    </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['driverid']}</td>
                        <td>{$row['firstname']}</td>
                        <td>{$row['lastname']}</td>
                      </tr>";
            }
            echo "</table>";
            break;

        case 'view_order_details':
            // Handle viewing order details
            $orderId = $_POST['order_id_view'];

            // Fetch order details
            $orderQuery = "SELECT cusorder.*, customer.firstname AS cust_firstname, customer.lastname AS cust_lastname, 
                                  driver.firstname AS driver_firstname, driver.lastname AS driver_lastname 
                           FROM cusorder 
                           JOIN customer ON cusorder.cusid = customer.cusid 
                           JOIN driver ON cusorder.driverid = driver.driverid 
                           WHERE cusorder.orderid = '$orderId'";
            $orderResult = mysqli_query($connection, $orderQuery);

            if (mysqli_num_rows($orderResult) == 0) {
                displayError("Order not found.");
            }

            $order = mysqli_fetch_assoc($orderResult);

            // Fetch order items
            $itemsQuery = "SELECT menuitem.dishname, menuitem.price, overallorder.quantity 
                            FROM overallorder 
                            JOIN menuitem ON overallorder.menuitemid = menuitem.menuitemid 
                            WHERE overallorder.orderid = '$orderId'";
            $itemsResult = mysqli_query($connection, $itemsQuery);

            if (!$itemsResult) {
                displayError("Failed to fetch order items: " . mysqli_error($connection));
            }

            // Display order details
            echo "<h2>Order Details</h2>";
            echo "<p><strong>Order ID:</strong> {$order['orderid']}</p>";
            echo "<p><strong>Customer:</strong> {$order['cust_firstname']} {$order['cust_lastname']}</p>";
            echo "<p><strong>Driver:</strong> {$order['driver_firstname']} {$order['driver_lastname']}</p>";
            echo "<p><strong>Order Time:</strong> {$order['timeplaced']}</p>";
            echo "<p><strong>Delivery Time:</strong> {$order['timedelivered']}</p>";
            echo "<p><strong>Rating:</strong> {$order['deliveryrating']}</p>";

            // Display order items
            echo "<h3>Menu Items</h3>";
            echo "<table border='1'>
                    <tr>
                        <th>Dish Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>";

            $totalPrice = 0;
            while ($item = mysqli_fetch_assoc($itemsResult)) {
                $itemTotal = $item['price'] * $item['quantity'];
                $totalPrice += $itemTotal;
                echo "<tr>
                        <td>{$item['dishname']}</td>
                        <td>{$item['price']}</td>
                        <td>{$item['quantity']}</td>
                        <td>$itemTotal</td>
                      </tr>";
            }
            echo "<tr>
                    <td colspan='3'><strong>Total Price:</strong></td>
                    <td><strong>$totalPrice</strong></td>
                  </tr>";
            echo "</table>";
            break;

        default:
            displayError("Invalid action selected.");
            break;
    }
} else {
    displayError("Invalid request method.");
}
mysqli_close($connection);
?>
</main>
</body>
</html>
