<?php
include("header.php");

if (!isset($_SESSION["username"])) {
    header("location:index.php");
    exit();
}

include 'config.php';

$currency = "₹"; // Rupee symbol

// Fetch data for date-wise analytics
$dateWiseResult = $mysqli->query("SELECT DATE(date) as orderDate, COUNT(*) as totalOrders, SUM(total) as totalSales, SUM(units) as totalQuantity FROM orders GROUP BY DATE(date)");
$dateWiseData = [];
while ($row = $dateWiseResult->fetch_assoc()) {
    if (isset($row['orderDate'])) {
        $dateWiseData[$row['orderDate']] = [
            'totalOrders' => $row['totalOrders'],
            'totalSales' => $row['totalSales'],
            'totalQuantity' => $row['totalQuantity']
        ];
    }
}

// Fetch data for month-wise analytics
$monthWiseResult = $mysqli->query("SELECT YEAR(date) as year, MONTH(date) as month, COUNT(*) as totalOrders, SUM(total) as totalSales, SUM(units) as totalQuantity FROM orders GROUP BY YEAR(date), MONTH(date)");
$monthWiseData = [];
while ($row = $monthWiseResult->fetch_assoc()) {
    $month = date("F", mktime(0, 0, 0, $row['month'], 1));
    $year = $row['year'];
    $monthWiseData["$month $year"] = [
        'totalOrders' => $row['totalOrders'],
        'totalSales' => $row['totalSales'],
        'totalQuantity' => $row['totalQuantity']
    ];
}

// Fetch data for year-wise analytics
$yearWiseResult = $mysqli->query("SELECT YEAR(date) as year, COUNT(*) as totalOrders, SUM(total) as totalSales, SUM(units) as totalQuantity FROM orders GROUP BY YEAR(date)");
$yearWiseData = [];
while ($row = $yearWiseResult->fetch_assoc()) {
    if (isset($row['year'])) {
        $yearWiseData[$row['year']] = [
            'totalOrders' => $row['totalOrders'],
            'totalSales' => $row['totalSales'],
            'totalQuantity' => $row['totalQuantity']
        ];
    }
}
?>

<!-- Display date-wise analytics in a table format -->
<div class="row" style="margin-top: 20px;">
    <div class="large-12">
        <h3>Date-wise Analytics</h3>
        <table border="1">
            <tr>
                <th>Date</th>
                <th>Total Orders</th>
                <th>Total Sales</th>
                <th>Total Quantity Sold</th>
            </tr>
            <?php foreach ($dateWiseData as $date => $data) : ?>
                <tr>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $data['totalOrders']; ?></td>
                    <td><?php echo $currency . $data['totalSales']; ?></td>
                    <td><?php echo $data['totalQuantity']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Display month-wise analytics in a table format -->
<div class="row" style="margin-top: 20px;">
    <div class="large-12">
        <h3>Month-wise Analytics</h3>
        <table border="1">
            <tr>
                <th>Month-Year</th>
                <th>Total Orders</th>
                <th>Total Sales</th>
                <th>Total Quantity Sold</th>
            </tr>
            <?php foreach ($monthWiseData as $monthYear => $data) : ?>
                <tr>
                    <td><?php echo $monthYear; ?></td>
                    <td><?php echo $data['totalOrders']; ?></td>
                    <td><?php echo $currency . $data['totalSales']; ?></td>
                    <td><?php echo $data['totalQuantity']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Display year-wise analytics in a table format -->
<div class="row" style="margin-top: 20px;">
    <div class="large-12">
        <h3>Year-wise Analytics</h3>
        <table border="1">
            <tr>
                <th>Year</th>
                <th>Total Orders</th>
                <th>Total Sales</th>
                <th>Total Quantity Sold</th>
            </tr>
            <?php foreach ($yearWiseData as $year => $data) : ?>
                <tr>
                    <td><?php echo $year; ?></td>
                    <td><?php echo $data['totalOrders']; ?></td>
                    <td><?php echo $currency . $data['totalSales']; ?></td>
                    <td><?php echo $data['totalQuantity']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php
include("footer.php");
?>
