<?php
include "config.php";

$result = mysqli_query($conn,"SELECT * FROM fertilizers");

while($row = mysqli_fetch_assoc($result)){
    echo "<h3>".$row['fertilizer_name']."</h3>";
    echo "Price: ".$row['price']."<br>";
    echo "Stock: ".$row['stock']."<br>";
    echo "<a href='add_to_cart.php?id=".$row['id']."'>Buy</a><hr>";
}
?>
