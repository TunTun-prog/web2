<?php
// session_start();
if (!isset($_SESSION['user_id'])) {
    echo '<h4 class="text-center">Bạn chưa đăng nhập hoặc không có lịch sử đặt hàng nào.</h4>';
    exit;
}

$user_id = $_SESSION['user_id'];
// Kết nối database
// $mysqli = new mysqli(...);

// Chuẩn bị truy vấn an toàn
$stmt = $mysqli->prepare("
    SELECT order_id, order_receiver, order_created_time, order_value, order_status
    FROM tblorder
    WHERE user_id = ?
    ORDER BY order_status ASC, order_created_time DESC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Gom nhóm theo status
$groups = [
    0 => [],
    1 => [],
    2 => [],
    3 => [],
];
while ($row = $result->fetch_assoc()) {
    $groups[(int)$row['order_status']][] = $row;
}
$stmt->close();
?>

<div class="container min-height-100">
  <div class="row">
    <div class="col-md-12 mt-3">
      <h2 class="text-center mb-4">Danh sách đơn hàng</h2>

      <?php
      // Định nghĩa nhãn và class cho từng trạng thái
      $statusMap = [
          0 => ['label' => 'Chưa xác nhận', 'class' => 'text-warning'],
          1 => ['label' => 'Đã xác nhận',  'class' => 'text-primary'],
          2 => ['label' => 'Giao thành công','class' => 'text-success'],
          3 => ['label' => 'Đã hủy',        'class' => 'text-danger'],
      ];

      foreach ($groups as $statusCode => $orders) {
          if (empty($orders)) continue;
          $info = $statusMap[$statusCode];
      ?>
      <h4 class="<?php echo $info['class']; ?>">
        <?php echo $info['label']; ?> (<?php echo count($orders); ?> đơn)
      </h4>
      <table class="table table-bordered mb-5 bg-white">
        <thead class="thead-light">
          <tr class="text-center">
            <th>No.</th>
            <th>Mã</th>
            <th>Người nhận</th>
            <th>Thời gian tạo</th>
            <th>Giá trị</th>
            <th>Trạng thái</th>
            <th>Chi tiết</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $i => $row): ?>
          <tr>
            <td class="text-center"><?php echo $i + 1; ?></td>
            <td class="text-center"><?php echo htmlspecialchars($row['order_id']); ?></td>
            <td><?php echo htmlspecialchars($row['order_receiver']); ?></td>
            <td><?php echo htmlspecialchars($row['order_created_time']); ?></td>
            <td class="text-right">
              <?php echo number_format($row['order_value'], 0, ',', '.'); ?> VND
            </td>
            <td class="text-center <?php echo $info['class']; ?>">
              <?php echo $info['label']; ?>
            </td>
            <td class="text-center">
              <a href="index.php?navigate=order_details&amp;id=<?php echo $row['order_id']; ?>">
                Xem thông tin
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php } // end foreach groups ?>

      <?php
      // Nếu không có đơn hàng nào
      $totalOrders = array_sum(array_map('count', $groups));
      if ($totalOrders === 0) {
          echo '<h4 class="text-center">Không có lịch sử đặt hàng nào.</h4>';
      }
      ?>
    </div>
  </div>
</div>
