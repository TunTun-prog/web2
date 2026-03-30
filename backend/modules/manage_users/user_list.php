<?php 
// include("../../config/connection.php");

// Xử lý thêm người dùng mới
if (isset($_POST['btn-add-user'])) {
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $loginname = $_POST['loginname'];
    $password = md5($_POST['password']); // Mã hóa password

    $sql_insert = "INSERT INTO tbluser (user_fullname, user_address, user_phone, user_loginname, user_password, user_created_date, user_enabled) 
                   VALUES ('$fullname', '$address', '$phone', '$loginname', '$password', NOW(), 1)";
    mysqli_query($mysqli, $sql_insert);

    echo "<script>
    alert('Thêm người dùng thành công!');
</script>";
    // Reload lại trang sau khi thêm
    // header('Location: ../../index.php?user=user_list');
    // exit();
}

// Xử lý tìm kiếm
$sql_user = "SELECT * FROM tbluser ORDER BY user_id DESC";
$query_user = mysqli_query($mysqli, $sql_user);
if (isset($_GET['search'])) {
    $user_id = $_GET['search'];
    $query_user = mysqli_query($mysqli, "SELECT * FROM tbluser WHERE user_fullname LIKE '%".$user_id."%' ORDER BY user_id DESC");
    $title = "người dùng tìm kiếm - Kết quả tìm kiếm: '$user_id'";
}
?>



<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <h5 class="m-0 ">Danh sách người dùng</h5>
            <div class="d-flex">
                <form action="" method="GET" class="d-flex mr-2">
                    <input type="text" class="form-control form-search" placeholder="search" name="search">
                    <input type="hidden" name="user" value="user_list">
                    <input type="submit" name="btn-search" value="Search" class="btn btn-info ml-2">
                </form>
                <!-- Nút Thêm người dùng -->
                <button class="btn btn-primary" data-toggle="modal" data-target="#addUserModal">
                    <i class="fa fa-plus"></i> Thêm người dùng
                </button>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped table-checkall">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Tên đầy đủ</th>
                        <th scope="col">Địa chỉ</th>
                        <th scope="col">Số điện thoại</th>
                        <th scope="col">Ngày tạo</th>
                        <th scope="col">Tên đăng nhập</th>
                        <th scope="col">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 0;
                    while($row_user = mysqli_fetch_array($query_user)){
                        $i++;
                    ?>
                    <tr>
                        <th scope="row"><?php echo $i ?></th>
                        <td><?php echo $row_user['user_fullname'] ?></td>
                        <td><?php echo $row_user['user_address'] ?></td>
                        <td><?php echo $row_user['user_phone'] ?></td>
                        <td><?php echo $row_user['user_created_date'] ?></td>
                        <td><?php echo $row_user['user_loginname'] ?></td>
                        <td class="d-flex">
                            <a href="?user=change_user_info&id=<?php echo $row_user['user_id']?>" class="btn btn-success btn-sm rounded text-white mr-2" type="button" data-toggle="tooltip" title="Edit">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <?php 
                                $isEnabled = $row_user['user_enabled'] == 1;
                                $btnClass = $isEnabled ? 'btn-danger' : 'btn-success';
                                $icon = $isEnabled ? 'fa-lock' : 'fa-unlock';
                                $label = $isEnabled ? 'Khóa' : 'Mở khóa';
                            ?>
                            <a href="modules/manage_users/delete_user.php?id=<?php echo $row_user['user_id']; ?>" 
                            class="btn <?php echo $btnClass; ?> btn-sm rounded text-white" 
                            type="button" 
                            data-toggle="tooltip" 
                            title="<?php echo $label; ?>">
                                <i class="fa <?php echo $icon; ?>"></i> <?php echo $label; ?>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm người dùng -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="POST">
          <div class="modal-header">
              <h5 class="modal-title" id="addUserModalLabel">Thêm người dùng mới</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <div class="form-group">
                  <label>Họ và tên</label>
                  <input type="text" class="form-control" name="fullname" required>
              </div>
              <div class="form-group">
                  <label>Địa chỉ</label>
                  <input type="text" class="form-control" name="address" required>
              </div>
              <div class="form-group">
                  <label>Số điện thoại</label>
                  <input type="text" class="form-control" name="phone" required>
              </div>
              <div class="form-group">
                  <label>Tên đăng nhập</label>
                  <input type="text" class="form-control" name="loginname" required>
              </div>
              <div class="form-group">
                  <label>Mật khẩu</label>
                  <input type="password" class="form-control" name="password" required>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
              <button type="submit" name="btn-add-user" class="btn btn-primary">Thêm người dùng</button>
          </div>
      </form>
    </div>
  </div>
</div>
