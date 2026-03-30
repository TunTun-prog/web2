<?php
// Giữ kết nối $mysqli đã được include từ trước...

// Lấy biến process, nếu không có thì gán mặc định empty string
$process = isset($_GET['process']) ? $_GET['process'] : '';

// Dùng cấu trúc if...elseif...else và so sánh đúng giá trị
if ($process === 'cancel') {
    // Đơn đã hủy → status = 3
    $query_order = mysqli_query(
        $mysqli,
        "SELECT * FROM tblorder WHERE order_status = '3' ORDER BY order_id DESC"
    );
    $title = "Đơn hàng hủy";
}
elseif ($process === 'completed') {
    // Đơn giao thành công → status = 2
    $query_order = mysqli_query(
        $mysqli,
        "SELECT * FROM tblorder WHERE order_status = '2' ORDER BY order_id DESC"
    );
    $title = "Đơn hàng giao thành công";
}
else {
    // Mặc định: Đơn đã xác nhận → status = 1
    $query_order = mysqli_query(
        $mysqli,
        "SELECT * FROM tblorder WHERE order_status = '1' ORDER BY order_id DESC"
    );
    $title = "Đơn hàng đã xác nhận";
}
    if(isset($_GET['search'])) {
    $order_id = $_GET['search'];
    $query_order = mysqli_query($mysqli,"SELECT * FROM tblorder WHERE order_status  IN (1, 2) AND order_id LIKE '%".$order_id."%' ORDER BY order_id DESC");
    $title = "Đơn hàng được xác nhận - Kết quả tìm kiếm: '$order_id'";
    // xử lý chức năng tìm kiếm các đơn hàng được chấp nhận,
     // xử lý chức năng tìm kiếm các đơn hàng hủy ,
    // truy xuất thông tin đơn hàng có liên quan và đặt tiêu đề trang tương ứng.
    }

?>

<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <h5 class="m-0 ">Danh sách đơn hàng</h5>
            <form action="" method="GET" class="d-flex">
                <input type="text" class="form-control form-search" placeholder="search" name="search">
<!--              Thêm input hidden để giữ lại param order=order_list trên url, do method của form đã đổi thành GET  -->
                <input type="hidden" name="order" value="order_list">
                <input type="submit" name="btn-search" value="Search" class="btn btn-info">
            </form>
        </div>
    <table class="table table-striped table-checkall">
        <thead>
            <tr>
                <th scope="col">STT</th>
                <th scope="col">Mã đơn hàng</th>
                <th scope="col">Mã người dùng</th>
                <th scope="col">Thời gian tạo</th>
                <th scope="col">Địa chỉ</th>
                <th scope="col">Giá trị</th>
                <th scope="col">Chi tiết</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sum=0;
                $num=0;
                    while($row_order = mysqli_fetch_array($query_order)){
                        $sum+=$row_order['order_value'];
                        $num++;
            ?>
            <tr>
                <td><?php echo $num ?></td>
                <td><?php echo $row_order['order_id']?></td>
                <td><?php echo $row_order['user_id']?></td>
                <td><?php echo $row_order['order_created_time']?></td>
                <td><?php echo $row_order['order_address']?></td>
                <td><?php echo number_format($row_order['order_value'],0,',','.')?> VND</td>
                <td><a href="?order=order_details&id=<?php echo $row_order['order_id']?>">Chi tiết</a>
                <?php if ($row_order['order_status'] === '1'): ?>
                            <!-- NÚT HỦY ĐƠN chỉ hiện với đơn đã xác nhận -->
                            <a href="modules/manage_orders/process_order.php?process=completed&id=<?= $row_order['order_id'] ?>" class="btn btn-success btn-sm" title="Đã giao">
                                <i class="fa fa-check-square"></i> Đã giao
                            </a>
                            <a href="modules/manage_orders/process_order.php?process=cancel&id=<?= $row_order['order_id'] ?>"
                               class="btn btn-sm btn-danger ml-2"
                               onclick="return confirm('Bạn có chắc chắn muốn hủy đơn #<?= $row_order['order_id'] ?> không?')">
                                <i class="fa fa-trash"></i> Hủy
                            </a>
                        <?php endif; ?>
                </td>
                <!-- chi tiết ta xử lí đơn giản gắn thẻ a với order_id nhúng vào file order_details để xem chi tiết đơn hàng -->
            </tr>
        <?php
        }
         $total_value=$sum;
        ?>
            <?php
            if (!isset($_POST['search_id'])) {
            $sql_order_id = mysqli_query($mysqli, "SELECT * FROM tblorder");
            $row_order = mysqli_num_rows($sql_order_id);
            $order_id = ceil($row_order / 8);//nếu khong có biến dc chuyền ta vẫn sẽ để hiển thi các đơn hàng giới hạn 8
            ?>
        <tr>
            <th colspan="5">Số lượng đơn hàng: <?= $num ?></th>
            <th colspan="3">Tổng giá trị: <?= number_format($total_value,0,',','.') ?> VND</th>
        </tr>
        <?php }?>
        </tbody>
    </table>
    </div>
    </div>
</div>