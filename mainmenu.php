<!-- Programmer Name: 26 -->
<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Order</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="mainmenu.css">
</head>
<body>
    <div class="container">
        <h1>Main Menu</h1>
        <form action="action.php" method="post" onsubmit="return confirmDelete()">
            <label for="action">Select Action:</label>
            <select id="action" name="action" onchange="showFields()">
                <option value="">--Choose an action--</option>
                <option value="list_menu_items">List Menu Items</option>
                <option value="insert_order">Insert New Order</option>
                <option value="delete_menu_item">Delete Menu Item</option>
                <option value="modify_menu_item">Modify Menu Item</option>
                <option value="list_inactive_drivers">List Drivers with No Deliveries</option>
                <option value="view_order_details">View Order Details</option>
            </select>

            <div id="dynamicFields"></div>

            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
	function confirmDelete(){
	    const action = document.getElementById("action").value;
	    if(action==="delete_menu_item"){
		return confirm("Are you sure you want to delete this menu item?");
	    }
	    return true;
	}
        function showFields() {
            const action = document.getElementById("action").value;
            let fields = "";

            switch (action) {
                case "list_menu_items":
                    fields = `
                        <label>Order By:</label>
                        <input type="radio" name="order_by" value="dishname" checked> Dish Name
                        <input type="radio" name="order_by" value="price"> Price<br>
                        <label>Order Direction:</label>
                        <input type="radio" name="order_dir" value="asc" checked> Ascending
                        <input type="radio" name="order_dir" value="desc"> Descending
                    `;
                    break;

		case "insert_order":
		    fields = `
		        <label for="orderid">Order ID:</label>
		        <input type="text" id="orderid" name="orderid" required>
		        <label for="deladdress">Delivery Address:</label>
		        <input type="text" id="deladdress" name="deladdress" required>
		        <label for="dateplaced">Date Placed:</label>
		        <input type="date" id="dateplaced" name="dateplaced" required>
		        <label for="timeplaced">Time Placed:</label>
		        <input type="time" id="timeplaced" name="timeplaced" required>
		        <label for="timedelivered">Time Delivered:</label>
		        <input type="time" id="timedelivered" name="timedelivered" required>
		        <label for="pickuporder">Pickup Order (Y or N):</label>
		        <input type="text" id="pickuporder" name="pickuporder" required>
		        <label for="deliveryrating">Delivery Rating (1-5):</label>
		        <input type="number" id="deliveryrating" name="deliveryrating" min="1" max="5" required>
		        <label for="driverid">Select Driver:</label>
		        <select id="driverid" name="driverid" required>
		            <?php
		            include 'connecttodb.php';
		            $query = "SELECT driverid, firstname, lastname FROM driver";
		            $result = mysqli_query($connection, $query);
		            while ($row = mysqli_fetch_assoc($result)) {
		                echo "<option value='{$row['driverid']}'>{$row['firstname']} {$row['lastname']}</option>";
		            }
		            mysqli_close($connection);
		            ?>
		        </select>
		        <label for="cusid">Select Customer:</label>
		        <select id="cusid" name="cusid" required>
		            <?php
		            include 'connecttodb.php';
		            $query = "SELECT cusid, firstname, lastname FROM customer";
		            $result = mysqli_query($connection, $query);
		            while ($row = mysqli_fetch_assoc($result)) {
		                echo "<option value='{$row['cusid']}'>{$row['firstname']} {$row['lastname']}</option>";
		            }
		            mysqli_close($connection);
		            ?>
		        </select>
		        <label for="menu_item_id">Menu Item:</label>
		                <select id="menu_item_id" name="menu_item_id" required>
		                    <?php
		                    include 'connecttodb.php';
		                    $query = "SELECT menuitemid, dishname FROM menuitem";
		                    $result = mysqli_query($connection, $query);
		                    while ($row = mysqli_fetch_assoc($result)) {
		                        echo "<option value='{$row['menuitemid']}'>{$row['dishname']}</option>";
		                    }
		                    mysqli_close($connection);
		                    ?>
		                </select>
				<label for="menu_item_quantity">Quantity:</label>
		                <input type="number" id="menu_item_quantity" name="menu_item_quantity" min="1" placeholder="Quantity" required>
		    `;
		    break;

                case "delete_menu_item":
                    fields = `
                        <label for="menu_item_id">Menu Item ID:</label>
                        <input type="text" id="menu_item_id" name="menu_item_id" required>
                    `;
                    break;

                case "modify_menu_item":
                    fields = `
                        <label for="modify_menu_item_id">Menu Item ID:</label>
                        <input type="text" id="modify_menu_item_id" name="modify_menu_item_id" required>
                        <label for="new_price">New Price:</label>
                        <input type="number" id="new_price" name="new_price" step="0.01" required>
                        <label for="new_calories">New Calories:</label>
                        <input type="number" id="new_calories" name="new_calories" required>
                    `;
                    break;

                case "list_inactive_drivers":
                    break;

                case "view_order_details":
                    fields = `
                        <label for="order_id_view">Order ID:</label>
                        <input type="text" id="order_id_view" name="order_id_view" required>
                    `;
                    break;

                default:
                    fields = "";
                    break;
            }

            document.getElementById("dynamicFields").innerHTML = fields;
        }
    </script>
</body>
</html>
