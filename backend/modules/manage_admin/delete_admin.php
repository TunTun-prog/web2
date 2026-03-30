<?php
include("../../config/connection.php");
if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];
    $sql = "UPDATE tbladmin
    SET admin_enabled = 0, admin_deleted = 1 where admin_id = $admin_id";
    mysqli_query($mysqli,$sql);
    header('location:../../index.php?admin=admin_list');
}
