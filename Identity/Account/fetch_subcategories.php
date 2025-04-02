<?php
include("../../database/config.php");

if(isset($_POST['category_id'])) {
    $category_id = $_POST['category_id'];

    $query = "SELECT * FROM subcategories WHERE category_id = '$category_id'";
    $result = $con->query($query);

    if ($result->num_rows > 0) {
        echo '<option value="">Select Subcategory</option>';
        while ($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
    } else {
        echo '<option value="">No Subcategory Found</option>';
    }
}
?>