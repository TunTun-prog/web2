<?php
    $order_id = isset($_GET['id']) ? $_GET['id'] : '';
    $sql_order = "SELECT order_receiver, order_phone, order_phone, order_created_time,
        order_notes, order_code, order_payment, order_value, order_status 
        from tblorder where order_id = $order_id";
    $query_order = mysqli_query($mysqli, $sql_order);
    $row = mysqli_fetch_assoc($query_order);
    $sql_order_details = "SELECT product_title, tblorder_details.quantity,
    tblorder_details.purchase_price from tblproduct inner join tblorder_details
    on tblorder_details.product_id = tblproduct.product_id
    where tblorder_details.order_id = $order_id";
    $query_order_details = mysqli_query($mysqli, $sql_order_details);
?>
<div class="container mt-5 min-height-100">  
    <table class="table-bordered w-100 bg-white" cellpadding="5px">
        <tr>
            <th colspan="4"><h1 class="text-center">Chi tiết đơn hàng</h1></th>
        </tr>
        <tr>
            <td colspan="2">Người nhận: <?= $row['order_receiver']?></td>
            <td colspan="2">Số điện thoại: <?= $row['order_phone']?></td>
        </tr>
        <tr>
            <td colspan="2">Địa chỉ: <?= $row['order_phone']?></td>
            <td colspan="2">Thời gian đã tạo: <?= $row['order_created_time']?></td>
        </tr>
        <tr>
            <td colspan="4">Ghi chú: <?= $row['order_notes']?></td>
        </tr>
        <tr>
            <td colspan="2">Mã: <?= $row['order_code']?></td>
            <td colspan="2">Phương thức thanh toán: <?= $row['order_payment']?></td>
        </tr>
        <tr>
            <th>No.</th>
            <th>Tiêu đề</th>
            <th>Số lượng</th>
            <th>Giá mua</th>
        </tr>
        <?php 
        $i=0;
        while($row_details = mysqli_fetch_assoc($query_order_details)){
            $i++;    
        ?>
        <tr>
            <td><?= $i?></td>
            <td><?= $row_details['product_title']?></td>
            <td><?= $row_details['quantity']?></td>
            <td><?= number_format($row_details['purchase_price'],0,',','.') ?> VND</td>
        </tr>
        <?php }?>
        <tr>
            <th colspan="4">Tổng tiền: <?= number_format($row['order_value'],0,',','.') ?> VND</th>
        </tr>
    </table>
    <?php
        if($row['order_status'] == 0 || $row['order_status'] == 1)  {
    ?>
    <div class="text-center mt-60">
        <a class="btn btn-danger" href="pages/main/order/cancel.php?id_cancel=<?= $order_id?>">Hủy</a>
    </div>
     <?php } ?>
</div>