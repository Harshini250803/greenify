<?php
// Start the session
session_start();
include("header.php");
include 'config.php';

if (isset($_SESSION['cart'])) {
    $total = 0;
    $invoiceContent = ''; // Variable to store the invoice content

    // Initialize the total quantity of products purchased
    $totalQuantity = 0;

    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $result = $mysqli->query("SELECT * FROM products WHERE id = " . $product_id);

        if ($result && $obj = $result->fetch_object()) {
            $cost = $obj->price * $quantity;
            $total += $cost; // Accumulate the total cost
            $totalQuantity += $quantity; // Accumulate the total quantity

            $user = $_SESSION["username"];

            $query = $mysqli->query("INSERT INTO orders (product_code, product_name, product_desc, price, units, total, email) VALUES ('$obj->product_code', '$obj->product_name', '$obj->product_desc', $obj->price, $quantity, $cost, '$user')");

            if ($query) {
                // Construct invoice content for this item
                $invoiceContent .= '<tr>';
                $invoiceContent .= '<td>' . $obj->product_code . '</td>';
                $invoiceContent .= '<td>' . $obj->product_name . '</td>';
                $invoiceContent .= '<td>' . $obj->price . '</td>';
                $invoiceContent .= '<td>' . $quantity . '</td>';
                $invoiceContent .= '<td>' . $cost . '</td>';
                $invoiceContent .= '</tr>';

                $newqty = $obj->qty - $quantity;
                if ($mysqli->query("UPDATE products SET qty = " . $newqty . " WHERE id = " . $product_id)) {
                    // Product quantity updated
                }
            }
        }
    }
    
    // Construct the full HTML invoice based on the collected items
    $invoice = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Invoice</title>
        <!-- Add CSS styling for the invoice here -->
        <style>
            /* Define styles for the invoice */
            /* Example styles */
            body {
                font-family: Arial, sans-serif;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            .a{
             float:center;
             width:10%;
                padding: 4px;
                text-align: center;
                background-color: gray;
            }
            th {
                background-color: #f2f2f2;
            }
            /* Add more styles for invoice formatting */
        </style>
    </head>
    <body>
        <div class="invoice">
            <center><h1>Invoice</h1></center>
            <p>Date: ' . date("Y-m-d") . '</p>
            <p>Time: ' . date("H:i:s") . '</p>
            <p>Username: ' . $_SESSION["username"] . '</p>
            <p>Total Quantity: ' . $totalQuantity . '</p>
            <table>
                <thead>
                    <tr>
                        <th>Product Code</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>'
                . $invoiceContent . // Add collected invoice content here
                '</tbody>
            </table>
            <p>Total Amount: ' . $total . '</p>
        </div>
      <div class="a">  <a href="index.php"><center>BACK</center></a></div>
    </body>
    </html>';

    // Display the invoice content
    echo $invoice;

    // Clear the cart
    unset($_SESSION['cart']);
}include("footer.php");
?>
