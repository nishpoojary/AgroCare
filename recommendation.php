<?php
include "config.php";

if(isset($_POST['search'])){
    $plant = $_POST['plant'];

    $sql = "SELECT p.*, f.fertilizer_name 
            FROM plants p
            JOIN fertilizers f ON p.fertilizer_id=f.id
            WHERE plant_name='$plant'";

    $result = mysqli_query($conn,$sql);
    $data = mysqli_fetch_assoc($result);
}
?>

<form method="POST">
<input type="text" name="plant" placeholder="Enter Plant Name" required>
<button name="search">Search</button>
</form>

<?php if(isset($data)){ ?>
<h3>Plant Details</h3>
Sunlight: <?php echo $data['sunlight']; ?><br>
Water: <?php echo $data['water_requirement']; ?><br>
Soil: <?php echo $data['soil_type']; ?><br>
Temperature: <?php echo $data['temperature']; ?><br>
Recommended Fertilizer: <?php echo $data['fertilizer_name']; ?>
<?php } ?>
