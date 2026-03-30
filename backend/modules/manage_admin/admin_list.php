<?php
$sql_admin="SELECT * FROM tbladmin Where admin_enabled = 1 ORDER BY admin_id DESC";
$query_admin=mysqli_query($mysqli,$sql_admin);
if(isset($_GET['search'])) {
    $admin_id = $_GET['search'];
    $query_admin = mysqli_query($mysqli,"SELECT * FROM tbladmin WHERE admin_fullname LIKE '%".$admin_id."%' ORDER BY admin_id DESC");
    $title = "nhân viên tìm kiếm - Kết quả tìm kiếm: '$admin_id'";
}
?>
<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <h5 class="m-0 ">Danh sách nhân viên</h5>
            <form action="" method="GET" class="d-flex">
                <input type="text" class="form-control form-search" placeholder="search" name="search">
<!--              Thêm input hidden để giữ lại param admin=admin_list trên url, do method của form đã đổi thành GET  -->
                <input type="hidden" name="admin" value="admin_list">
                <input type="submit" name="btn-search" value="Search" class="btn btn-info">
            </form>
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
                    <th scope="col">Sửa/xóa</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i =0;
                while($row_admin=mysqli_fetch_array($query_admin)){
                    $i++;
                    ?>
                    <tr>
                        <th scope="row"><?php echo $i ?></th>
                        <td><?php echo $row_admin['admin_fullname'] ?></td>
                        <td><?php echo $row_admin['admin_address'] ?></td>
                        <td><?php echo $row_admin['admin_phone'] ?></td>
                        <td><?php echo $row_admin['admin_created_date'] ?></td>
                        <td><?php echo $row_admin['admin_loginname'] ?></td>
                        <td class="d-flex">
                            <a href="?admin=change_admin_info&id=<?php echo $row_admin['admin_id']?>" class="btn btn-success btn-sm rounded text-white mr-2" type="button" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="modules/manage_admin/delete_admin.php?id=<?php echo $row_admin['admin_id']?>" class="btn btn-danger btn-sm rounded text-white" type="button" data-toggle="tooltip" data-placement="top" title="Delete"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>