<?php
include("../../config/connection.php");
if (isset($_GET['id'])) {
    $category_id = $_GET['id'];
    $sql = "DELETE FROM tblcategory where category_id = $category_id"; //xóa sản phẩm có form cat_list
    mysqli_query($mysqli,$sql);
    header('location:../../index.php?category=cat_list');//chuyển hướng đến danh sách danh mục
}