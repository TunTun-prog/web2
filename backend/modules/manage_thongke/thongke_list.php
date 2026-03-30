<?php
// report_top_customers.php
// Thống kê 5 khách hàng mua nhiều nhất trong khoảng thời gian
// include("../../config/connection.php");

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Lấy input từ GET
$start = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end   = isset($_GET['end_date'])   ? $_GET['end_date']   : '';

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Hàm validate ngày YYYY-MM-DD
function validDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

$errors = [];
if ($start && !validDate($start)) $errors[] = 'Ngày bắt đầu không hợp lệ.';
if ($end && !validDate($end))   $errors[] = 'Ngày kết thúc không hợp lệ.';
if ($start && $end && $start > $end) $errors[] = 'Ngày bắt đầu phải nhỏ hơn hoặc bằng ngày kết thúc.';

$report = [];
if (!$errors && $start && $end) {
    // Xây khoảng thời gian
    $from = $start . " 00:00:00";
    $to   = $end   . " 23:59:59";

    // Lấy top 5 khách hàng
    $sql = sprintf(
        "SELECT u.user_id, u.user_fullname, COUNT(o.order_id) AS num_orders, SUM(o.order_value) AS total_spent
         FROM tblorder o
         JOIN tbluser u ON o.user_id=u.user_id
         WHERE o.order_created_time BETWEEN '%s' AND '%s'
           AND o.order_status = 2
         GROUP BY o.user_id
         ORDER BY total_spent DESC
         LIMIT 5",
        mysqli_real_escape_string($mysqli, $from),
        mysqli_real_escape_string($mysqli, $to)
    );
    $res = mysqli_query($mysqli, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        // Lấy đơn hàng chi tiết cho user
        $uid = (int)$row['user_id'];
        $sql2 = sprintf(
            "SELECT order_id, order_code, order_created_time, order_value
             FROM tblorder
             WHERE user_id=%d
               AND order_created_time BETWEEN '%s' AND '%s'
               AND order_status = 2
             ORDER BY order_created_time DESC",
            $uid,
            mysqli_real_escape_string($mysqli, $from),
            mysqli_real_escape_string($mysqli, $to)
        );
        $res2 = mysqli_query($mysqli, $sql2);
        $orders = [];
        while ($o = mysqli_fetch_assoc($res2)) {
            $orders[] = $o;
        }
        $row['orders'] = $orders;
        $report[] = $row;
    }
}

// Lấy toàn bộ chuỗi query hiện tại (ví dụ: filter_status=1&filter_from=2026-01-01...)
$current_query = $_SERVER['QUERY_STRING'];

// Mã hóa chuỗi này để truyền an toàn qua URL
$back_url_encoded = urlencode($current_query);
?>

<div class="container py-5">
  <h3 class="mb-4">Thống kê 5 khách hàng mua nhiều nhất</h3>
  <form class="form-inline mb-4" method="GET" action="index.php">
    <input type="hidden" name="thongke" value="thongke">
    <div class="form-group mr-2">
      <label for="start_date" class="mr-2">Từ ngày:</label>
      <input type="date" id="start_date" name="start_date" class="form-control" value="<?= htmlspecialchars($start) ?>">
    </div>
    <div class="form-group mr-2">
      <label for="end_date" class="mr-2">Đến ngày:</label>
      <input type="date" id="end_date" name="end_date" class="form-control" value="<?= htmlspecialchars($end) ?>">
    </div>
    <button type="submit" class="btn btn-primary">Thống kê</button>
  </form>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <?php foreach($errors as $e): ?>
        <p class="mb-0"><?= $e ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($report): ?>
    <?php foreach ($report as $user): ?>
      <div class="card mb-4">
        <div class="card-header">
          <strong><?= htmlspecialchars($user['user_fullname']) ?></strong>
          <span class="float-right">Tổng đã chi: <strong><?= number_format($user['total_spent'],0,',','.') ?> VND</strong> (<?= $user['num_orders'] ?> đơn)</span>
        </div>
        <div class="card-body p-0">
          <table class="table mb-0">
            <thead>
              <tr><th>#</th><th>Mã đơn</th><th>Ngày</th><th>Giá trị</th><th>Chi tiết</th></tr>
            </thead>
            <tbody>
              <?php $i=0; foreach($user['orders'] as $o): $i++; ?>
              <tr>
                <td><?= $i ?></td>
                <td><?= htmlspecialchars($o['order_code']) ?></td>
                <td><?= $o['order_created_time'] ?></td>
                <td><?= number_format($o['order_value'],0,',','.') ?> VND</td>
                <td><a href="index.php?order=order_details&id=<?= $o['order_id'] ?>&back_url=<?= $back_url_encoded ?>" 
                    class="btn btn-primary btn-sm">
                    Xem
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  <?php elseif ($start && $end): ?>
    <div class="alert alert-info">Không có dữ liệu trong khoảng thời gian đã chọn.</div>
  <?php endif; ?>
</div>