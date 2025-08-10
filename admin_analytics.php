<?php
include("header.php");

if (!isset($_SESSION["username"])) {
    header("location:index.php");
    exit();
}

include 'config.php';

$currency = "₹"; // Rupee symbol

// Fetch data for year-wise analytics
$yearWiseResult = $mysqli->query("SELECT YEAR(date) as year, COUNT(*) as totalOrders FROM orders GROUP BY YEAR(date)");
$yearWiseData = [];
while ($row = $yearWiseResult->fetch_assoc()) {
    if (isset($row['year'])) {
        $yearWiseData[$row['year']] = $row['totalOrders'];
    }
}

// Fetch data for month-wise analytics
$monthWiseResult = $mysqli->query("SELECT YEAR(date) as year, MONTH(date) as month, COUNT(*) as totalOrders FROM orders GROUP BY YEAR(date), MONTH(date)");
$monthWiseData = [];
while ($row = $monthWiseResult->fetch_assoc()) {
    $month = date("F", mktime(0, 0, 0, $row['month'], 1));
    $year = $row['year'];
    $monthWiseData["$month $year"] = $row['totalOrders'];
}

// Fetch data for date-wise analytics
$dateWiseResult = $mysqli->query("SELECT DATE(date) as orderDate, COUNT(*) as totalOrders FROM orders GROUP BY DATE(date)");
$dateWiseData = [];
while ($row = $dateWiseResult->fetch_assoc()) {
    if (isset($row['orderDate'])) {
        $dateWiseData[$row['orderDate']] = $row['totalOrders'];
    }
}
?>

<!-- Display year-wise chart -->
<div class="row" style="margin-top: 20px;">
    <div class="large-6">
        <h3>Year-wise Orders</h3>
        <canvas id="yearWiseChart" width="400" height="300"></canvas>
    </div>
    <div class="large-6">
        <h3>Year-wise Table</h3>
        <table border="1">
            <tr>
                <th>Year</th>
                <th>Total Orders</th>
            </tr>
            <?php foreach ($yearWiseData as $year => $totalOrders) : ?>
                <tr>
                    <td><?php echo $year; ?></td>
                    <td><?php echo $totalOrders; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Display month-wise chart -->
<div class="row" style="margin-top: 20px;">
    <div class="large-6">
        <h3>Month-wise Orders</h3>
        <canvas id="monthWiseChart" width="400" height="300"></canvas>
    </div>
    <div class="large-6">
        <h3>Month-wise Table</h3>
        <table border="1">
            <tr>
                <th>Month-Year</th>
                <th>Total Orders</th>
            </tr>
            <?php foreach ($monthWiseData as $monthYear => $totalOrders) : ?>
                <tr>
                    <td><?php echo $monthYear; ?></td>
                    <td><?php echo $totalOrders; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Display date-wise chart -->
<div class="row" style="margin-top: 20px;">
    <div class="large-6">
        <h3>Date-wise Orders</h3>
        <canvas id="dateWiseChart" width="400" height="300"></canvas>
    </div>
    <div class="large-6">
        <h3>Date-wise Table</h3>
        <table border="1">
            <tr>
                <th>Date</th>
                <th>Total Orders</th>
            </tr>
            <?php foreach ($dateWiseData as $date => $totalOrders) : ?>
                <tr>
                    <td><?php echo $date; ?></td>
                    <td><?php echo $totalOrders; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- JavaScript for Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var yearWiseData = <?php echo json_encode($yearWiseData); ?>;
    var monthWiseData = <?php echo json_encode($monthWiseData); ?>;
    var dateWiseData = <?php echo json_encode($dateWiseData); ?>;
    var ctxYearWise = document.getElementById('yearWiseChart').getContext('2d');
    var ctxMonthWise = document.getElementById('monthWiseChart').getContext('2d');
    var ctxDateWise = document.getElementById('dateWiseChart').getContext('2d');

    // Create bar chart for year-wise orders
    var yearWiseChart = new Chart(ctxYearWise, {
        type: 'bar',
        data: {
            labels: Object.keys(yearWiseData),
            datasets: [{
                label: 'Year-wise Orders',
                data: Object.values(yearWiseData),
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Create bar chart for month-wise orders
    var monthWiseChart = new Chart(ctxMonthWise, {
        type: 'bar',
        data: {
            labels: Object.keys(monthWiseData),
            datasets: [{
                label: 'Month-wise Orders',
                data: Object.values(monthWiseData),
                backgroundColor: 'rgba(255, 159, 64, 0.5)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Create line chart for date-wise orders
    var dateWiseChart = new Chart(ctxDateWise, {
        type: 'line',
        data: {
            labels: Object.keys(dateWiseData),
            datasets: [{
                label: 'Date-wise Orders',
                data: Object.values(dateWiseData),
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php
include("footer.php");
?>
