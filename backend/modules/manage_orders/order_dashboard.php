<?php
// order_dashboard.php
// File hoàn chỉnh: xử lý cập nhật trạng thái, thống kê & hiển thị bảng với bộ lọc

// 1. Định nghĩa trạng thái (theo thứ tự "xuôi")
define('STATUS_PENDING',   0);
define('STATUS_APPROVED',  1);
define('STATUS_COMPLETED', 2);
define('STATUS_CANCELED',  3);

// 2. Xử lý approve/cancel
if (isset($_GET['process'], $_GET['id'])) {
    $orderId = intval($_GET['id']);
    $action  = $_GET['process'];
    $mapAction = [
        'approve'  => STATUS_APPROVED,
        'cancel'   => STATUS_CANCELED,
        // 'complete' => STATUS_COMPLETED
    ];

    if (isset($mapAction[$action])) {
        $resCur = mysqli_query(
            $mysqli,
            "SELECT order_status FROM tblorder WHERE order_id = $orderId"
        );
        if ($resCur && $rowCur = mysqli_fetch_assoc($resCur)) {
            $cur = (int)$rowCur['order_status'];
            $new = $mapAction[$action];
            $ok = false;
            if ($cur === STATUS_PENDING) {
                $ok = in_array($new, [STATUS_APPROVED, STATUS_CANCELED], true);
            } elseif ($cur === STATUS_APPROVED) {
                $ok = in_array($new, [STATUS_COMPLETED, STATUS_CANCELED], true);
            }
            if ($ok) {
                mysqli_query(
                    $mysqli,
                    "UPDATE tblorder SET order_status = $new WHERE order_id = $orderId"
                );
            }
        }
    }
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// 3. Xác định tháng hiện tại
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 6. Lấy tham số lọc từ GET
$filter_status  = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';
$filter_from    = isset($_GET['filter_from'])   ? $_GET['filter_from']   : '';
$filter_to      = isset($_GET['filter_to'])     ? $_GET['filter_to']     : '';
$filter_address = isset($_GET['filter_address'])? $_GET['filter_address']: '';

// 3b. Xác định khoảng thời gian cho thống kê (mặc định tháng hiện tại, hoặc theo bộ lọc)
if ($filter_from && $filter_to) {
    $firstDay = $filter_from . ' 00:00:00';
    $lastDay  = $filter_to . ' 23:59:59';
} elseif ($filter_from) {
    $firstDay = $filter_from . ' 00:00:00';
    $lastDay  = date('Y-m-t 23:59:59');
} elseif ($filter_to) {
    $firstDay = date('Y-m-01 00:00:00');
    $lastDay  = $filter_to . ' 23:59:59';
} else {
    $firstDay = date('Y-m-01 00:00:00');
    $lastDay  = date('Y-m-t 23:59:59');
}

// 4. Thống kê tổng doanh thu đơn đã hoàn thành trong khoảng thời gian
$sqlSum = sprintf(
    "SELECT SUM(order_value) AS total
     FROM tblorder
     WHERE order_status = %d
       AND order_created_time BETWEEN '%s' AND '%s'",
    STATUS_COMPLETED, $firstDay, $lastDay
);
$resSum = mysqli_query($mysqli, $sqlSum);
$Money  = ($resSum && $r = mysqli_fetch_assoc($resSum)) ? (float)$r['total'] : 0;

// 5. Đếm đơn theo trạng thái trong khoảng thời gian
function countOrders($status) {
    global $mysqli, $firstDay, $lastDay;
    $q = sprintf(
        "SELECT COUNT(*) AS cnt
         FROM tblorder
         WHERE order_status = %d
           AND order_created_time BETWEEN '%s' AND '%s'",
        $status, $firstDay, $lastDay
    );
    $r = mysqli_query($mysqli, $q);
    return ($r && $row = mysqli_fetch_assoc($r)) ? (int)$row['cnt'] : 0;
}
$CountApproved  = countOrders(STATUS_APPROVED);
$CountPending   = countOrders(STATUS_PENDING);
$CountCanceled  = countOrders(STATUS_CANCELED);
$current_query = $_SERVER['QUERY_STRING'];
$callback_param = "&back_url=" . urlencode($current_query);
// 7. Xây dựng điều kiện WHERE cho truy vấn bảng
$where = [];
if (in_array($filter_status, ['0','1','2','3'], true)) {
    $where[] = "order_status = " . intval($filter_status);
}
if ($filter_from) {
    $where[] = "order_created_time >= '" . mysqli_real_escape_string($mysqli, $filter_from) . " 00:00:00'";
}
if ($filter_to) {
    $where[] = "order_created_time <= '" . mysqli_real_escape_string($mysqli, $filter_to) . " 23:59:59'";
}
if ($filter_address) {
    $where[] = "order_address LIKE '%" . mysqli_real_escape_string($mysqli, $filter_address) . "%'";
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : 'WHERE order_status=0 ';

// 8. Lấy dữ liệu cho table
$sqlList = "SELECT * FROM tblorder $whereSQL ORDER BY order_created_time DESC";
$resList = mysqli_query($mysqli, $sqlList);
?>

<div class="container-fluid py-5">
  <div class="row mb-4">
    <!-- Cards thống kê -->
    <?php foreach ([
      ['bg'=>'primary','label'=>'Doanh thu hoàn thành','value'=>number_format($Money,0,',','.') . ' VND'],
      ['bg'=>'success','label'=>'Đã xác nhận','value'=>$CountApproved],
      ['bg'=>'danger','label'=>'Chưa xác nhận','value'=>$CountPending],
      ['bg'=>'dark','label'=>'Đã hủy','value'=>$CountCanceled]
    ] as $card): ?>
    <div class="col-md-3 mb-3">
      <div class="card text-white bg-<?= $card['bg'] ?> h-100">
        <div class="card-header"><?= $card['label'] ?></div>
        <div class="card-body">
          <h5 class="card-title"><?= $card['value'] ?></h5>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Bộ lọc -->
  <div class="card mb-4">
    <div class="card-header">Bộ lọc đơn hàng</div>
    <div class="card-body">
      <form class="form-row" method="GET" action="index.php">
        <input type="hidden" name="order" value="order_dashboard">
        <div class="col-md-2">
          <label>Trạng thái</label>
          <select name="filter_status" class="form-control">
            <option value="">Tất cả</option>
            <option value="0"<?= $filter_status==='0'?' selected':'' ?>>Chưa xác nhận</option>
            <option value="1"<?= $filter_status==='1'?' selected':'' ?>>Đã xác nhận</option>
            <option value="2"<?= $filter_status==='2'?' selected':'' ?>>Hoàn thành</option>
            <option value="3"<?= $filter_status==='3'?' selected':'' ?>>Hủy</option>
          </select>
        </div>
        <div class="col-md-3">
          <label>Từ ngày</label>
          <input type="date" name="filter_from" class="form-control" value="<?= htmlspecialchars($filter_from) ?>">
        </div>
        <div class="col-md-3">
          <label>Đến ngày</label>
          <input type="date" name="filter_to" class="form-control" value="<?= htmlspecialchars($filter_to) ?>">
        </div>
        <div class="col-md-4">
          <label>Địa chỉ chứa</label>
          <input type="text" name="filter_address" class="form-control" placeholder="Nhập địa chỉ" value="<?= htmlspecialchars($filter_address) ?>">
        </div>
        <div class="col-md-12 text-right mt-3">
          <button type="submit" class="btn btn-primary">Lọc</button>
          <a href="<?= strtok($_SERVER['REQUEST_URI'], '?') ?>" class="btn btn-secondary">Xoá bộ lọc</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Bảng kết quả -->
  <div class="card">
    <div class="card-header font-weight-bold">Danh sách đơn hàng</div>
    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th><th>Mã</th><th>Người nhận</th><th>Giá trị</th>
            <th>Điện thoại</th><th>Địa chỉ</th><th>Ngày tạo</th><th>Trạng thái</th><th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=0; $sum=0;
          while($row = mysqli_fetch_assoc($resList)):
            $i++; $sum += $row['order_value'];
          ?>
          <tr>
            <td><?= $i ?></td>
            <td><?= $row['order_code'] ?></td>
            <td><?= $row['order_receiver'] ?></td>
            <td><?= number_format($row['order_value'],0,',','.') ?> VND</td>
            <td><?= $row['order_phone'] ?></td>
            <td><?= $row['order_address'] ?></td>
            <td><?= $row['order_created_time'] ?></td>
            <td><?php
              echo [
                STATUS_PENDING   => 'Chưa xác nhận',
                STATUS_APPROVED  => 'Đã xác nhận',
                STATUS_COMPLETED => 'Hoàn thành',
                STATUS_CANCELED  => 'Hủy'
              ][$row['order_status']];
            ?></td>
            <td>
              <a href="index.php?order=order_details&id=<?= $row['order_id'] ?><?= $callback_param ?>" 
                  class="btn btn-primary btn-sm">
                  Chi tiết
                </a>
            <?php if ($row['order_status'] === '0'): ?>
                <a href="modules/manage_orders/process_order.php?process=approve&id=<?= $row['order_id'] ?><?= $filters ?>" 
                  class="btn btn-success btn-sm">
                  Xác nhận
                </a>
                
              <a href="modules/manage_orders/process_order.php?process=cancel&id=<?= $row['order_id'] ?><?= $filters ?>" 
                  class="btn btn-danger btn-sm" 
                  onclick="return confirm('Bạn có chắc chắn muốn hủy đơn #<?= $row['order_code'] ?> không?')">
                  Hủy
                </a>
            <?php endif; ?>

                  <?php if ($row['order_status'] === '1'): ?>
                <a href="modules/manage_orders/process_order.php?process=completed&id=<?= $row['order_id'] ?><?= $filters ?>" 
                  class="btn btn-success btn-sm">
                  Đã giao
                </a>

                <a href="modules/manage_orders/process_order.php?process=cancel&id=<?= $row['order_id'] ?><?= $filters ?>" 
                  class="btn btn-danger btn-sm" 
                  onclick="return confirm('Bạn có chắc chắn muốn hủy đơn #<?= $row['order_code'] ?> không?')">
                  Hủy
                </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if($i): ?>
          <tr>
            <th colspan="3">Tổng: <?= $i ?> đơn</th>
            <th colspan="6">Tổng giá trị: <?= number_format($sum,0,',','.') ?> VND</th>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
