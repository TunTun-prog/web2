<?php
/*---------------------------------
   LẤY DỮ LIỆU THỐNG KÊ TỔNG QUAN
-----------------------------------*/
// 1. Tổng số đơn hàng
$sql_total_order = "SELECT COUNT(*) AS total_order FROM tblorder";
$result_total = $mysqli->query($sql_total_order);
$totalOrders = 0;
if ($result_total && $row = $result_total->fetch_assoc()) {
    $totalOrders = $row['total_order'];
}

// 2. Tổng số khách hàng (bảng tbluser)
$sql_total_user = "SELECT COUNT(*) AS total_user FROM tbluser";
$result_user = $mysqli->query($sql_total_user);
$totalCustomers = 0;
if ($result_user && $row = $result_user->fetch_assoc()) {
    $totalCustomers = $row['total_user'];
}

// 3. Số đơn đã hoàn thành (order_status = 1)
$sql_completed = "SELECT COUNT(*) AS completed_order FROM tblorder WHERE order_status = 2";
$result_completed = $mysqli->query($sql_completed);
$completedOrders = 0;
if ($result_completed && $row = $result_completed->fetch_assoc()) {
    $completedOrders = $row['completed_order'];
}

// 4. Số đơn đã hủy (order_status = 3)
$sql_canceled = "SELECT COUNT(*) AS canceled_order FROM tblorder WHERE order_status = 3";
$result_canceled = $mysqli->query($sql_canceled);
$canceledOrders = 0;
if ($result_canceled && $row = $result_canceled->fetch_assoc()) {
    $canceledOrders = $row['canceled_order'];
}

// Số đơn hàng chưa duyệt (order_status = 0)
$sql_pending = "SELECT COUNT(*) as pending_order FROM tblorder WHERE order_status = 0";
$result_pending = $mysqli->query($sql_pending);
$pendingOrders = 0;
if ($result_pending && $row = $result_pending->fetch_assoc()) {
    $pendingOrders = $row['pending_order'];
}


// 5. Tổng doanh thu (chỉ tính đơn đã hoàn thành)
$sql_revenue = "SELECT SUM(order_value) AS total_revenue FROM tblorder WHERE order_status = 2";
$result_revenue = $mysqli->query($sql_revenue);
$totalRevenue = 0;
if ($result_revenue && $row = $result_revenue->fetch_assoc()) {
    $totalRevenue = $row['total_revenue'];
}

// 6. (Ví dụ) Tổng tiền giảm giá voucher (nếu bạn có logic hoặc cột riêng)
// Hiện tại, trong DB không có cột voucher discount cụ thể, bạn có thể thêm cột hoặc
// tính toán từ bảng khác. Ở đây mình minh họa gán cứng = 0 (không có giảm giá).
$totalVoucherDiscount = 0;

// 7. Doanh thu sau khi trừ voucher
$netRevenue = $totalRevenue - $totalVoucherDiscount;


/*---------------------------------
   DỮ LIỆU CHO BIỂU ĐỒ DOANH THU THEO THÁNG
-----------------------------------*/
// Mảng lưu nhãn (labels) và giá trị (data) cho biểu đồ
$revenueTimeLabels = [];
$revenueTimeValues = [];

/**
 * Lấy doanh thu (SUM(order_value)) theo tháng (MONTH(order_created_time)) 
 * cho những đơn hàng đã hoàn thành (order_status = 1).
 * Bạn có thể giới hạn theo năm hiện tại nếu muốn (VD: YEAR(order_created_time) = 2025).
 */
$sql_revenue_by_month = "
    SELECT 
        MONTH(order_created_time) AS month_number, 
        SUM(order_value) AS total 
    FROM tblorder
    WHERE order_status = 2
    GROUP BY MONTH(order_created_time)
    ORDER BY MONTH(order_created_time) ASC
";

$result_month = $mysqli->query($sql_revenue_by_month);
if ($result_month && $result_month->num_rows > 0) {
    while ($row = $result_month->fetch_assoc()) {
        $month = (int)$row['month_number'];
        $revenueTimeLabels[] = 'Tháng ' . $month;
        $revenueTimeValues[] = (float)$row['total'];
    }
}


/*---------------------------------
   DỮ LIỆU CHO BIỂU ĐỒ DOANH THU THEO DANH MỤC
-----------------------------------*/
// Mảng lưu nhãn và giá trị
$revenueCategoryLabels = [];
$revenueCategoryValues = [];

/**
 * Tính doanh thu theo danh mục sản phẩm (category).
 * - Bảng tblorder_details (chứa product_id, quantity, purchase_price)
 * - Bảng tblproduct (chứa category_id)
 * - Bảng tblcategory (chứa category_id, category_name)
 * - Bảng tblorder (để kiểm tra order_status = 1)
 *
 * Công thức doanh thu: SUM(tblorder_details.quantity * tblorder_details.purchase_price)
 */
$sql_category = "
    SELECT 
        c.category_name, 
        SUM(od.quantity * od.purchase_price) AS total
    FROM tblorder_details od
    JOIN tblproduct p ON od.product_id = p.product_id
    JOIN tblcategory c ON p.category_id = c.category_id
    JOIN tblorder o ON od.order_id = o.order_id
    WHERE o.order_status = 2
    GROUP BY c.category_id
    ORDER BY total DESC
";
$result_category = $mysqli->query($sql_category);
if ($result_category && $result_category->num_rows > 0) {
    while ($row = $result_category->fetch_assoc()) {
        $revenueCategoryLabels[] = $row['category_name'];
        $revenueCategoryValues[] = (float)$row['total'];
    }
}


/*---------------------------------
   DỮ LIỆU CHO BIỂU ĐỒ DOANH THU THEO PHƯƠNG THỨC THANH TOÁN
-----------------------------------*/
// Mảng lưu nhãn và giá trị
$revenuePaymentLabels = [];
$revenuePaymentValues = [];

/**
 * Giả sử cột order_payment trong tblorder lưu các giá trị:
 * - 'cod' => Thanh toán khi nhận hàng
 * - 'vnpay' => Thanh toán VNPAY
 * - 'momo' => Thanh toán MOMO
 * - v.v.
 * Ta group theo order_payment để lấy SUM(order_value).
 */
$sql_payment = "
    SELECT order_payment, SUM(order_value) AS total
    FROM tblorder
    WHERE order_status = 2
    GROUP BY order_payment
";
$result_payment = $mysqli->query($sql_payment);
if ($result_payment && $result_payment->num_rows > 0) {
    while ($row = $result_payment->fetch_assoc()) {
        // Nếu cột order_payment rỗng, ta gán nhãn là 'Khác'
        $paymentMethod = $row['order_payment'] ? $row['order_payment'] : 'Khác';
        $revenuePaymentLabels[] = $paymentMethod;
        $revenuePaymentValues[] = (float)$row['total'];
    }
}

// Đóng kết nối (nếu không cần dùng ở dưới nữa)
$mysqli->close();
?>

<style>
        body {
            background-color: #f5f7fa;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 20px auto;
        }
        .card-stat {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            color: #fff;
        }
        .card-stat .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-stat i {
            font-size: 2rem;
        }
        /* Chart Container */
        .chart-container {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .chart-container h5 {
            margin-bottom: 20px;
        }
    </style>

<div class="container dashboard-container">
    <h2 class="text-center mb-4">Bảng Thống Kê</h2>

    <!-- Hàng thống kê tổng quan -->
    <div class="row g-3 mb-4">
        <!-- Tổng số đơn hàng -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-stat bg-primary">
                <div class="card-body">
                    <div>
                        <h5>Tổng Đơn Hàng</h5>
                        <h3><?php echo $totalOrders; ?></h3>
                    </div>
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
        </div>
        <!-- Tổng số khách hàng -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-stat bg-info">
                <div class="card-body">
                    <div>
                        <h5>Tổng Khách Hàng</h5>
                        <h3><?php echo $totalCustomers; ?></h3>
                    </div>
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
        <!-- Tổng đơn đã hoàn thành -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-stat bg-success">
                <div class="card-body">
                    <div>
                        <h5>Đơn Hoàn Thành</h5>
                        <h3><?php echo $completedOrders; ?></h3>
                    </div>
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        <!-- Tổng đơn đã hủy -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-stat bg-danger">
                <div class="card-body">
                    <div>
                        <h5>Đơn Đã Hủy</h5>
                        <h3><?php echo $canceledOrders; ?></h3>
                    </div>
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>


    <!-- Hàng thống kê tài chính -->
    <div class="row g-3 mb-4">
        <!-- Đơn Chưa Duyệt -->
        <div class="col-md-4 col-lg-3">
            <div class="card card-stat bg-warning">
                <div class="card-body">
                    <div>
                        <h5>Đơn Chưa Duyệt</h5>
                        <h3><?php echo $pendingOrders; ?></h3>
                    </div>
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        <!-- Tổng doanh thu -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-stat bg-warning">
                <div class="card-body">
                    <div>
                        <h5>Tổng Doanh Thu</h5>
                        <h3><?php echo number_format($totalRevenue, 0, ',', '.'); ?> đ</h3>
                    </div>
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
        </div>
        <!-- Tổng tiền giảm giá Voucher (minh họa) -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-stat bg-secondary">
                <div class="card-body">
                    <div>
                        <h5>Tiền Giảm Giá Voucher</h5>
                        <h3><?php echo number_format($totalVoucherDiscount, 0, ',', '.'); ?> đ</h3>
                    </div>
                    <i class="fas fa-gift"></i>
                </div>
            </div>
        </div>
        <!-- Doanh thu ròng (Sau voucher) -->
        <div class="col-md-6 col-lg-3">
            <div class="card card-stat bg-dark">
                <div class="card-body">
                    <div>
                        <h5>Doanh Thu Ròng</h5>
                        <h3><?php echo number_format($netRevenue, 0, ',', '.'); ?> đ</h3>
                    </div>
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
            </div>
        </div>
        <!-- Bạn có thể thêm thẻ khác nếu muốn -->
    </div>

    <!-- Biểu đồ ví dụ: Doanh thu theo thời gian -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="chart-container">
                <h5>Doanh Thu Theo Thời Gian</h5>
                <canvas id="revenueTimeChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <h5>Doanh Thu Theo Danh Mục</h5>
                <canvas id="revenueCategoryChart"></canvas>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="chart-container">
                <h5>Doanh Thu Theo Phương Thức Thanh Toán</h5>
                <canvas id="revenuePaymentChart"></canvas>
            </div>
        </div>
        <!-- Thêm biểu đồ khác tùy thích -->
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js">
</script>
<!-- Chart.js -->
<script 
    src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js">
</script>

<script>
// ================== BIỂU ĐỒ DOANH THU THEO THÁNG ==================
const revenueTimeLabels = <?php echo json_encode($revenueTimeLabels); ?>;
const revenueTimeValues = <?php echo json_encode($revenueTimeValues); ?>;

const revenueTimeData = {
    labels: revenueTimeLabels,
    datasets: [{
        label: 'Doanh thu (đ)',
        data: revenueTimeValues,
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderColor: 'rgb(54, 162, 235)',
        borderWidth: 2
    }]
};

const ctxTime = document.getElementById('revenueTimeChart').getContext('2d');
new Chart(ctxTime, {
    type: 'line',
    data: revenueTimeData,
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: true, text: 'Doanh Thu Theo Thời Gian' }
        }
    }
});

// ================== BIỂU ĐỒ DOANH THU THEO DANH MỤC ==================
const revenueCategoryLabels = <?php echo json_encode($revenueCategoryLabels); ?>;
const revenueCategoryValues = <?php echo json_encode($revenueCategoryValues); ?>;

const revenueCategoryData = {
    labels: revenueCategoryLabels,
    datasets: [{
        label: 'Doanh thu (đ)',
        data: revenueCategoryValues,
        backgroundColor: [
            'rgba(255, 99, 132, 0.6)',
            'rgba(75, 192, 192, 0.6)',
            'rgba(255, 206, 86, 0.6)',
            'rgba(153, 102, 255, 0.6)',
            'rgba(54, 162, 235, 0.6)',
            // ... thêm màu nếu có nhiều danh mục hơn
        ],
        borderColor: '#fff',
        borderWidth: 2
    }]
};

const ctxCategory = document.getElementById('revenueCategoryChart').getContext('2d');
new Chart(ctxCategory, {
    type: 'bar',
    data: revenueCategoryData,
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: true, text: 'Doanh Thu Theo Danh Mục' }
        }
    }
});

// ================== BIỂU ĐỒ DOANH THU THEO PHƯƠNG THỨC THANH TOÁN ==================
const revenuePaymentLabels = <?php echo json_encode($revenuePaymentLabels); ?>;
const revenuePaymentValues = <?php echo json_encode($revenuePaymentValues); ?>;

const revenuePaymentData = {
    labels: revenuePaymentLabels,
    datasets: [{
        label: 'Doanh thu (đ)',
        data: revenuePaymentValues,
        backgroundColor: [
            'rgba(255, 159, 64, 0.6)',
            'rgba(54, 162, 235, 0.6)',
            'rgba(255, 99, 132, 0.6)',
            'rgba(75, 192, 192, 0.6)',
            // ... thêm màu nếu có nhiều phương thức hơn
        ],
        borderColor: '#fff',
        borderWidth: 2
    }]
};

const ctxPayment = document.getElementById('revenuePaymentChart').getContext('2d');
new Chart(ctxPayment, {
    type: 'pie',
    data: revenuePaymentData,
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            title: { display: true, text: 'Doanh Thu Theo Phương Thức Thanh Toán' }
        }
    }
});
</script>