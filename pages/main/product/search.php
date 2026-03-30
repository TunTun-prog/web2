<?php
// Kết nối database
// include(__DIR__ . '/backend/config/connection.php');

// 1. Lấy danh mục
$sql_category     = "SELECT * FROM tblcategory";
$result_category  = $mysqli->query($sql_category);

// 2. Lấy dữ liệu filter từ GET
$filter_search          = isset($_GET['search'])           ? trim($_GET['search'])        : '';
$filter_category        = isset($_GET['category_id'])      ? intval($_GET['category_id']) : 0;
$filter_price_ranges    = isset($_GET['price_range'])      ? $_GET['price_range']         : [];
$filter_discount_ranges = isset($_GET['discount_range'])   ? $_GET['discount_range']      : [];

// 3. Xây dựng mảng WHERE
$where_clauses = [
    "product_enabled = 1",
    "product_deleted = 0"
];

// 3.1. Lọc theo tên sản phẩm (tìm kiếm tương đối)
if ($filter_search !== '') {
    $s = $mysqli->real_escape_string($filter_search);
    $where_clauses[] = "product_title LIKE '%{$s}%'";
}

// 3.2. Lọc danh mục
if ($filter_category > 0) {
    $where_clauses[] = "category_id = {$filter_category}";
}

// 3.3. Lọc theo mức giá
$price_sub = [];
foreach ($filter_price_ranges as $range) {
    if (strpos($range, '-') !== false) {
        list($min, $max) = explode('-', $range);
        $min = floatval($min);
        $max = floatval($max);
        if ($min >= 0 && $max > 0) {
            $price_sub[] = "(product_price BETWEEN {$min} AND {$max})";
        } elseif ($min >= 0 && $max == 0) {
            $price_sub[] = "(product_price >= {$min})";
        }
    }
}
if ($price_sub) {
    $where_clauses[] = '(' . implode(' OR ', $price_sub) . ')';
}

// 3.4. Lọc theo mức giảm giá
$disc_sub = [];
foreach ($filter_discount_ranges as $drange) {
    if (strpos($drange, '-') !== false) {
        list($dmin, $dmax) = explode('-', $drange);
        $dmin = floatval($dmin);
        $dmax = floatval($dmax);
        if ($dmin >= 0 && $dmax > 0) {
            $disc_sub[] = "(product_discount BETWEEN {$dmin} AND {$dmax})";
        } elseif ($dmin >= 0 && $dmax == 0) {
            $disc_sub[] = "(product_discount >= {$dmin})";
        }
    }
}
if ($disc_sub) {
    $where_clauses[] = '(' . implode(' OR ', $disc_sub) . ')';
}

// 4. Kết hợp WHERE
$where_sql = $where_clauses
    ? 'WHERE ' . implode(' AND ', $where_clauses)
    : '';

// 5. Truy vấn sản phẩm
$sql_products = "
    SELECT product_id, category_id, product_title, product_price, product_image, product_discount
    FROM tblproduct
    {$where_sql}
    ORDER BY product_id DESC
";
$result_products = $mysqli->query($sql_products);

// 6. Đưa vào mảng
$all_products = [];
if ($result_products && $result_products->num_rows) {
    $all_products = $result_products->fetch_all(MYSQLI_ASSOC);
}

// 7. Đóng kết nối
$mysqli->close();

// 8. Phân trang
$limit         = 6;
$total_products= count($all_products);
$total_pages   = ceil($total_products / $limit);
$page          = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$page          = min($page, max($total_pages, 1));
$startIndex    = ($page - 1) * $limit;
$paged_products= array_slice($all_products, $startIndex, $limit);
?>

  <style>
    body { background-color: #f5f7fa; }
    .sidebar { background: #fff; border-radius: 6px; padding: 15px; margin-bottom: 20px; }
    .sidebar h5 { margin-bottom: 15px; color: #000; }
    .sidebar ul { list-style: none; padding-left: 0; margin-bottom: 0; }
    .sidebar li { margin-bottom: 8px; }
    .active-category { color: #ff6600; font-weight: 600; }
    .pagination { list-style: none; display: flex; justify-content: center; gap: 8px; margin-top: 20px; padding-left:0; }
    .pagination li { padding: 6px 12px; background: #fff; border: 1px solid #ccc; border-radius: 4px; }
    .pagination li.active { background: #007bff; color: #fff; border-color: #007bff; }
    .pagination li a { color: inherit; text-decoration: none; display: block; }
  </style>

<div class="container my-4" style="max-width:1200px">
  <div class="row">
    <!-- FILTER SIDEBAR -->
    <div class="col-md-3">
      <form method="GET" action="">
        <input type="hidden" name="navigate" value="search1">
        <!-- Search -->
        <div class="sidebar">
          <h5>TÌM THEO TÊN</h5>
          <input type="text" name="search" class="form-control" placeholder="Nhập tên sản phẩm"
                 value="<?= htmlspecialchars($filter_search) ?>">
        </div>
        <!-- Category -->
        <div class="sidebar">
          <h5>DANH MỤC</h5>
          <ul>
            <li>
              <input type="radio" id="cat0" name="category_id" value="0"
                     <?= $filter_category===0?'checked':'' ?>>
              <label for="cat0" class="<?= $filter_category===0?'active-category':'' ?>">Tất cả</label>
            </li>
            <?php if ($result_category && $result_category->num_rows): 
              $result_category->data_seek(0);
              while($cat = $result_category->fetch_assoc()): ?>
            <li>
              <input type="radio"
                     id="cat<?= $cat['category_id'] ?>"
                     name="category_id"
                     value="<?= $cat['category_id'] ?>"
                     <?= $filter_category===$cat['category_id']?'checked':'' ?>>
              <label for="cat<?= $cat['category_id'] ?>"
                     class="<?= $filter_category===$cat['category_id']?'active-category':'' ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
              </label>
            </li>
            <?php endwhile; endif; ?>
          </ul>
        </div>
        <!-- Price Range -->
        <div class="sidebar">
          <h5>GIÁ</h5>
          <ul>
            <?php
            $price_options = [
              '0-2000000'=>'Dưới 2.000.000đ',
              '2000000-5000000'=>'2.000.000-5.000.000đ',
              '5000000-10000000'=>'5.000.000-10.000.000đ',
              '10000000-15000000'=>'10.000.000-15.000.000đ',
              '15000000-20000000'=>'15.000.000-20.000.000đ',
              '20000000-0'=>'Trên 20.000.000đ',
            ];
            foreach($price_options as $val=>$label): ?>
            <li>
              <input type="checkbox" name="price_range[]" value="<?= $val ?>"
                     <?= in_array($val,$filter_price_ranges)?'checked':'' ?>>
              <label><?= $label ?></label>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <!-- Discount Range -->
        <div class="sidebar">
          <h5>GIẢM GIÁ</h5>
          <ul>
            <?php
            $disc_options = [
              '5-10'=>'5% - 10%',
              '10-20'=>'10% - 20%',
              '20-30'=>'20% - 30%',
              '30-0'=>'Trên 30%',
            ];
            foreach($disc_options as $val=>$label): ?>
            <li>
              <input type="checkbox" name="discount_range[]" value="<?= $val ?>"
                     <?= in_array($val,$filter_discount_ranges)?'checked':'' ?>>
              <label><?= $label ?></label>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
      </form>
    </div>

    <!-- PRODUCT GRID -->
    <div class="col-md-9">
      <div class="row">
        <?php if ($paged_products): ?>
          <?php foreach($paged_products as $p): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100">
              <img src="assets/images/products/<?= htmlspecialchars($p['product_image']) ?>"
                   class="card-img-top" alt="">
              <div class="card-body d-flex flex-column">
                <h6 class="card-title"><?= htmlspecialchars($p['product_title']) ?></h6>
                <p class="text-danger fw-bold mb-2">
                  <?= number_format($p['product_price'],0,',','.') ?> đ
                  <?php if($p['product_discount']>0): ?>
                    <span class="text-success">-<?= $p['product_discount'] ?>%</span>
                  <?php endif; ?>
                </p>
                <a href="index.php?navigate=product_info&product_id=<?= $p['product_id'] ?>"
                   class="btn btn-sm btn-outline-primary mt-auto">Xem chi tiết</a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Không tìm thấy sản phẩm nào.</p>
        <?php endif; ?>
      </div>

      <!-- PAGINATION -->
      <?php if ($total_pages > 1): ?>
      <ul class="pagination">
        <?php for($i=1; $i<=$total_pages; $i++):
            $params = $_GET;
            $params['page'] = $i;
            unset($params['PHPSESSID']);
            $link = '?' . http_build_query($params);
        ?>
        <li class="<?= $i==$page?'active':'' ?>">
          <a href="<?= $link ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
      </ul>
      <?php endif; ?>
    </div>
  </div>
</div>