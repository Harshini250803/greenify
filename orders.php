<?php
include("header.php");

if(!isset($_SESSION["username"])){
  header("location:index.php");
}
include 'config.php';
?>

<div class="row" style="margin-top:10px;">
  <div class="large-12">
    <h3>My COD Orders</h3>
    <hr>

    <?php
      $result = null;
      if ($_SESSION["type"] == "user"){
        $user = $_SESSION["username"];
        $result = $mysqli->query("SELECT * from orders where email='".$user."'");
      } else {
        $result = $mysqli->query("SELECT * FROM ORDERS");
      }
      
      if($result) {
    ?>
    <table>
      <tr>
        <th>Order ID</th>
        <th>Date of Purchase</th>
        <th>Product Code</th>
        <th>Product Name</th>
        <th>Price Per Unit</th>
        <th>Units Bought</th>
        <th>Total Cost</th>
        <?php if ($_SESSION["type"] == "admin") echo '<th>Customer Email Id</th>'; ?>
      </tr>
      <?php
        while($obj = $result->fetch_object()) {
      ?>
      <tr>
        <td><?php echo $obj->id; ?></td>
        <td><?php echo $obj->date; ?></td>
        <td><?php echo $obj->product_code; ?></td>
        <td><?php echo $obj->product_name; ?></td>
        <td><?php echo $obj->price; ?></td>
        <td><?php echo $obj->units; ?></td>
        <td><?php echo $currency . $obj->total; ?></td>
        <?php if ($_SESSION["type"] == "admin") echo '<td>'.$obj->email.'</td>'; ?>
      </tr>
      <?php
        }
      ?>
    </table>
    <?php
      } else {
        echo "No orders found.";
      }
    ?>
  </div>
</div>

<?php 
include("footer.php");
?>
