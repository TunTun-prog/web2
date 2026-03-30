<?php
include("../../config/connection.php");
if (isset($_POST['submit'])) {
    $id = $_GET['id'];
    $admin_fullname = $_POST['admin_fullname'];
    $admin_address = $_POST['admin_address'];
    $admin_phone = $_POST['admin_phone'];
    $sql_change = "UPDATE tbladmin SET admin_fullname =  '$admin_fullname', admin_address =  '$admin_address', admin_phone =  '$admin_phone' WHERE admin_id = '$id'";
    mysqli_query($mysqli, $sql_change);
    if($_POST['user_password'] != "") {
        $admin_password = md5($_POST['admin_password']);
        $sql_update = "UPDATE tbladmin SET admin_password =  '$admin_password' WHERE admin_id = '$id'";
        mysqli_query($mysqli, $sql_update);
    }
}
header('location:../../index.php?admin=admin_list');
?>