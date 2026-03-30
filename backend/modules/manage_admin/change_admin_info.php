<?php
if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];
    $sql_getAdmin = "SELECT * FROM tbladmin where admin_id = $admin_id";
    $query_getAdmin = mysqli_query($mysqli, $sql_getAdmin);
    $row = mysqli_fetch_array($query_getAdmin);
}
?>

<div>
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold">
                Thay đổi thông tin nhân viên
            </div>
            <div class="card-body">
                <form action="modules/manage_admin/change.php?id=<?= $admin_id?>" method="POST">
                    <div class="form-group">
                        <label for="fullname">Tên đầy đủ: </label>
                        <input required class="form-control" type="text" name="admin_fullname" id="fullname"
                               value="<?php echo $row['admin_fullname'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="address">Địa chỉ: </label>
                        <input required class="form-control" type="text" name="admin_address" id="address"
                               value="<?php echo $row['admin_address'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Số điện thoại: </label>
                        <input required class="form-control" type="text" name="admin_phone" id="phone"
                               value="<?php echo $row['admin_phone'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Password: </label>
                        <input class="form-control" type="text" name="Admin_password" id="password">
                    </div>
                    <input type="submit" class="btn btn-primary" name="submit" value="Lưu">
                </form>
            </div>
        </div>
    </div>
</div>
