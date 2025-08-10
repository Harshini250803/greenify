<?php
// Start the session
if(session_id() == '' || !isset($_SESSION)) {
    session_start();
}

include 'config.php';

if(isset($_SESSION['cart'])) {
    $total = 0;
    $invoiceContent = ''; // Variable to store the invoice content

    foreach($_SESSION['cart'] as $product_id => $quantity) {
        $result = $mysqli->query("SELECT * FROM products WHERE id = ".$product_id);

        if($result){
            if($obj = $result->fetch_object()) {
                $cost = $obj->price * $quantity;

                $user = $_SESSION["username"];

                $query = $mysqli->query("INSERT INTO orders (product_code, product_name, product_desc, price, units, total, email) VALUES('$obj->product_code', '$obj->product_name', '$obj->product_desc', $obj->price, $quantity, $cost, '$user')");

                if($query){
                    // Construct invoice content for this item
                    $invoiceContent .= '<tr>';
                    $invoiceContent .= '<td>' . $obj->product_code . '</td>';
                    $invoiceContent .= '<td>' . $obj->product_name . '</td>';
                    $invoiceContent .= '<td>' . $obj->price . '</td>';
                    $invoiceContent .= '<td>' . $quantity . '</td>';
                    $invoiceContent .= '<td>' . $cost . '</td>';
                    $invoiceContent .= '</tr>';

                    $newqty = $obj->qty - $quantity;
                    if($mysqli->query("UPDATE products SET qty = ".$newqty." WHERE id = ".$product_id)){
                        // Product quantity updated
                    }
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
            th {
                background-color: #f2f2f2;
            }
            /* Add more styles for invoice formatting */
        </style>
    </head>
    <body>
        <div class="invoice">
            <h1>Invoice</h1>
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
        </div>
    </body>
    </html>';

    // Save the invoice content to a file
    $file = 'invoice_' . date('YmdHis') . '.html'; // Define a unique filename
    file_put_contents($file, $invoice);

    // Display a download link/button for the invoice
    if (file_exists($file)) {
        echo '<a href="' . $file . '" download="invoice.html">Download Invoice</a>';
        // Alternatively, you can use a button element:
        echo '<button onclick="location.href=\'' . $file . '\'">Download Invoice</button>';
        exit; // Stop further execution
    }



    header("Location: success.php");

    unset($_SESSION['cart']);
}
?>
