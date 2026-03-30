<?php
// include 'db_connect.php';

$query = "SELECT * FROM banners WHERE status='active' ORDER BY position ASC";
$result = mysqli_query($mysqli, $query);


// 1. Lấy danh mục + tính số sản phẩm
$sql_categories = "
    SELECT c.category_id, c.category_name,c.category_img, COUNT(p.product_id) AS total_products
    FROM tblcategory c
    LEFT JOIN tblproduct p ON c.category_id = p.category_id
    GROUP BY c.category_id
";
$result_categories = $mysqli->query($sql_categories);

// 2. Lấy sản phẩm nổi bật (giảm giá cao nhất)
$sql_products = "
    SELECT * 
    FROM tblproduct 
    WHERE product_enabled = 1 
    ORDER BY product_discount DESC 
    LIMIT 6
";
$result_products = $mysqli->query($sql_products);


// 1. Lấy danh mục
$sql_categories1 = "SELECT * FROM tblcategory";
$result_categories1 = $mysqli->query($sql_categories1);

// 2. Kiểm tra xem có nhấn vào một danh mục cụ thể không
$cat_id = 0;
if (isset($_GET['cat_id'])) {
    $cat_id = (int)$_GET['cat_id'];
}

// 3. Lấy sản phẩm (đã kích hoạt, chưa xóa) theo danh mục nếu có
if ($cat_id > 0) {
    // Chỉ lấy sản phẩm thuộc danh mục này
    $sql_products1 = "
        SELECT *
        FROM tblproduct
        WHERE category_id = $cat_id
          AND product_enabled = 1
          AND product_deleted = 0
        ORDER BY product_id DESC
        LIMIT 6
    ";
} else {
    // Mặc định (không chọn danh mục), lấy tất cả
    $sql_products1 = "
        SELECT *
        FROM tblproduct
        WHERE product_enabled = 1
          AND product_deleted = 0
        ORDER BY product_id DESC
        LIMIT 6
    ";
}
$result_products1 = $mysqli->query($sql_products1);

?>
<div>
<div id="slides" class="carousel slide" data-ride="carousel">
    <ul class="carousel-indicators">
        <li data-target="#slides" data-slide-to="0" class="active"></li>
        <li data-target="#slides" data-slide-to="1"></li>
        <li data-target="#slides" data-slide-to="2"></li>
    </ul>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img class="intro-slide" src="https://cdnb.artstation.com/p/assets/images/images/016/802/459/large/shuja-shuaib-banner.jpg?1553535424" alt="banner">
            <div class="carousel-caption d-none d-md-block"><p class="font-weight-bold">Chào mừng đến với trang web!</p></div>
        </div>
        <div class="carousel-item">
            <img class="intro-slide" src="https://i.ytimg.com/vi/vMVwdSp489E/maxresdefault.jpg" alt="banner">
            <div class="carousel-caption d-none d-md-block"><p class="font-weight-bold">Sản phẩm chất lượng cao</p></div>
        </div>
        <div class="carousel-item">
            <img class="intro-slide" src="https://i.ytimg.com/vi/KpI-QDbrf0Y/maxresdefault.jpg" alt="banner">
            <div class="carousel-caption d-none d-md-block"><p class="font-weight-bold">Liên hệ ngay hôm nay</p></div>
        </div>
    </div>
</div>

      <div class="container">
    <h2>Danh mục phổ biến</h2>
    
    <div class="category-container">
        <?php while ($row = $result_categories->fetch_assoc()): ?>
            <!-- Mỗi danh mục hiển thị tên và số lượng sản phẩm -->
            <div class="category-item" style="background-color: #<?= dechex(rand(100000, 999999)) ?>">
                <img src="<?= htmlspecialchars($row['category_img']) ?>" alt="">
                <?= htmlspecialchars($row['category_name']) ?>
                (<?= $row['total_products'] ?> sản phẩm)
            </div>
        <?php endwhile; ?>
    </div>

    <h2>Top sản phẩm nổi bật</h2>
    <div class="product-list">
        <?php while ($row = $result_products->fetch_assoc()): ?>
            <a href="index.php?navigate=product_info&product_id=<?= htmlspecialchars($row['product_id']) ?>">
            <div class="product-card">
                <!-- Hiển thị nhãn giảm giá (nếu có) -->
                <?php if($row['product_discount'] > 0): ?>
                    <div class="discount-badge">
                        -<?= $row['product_discount'] ?>%
                    </div>
                <?php endif; ?>
                
                <img src="assets/images/products/<?= htmlspecialchars($row['product_image']) ?>" 
                     alt="<?= htmlspecialchars($row['product_title']) ?>">
                     
                <p><strong><?= htmlspecialchars($row['product_title']) ?></strong></p>
                
                <p>
                    <del><?= number_format($row['product_price']) ?>đ</del>
                </p>
                <p>
                    <span>
                        <?= number_format($row['product_price'] * (1 - $row['product_discount'] / 100)) ?>đ
                    </span>
                </p>
            </div>
            </a>
        <?php endwhile; ?>
    </div>
</div>
<div class="container">
    <h2>Danh mục sản phẩm</h2>

    <!-- THANH DANH MỤC -->
    <div class="category-bar">
        <?php 
        if($result_categories1 && $result_categories1->num_rows > 0) {
            while($cat = $result_categories1->fetch_assoc()) {
        ?>
            <!-- Mỗi danh mục là 1 link, truyền cat_id lên GET -->
            <a href="index.php?navigate=show_products&category_id=<?php echo $cat['category_id']; ?>">
                <button>
                    <?php echo htmlspecialchars($cat['category_name']); ?>
                </button>
            </a>
        <?php
            }
        }
        ?>
    </div>

    <!-- KHU VỰC CHÍNH: DANH SÁCH SP + BANNER -->
    <div class="main-content">

        <!-- DANH SÁCH SẢN PHẨM (bên trái) -->
        <div style="flex:2;">
            <div class="product-grid">
                <?php 
                if($result_products1 && $result_products1->num_rows > 0) {
                    while($row = $result_products1->fetch_assoc()) {
                ?>
                        <div class="product-card">
                            <?php if($row['product_discount'] > 0) { ?>
                                <div class="discount-badge">
                                    -<?php echo (int)$row['product_discount']; ?>%
                                </div>
                            <?php } ?>

                            <img src="assets/images/products/<?php echo htmlspecialchars($row['product_image']); ?>"
                                 alt="<?php echo htmlspecialchars($row['product_title']); ?>">

                            <div class="product-title">
                                <?php echo htmlspecialchars($row['product_title']); ?>
                            </div>

                            <!-- Giá gốc nếu có giảm giá -->
                            <?php if($row['product_discount'] > 0) { ?>
                                <div class="old-price">
                                    <?php echo number_format($row['product_price'], 0, ',', '.'); ?>đ
                                </div>
                            <?php } ?>

                            <!-- Giá sau giảm (nếu có) hoặc giá gốc -->
                            <div class="product-price">
                                <?php
                                $priceAfterDiscount = $row['product_price'] * (1 - $row['product_discount']/100);
                                echo number_format($priceAfterDiscount, 0, ',', '.').'đ';
                                ?>
                            </div>
                        </div>
                <?php
                    } // end while
                } else {
                ?>
                    <p>Không có sản phẩm nào.</p>
                <?php
                }
                ?>
            </div>
        </div>

        <!-- BANNER QUẢNG CÁO (bên phải) -->
        <div class="banner">
            <img src="assets/images/products/image.png" alt="Banner quảng cáo">
        </div>
    </div>
</div>
      <section class="section-1">
          <div class="container text-center">
              <div class="row">
                  <div class="col-md-6 col-12">
                      <div class="pray">
                          <img
                              src="./assets/images/banners/banner4.jpg"
                              alt="Pray"
                              class=""
                          />
                      </div>
                  </div>
                  <div class="col-md-6 col-12">
                      <div class="panel text-left">
                          <h1>Cửa hàng Apple</h1>
                          <p class="pt-4">
                              Chào mừng bạn đến với của hàng công nghệ trực tuyến của chúng tôi,
                              nơi thế giới công nghệ trở nên sống động.
                              Chúng tôi cung cấp một bộ sưu tập đá quý văn học đa dạng,
                              từ những tác phẩm kinh điển vượt thời gian đến những tác
                              phẩm bán chạy nhất đương đại.
                          </p>
                          <p>
                              Khám phá, khám phá và để trí tưởng tượng của bạn bay cao.
                              Với giao diện thân thiện với người dùng và đặt hàng dễ dàng,
                              lần đọc tuyệt vời tiếp theo của bạn chỉ là một cú nhấp chuột.
                              Hãy cùng chúng tôi tôn vinh sự kỳ diệu của mỗi thiết bị công nghệ.
                          </p>
                      </div>
                  </div>
              </div>
          </div>
      </section>
      <!-- Section 4 -->
      <section class="section-4">
          <div class="container text-center">
              <h1 class="text-dark">Khách hàng nói gì về chúng tôi</h1>
              <p class="font-italic">Phản hồi từ khách hàng trung thành của chúng tôi</p>
          </div>
          <div class="team row">
              <div class="col-md-4 col-12 text-center">
                  <div class="card mr-2 d-inline-block shadow-lg">
                      <div class="card-img-top">
                          <img
                              src="./assets/images/banners/feedback1.jpg"
                              class="img-fluid p-4"
                              alt=""
                          />
                      </div>
                      <div class="card-body">
                          <h3 class="card-title">Quan Lam</h3>
                          <p class="card-text">
                              "Tôi thực sự hài lòng với trang web này! Giao diện người dùng dễ điều hướng,
                              và tìm sách thật nhanh chóng và đơn giản.
                              Tôi đã tìm thấy những chiếc điện thoại yêu thích của mình một cách dễ dàng."
                          </p>
                      </div>
                  </div>
              </div>
              <div class="col-md-4 col-12">
                  <div
                      id="carouselExampleControls"
                      class="carousel slide"
                      data-ride="carousel"
                  >
                      <div class="carousel-inner text-center">
                          <div class="carousel-item active">
                              <div
                                  class="card mr-2 d-inline-block shadow"
                              >
                                  <div class="card-img-top">
                                      <img
                                          src="./assets/images/banners/feedback2.jpg"
                                          class="img-fluid p-4"
                                          alt=""
                                      />
                                  </div>
                                  <div class="card-body">
                                      <h3 class="card-title">
                                          Trung
                                      </h3>
                                      <p class="card-text">
                                          "Dịch vụ khách hàng tuyệt vời.
                                          Họ đã giúp tôi giải quyết vấn đề với đơn đặt hàng của mình một cách nhanh chóng và chuyên nghiệp.
                                          Tôi đánh giá cao tính chuyên nghiệp của họ."
                                      </p>
                                  </div>
                              </div>
                          </div>
                          <div class="carousel-item">
                              <div
                                  class="card d-inline-block mr-2 shadow"
                              >
                                  <div class="card-img-top">
                                      <img
                                          src="./assets/images/banners/feedback3.jpg"
                                          class="img-fluid p-4"
                                          alt=""
                                      />
                                  </div>
                                  <div class="card-body">
                                      <h3 class="card-title">
                                          Giáp
                                      </h3>
                                      <p class="card-text">
                                          "Trang web này là giấc mơ của những người yêu các sản phẩm của Apple. Nó dễ sử dụng,
                                          cung cấp nhiều loại điện thoại đẹp và giao hàng nhanh chóng.
                                          Tôi là một khách hàng hạnh phúc!"
                                      </p>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="col-md-4 col-12 text-center">
                  <div class="card mr-2 d-inline-block shadow-lg">
                      <div class="card-img-top">
                          <img
                              src="./assets/images/banners/feedback4.jpg"
                              class="img-fluid p-4"
                              alt=""
                          />
                      </div>
                      <div class="card-body">
                          <h3 class="card-title">Giáp Nguyễn</h3>
                          <p class="card-text">
                              "Giao hàng nhanh và đóng gói cẩn thận.
                              Sách đến trong tình trạng tốt, không bị hư hại gì.
                              Chắc chắn trong tương lai tôi sẽ quay lại mua điện thoại ở đây ở đây.”
                          </p>
                      </div>
                  </div>
              </div>
          </div>
      </section>     
</div>

<style>
/* Đặt font chữ, màu nền chung */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f5f5f5;
    color: #333;
    line-height: 1.6;
}

/* Khung chứa nội dung chính */
.container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
}

/* Tiêu đề chung */
h2 {
    font-size: 15px;
    font-weight: bold;
    margin-bottom: 15px;
    position: relative;
    color: #333;
    margin-top: 30px;
}
h2::after {
    content: "";
    width: 60px;
    height: 3px;
    background-color: #a00;
    position: absolute;
    bottom: -5px;
    left: 0;
}

/* --- DANH MỤC PHỔ BIẾN --- */
.category-container {
    display: flex;
    gap: 15px;
    overflow-x: auto;      /* Cho phép trượt ngang nếu nhiều danh mục */
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.category-container::-webkit-scrollbar {
    height: 6px;
}
.category-container::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 3px;
}

.category-item {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    min-width: 200px;
    font-size: 16px;
    font-weight: bold;
    color: #fff; /* text color */
    cursor: pointer;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 2px solid transparent;
    overflow: hidden; /* Để ẩn phần ảnh nếu quá lớn */
    color: black;
    height: 120px;
}
.category-item img {
    width: 50px;
    height: auto;
    margin-left: 10px;
}
.category-item:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

/* --- TOP SẢN PHẨM NỔI BẬT --- */
.product-list {
    display: flex;
    gap: 15px;
    overflow-x: auto;      /* Cho phép trượt ngang nếu nhiều sản phẩm */
    padding-bottom: 10px;
    margin-bottom: 30px;
}
.product-list::-webkit-scrollbar {
    height: 6px;
}
.product-list::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 3px;
}

.product-card {
    position: relative;
    background: white;
    border-radius: 10px;
    padding: 15px;
    width: 220px;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
}

.product-card img {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 10px;
}

.product-card p {
    margin: 5px 0;
    font-size: 14px;
}
.product-card strong {
    font-size: 15px;
}
.product-card del {
    color: #999;
    font-size: 13px;
}
.product-card span {
    font-size: 16px;
    font-weight: bold;
    color: red;
}

/* Nhãn giảm giá ở góc trái trên */
.discount-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #28a745; /* Màu xanh lá */
    color: white;
    padding: 5px 8px;
    font-size: 12px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

</style>

<style>

/* Tiêu đề lớn */

h2::after {
    content: '';
    width: 60px;
    height: 3px;
    background: #dc3545;
    position: absolute;
    bottom: -5px;
    left: 0;
}

/* Thanh danh mục */
.category-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}
.category-bar button {
    background: #f0f0f0;
    border: none;
    border-radius: 20px;
    padding: 10px 20px;
    cursor: pointer;
    font-weight: bold;
    color: #333;
    transition: background 0.3s;
}
.category-bar button:hover {
    background: #ddd;
}

/* Khu vực chính: danh sách sản phẩm + banner */
.main-content {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

/* Banner bên phải */
.banner {
    flex: 1;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    top: 20px;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    height: 640px;
}
.banner img {
    width: 100%;
    height: 640px;
    display: block;
    
}

/* Khu vực sản phẩm */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 20px;
}
.product-card {
    background: #fff;
    border-radius: 8px;
    padding: 15px;
    text-align: center;
    position: relative;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.product-card:hover {
    transform: translateY(-3px);
}
.product-card img {
    width: 100%;
    height: auto;
    border-radius: 5px;
    margin-bottom: 10px;
}
.product-title {
    font-size: 16px;
    color: #333;
    margin-bottom: 5px;
    font-weight: bold;
}
.product-price {
    color: #dc3545;
    font-weight: bold;
    margin-bottom: 5px;
}
.old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
}
.discount-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #28a745; 
    color: #fff;
    padding: 4px 8px;
    font-size: 12px;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

</style>