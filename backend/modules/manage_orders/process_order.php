<?php 
include("../../config/connection.php");

$process = $_GET['process'] ?? '';
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Hứng các tham số filter để truyền ngược lại dashboard
$filter_status  = $_GET['filter_status'] ?? '';
$filter_from    = $_GET['filter_from'] ?? '';
$filter_to      = $_GET['filter_to'] ?? '';
$filter_address = $_GET['filter_address'] ?? '';

// Tạo chuỗi query để quay về đúng vị trí lọc
$return_url = "../../index.php?order=order_dashboard&filter_status=$filter_status&filter_from=$filter_from&filter_to=$filter_to&filter_address=" . urlencode($filter_address);

if ($order_id > 0) {
    if ($process == 'cancel') {
        // 1. Cập nhật trạng thái hủy
        mysqli_query($mysqli, "UPDATE tblorder SET order_status = '3' WHERE order_id = $order_id");
        
        // 2. Hoàn kho sản phẩm
        $query_order = mysqli_query($mysqli, "SELECT * FROM tblorder_details WHERE order_id = $order_id");
        while ($row = mysqli_fetch_assoc($query_order)) {
            $p_id = $row['product_id'];
            $qty = $row['quantity'];
            mysqli_query($mysqli, "UPDATE tblproduct SET product_quantity = product_quantity + $qty WHERE product_id = $p_id");
        }
    } 
    elseif ($process == 'approve') {
        mysqli_query($mysqli, "UPDATE tblorder SET order_status = '1' WHERE order_id = $order_id");
    } 
    elseif ($process == 'completed') {
        mysqli_query($mysqli, "UPDATE tblorder SET order_status = '2' WHERE order_id = $order_id");
    }
}

// Chuyển hướng về kèm theo bộ lọc ban đầu
header("Location: $return_url");
exit();
?>