<?php
include("../../config/connection.php");

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $sql = "SELECT COUNT(*) as total FROM tblorder_details WHERE product_id = $product_id";
    $result = mysqli_query($mysqli, $sql);
    $row = mysqli_fetch_assoc($result);

    $sold = ($row['total'] > 0) ? true : false;

    echo json_encode(['sold' => $sold]);
}
?>
