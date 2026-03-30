<?php 
include("../../config/connection.php");

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Truy vấn trạng thái hiện tại
    $sql_check = "SELECT user_enabled FROM tbluser WHERE user_id = $user_id";
    $result = mysqli_query($mysqli, $sql_check);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $current_status = $row['user_enabled'];
        $new_status = ($current_status == 1) ? 0 : 1;

        // Cập nhật trạng thái mới
        $sql_update = "UPDATE tbluser SET user_enabled = $new_status WHERE user_id = $user_id";
        mysqli_query($mysqli, $sql_update);
    }

    header('Location: ../../index.php?user=user_list');
}
?>
