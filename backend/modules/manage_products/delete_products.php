<?php
include("../../config/connection.php");

if (isset($_GET['id']) && isset($_GET['mode'])) {
    $product_id = intval($_GET['id']);
    $mode = $_GET['mode'];

    if ($mode === 'delete') {
        // Xóa hoàn toàn
        $sql_delete = "DELETE FROM tblproduct WHERE product_id = $product_id";
        mysqli_query($mysqli, $sql_delete);
    } elseif ($mode === 'hide') {
        // Set product_enabled = 0
        $sql_update = "UPDATE tblproduct SET product_enabled = 0 WHERE product_id = $product_id";
        mysqli_query($mysqli, $sql_update);
    }

    header('Location: ../../index.php?product=product_list');
}
?>
