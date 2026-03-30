<?php
// include 'db_connect.php';

// 2) Xóa Banner (nếu có action=delete)
if (isset($_GET['action']) && $_GET['action'] == 'deletebanner' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    // Lấy đường dẫn ảnh để xóa file
    $sqlGet = "SELECT image_url FROM banners WHERE id = $id";
    $resultGet = mysqli_query($mysqli, $sqlGet);
    if ($rowGet = mysqli_fetch_assoc($resultGet)) {
        $file_path = "../" . $rowGet['image_url']; // Thêm ../ nếu cần
        if (file_exists($file_path)) {
            unlink($file_path); // Xóa file ảnh trên server
        }
    }
    // Xóa banner trong database
    $sqlDel = "DELETE FROM banners WHERE id = $id";
    mysqli_query($mysqli, $sqlDel);

    // Thông báo và reload trang
    echo "<script>alert('Đã xóa banner!'); window.location='index.php?banner=banner_list';</script>";
    exit();
}


// Xử lý khi form được gửi
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_GET['action'])) {
    $caption = $_POST['caption'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    // Xử lý upload ảnh
    $target_dir = "../assets/images/banners/";
    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    // Kiểm tra nếu thư mục chưa tồn tại thì tự động tạo
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Kiểm tra lỗi upload file
if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
    die("Lỗi upload: " . $_FILES["image"]["error"]);
}

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $clean_path = str_replace("../", "", $target_file);
        $query = "INSERT INTO banners (image_url, caption, position, status) 
                  VALUES ('$clean_path', '$caption', '$position', '$status')";
        mysqli_query($mysqli, $query);
        echo "<script>alert('Thêm banner thành công!');</script>";
    } else {
        echo "<script>alert('Lỗi khi tải ảnh lên.');</script>";
    }
}

// 3) Sửa Banner (nếu có action=edit)
$editData = null; // Biến tạm để lưu thông tin banner cần sửa
if (isset($_GET['action']) && $_GET['action'] == 'editbanner' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    
    // Nếu form sửa được submit
    if (isset($_POST['update_banner'])) {
        $caption   = $_POST['caption'];
        $position  = $_POST['position'];
        $status    = $_POST['status'];

        // Nếu có upload ảnh mới
        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "../assets/images/banners/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $image_name  = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Xóa ảnh cũ
                // Lấy đường dẫn ảnh cũ
                $sqlOld = "SELECT image_url FROM banners WHERE id = $id";
                $resultOld = mysqli_query($mysqli, $sqlOld);
                if ($rowOld = mysqli_fetch_assoc($resultOld)) {
                    $old_file_path = "../" . $rowOld['image_url'];
                    if (file_exists($old_file_path)) {
                        unlink($old_file_path);
                    }
                }

                // Lưu đường dẫn mới
                $clean_path = str_replace("../", "", $target_file);
                $sqlUp = "UPDATE banners 
                          SET image_url='$clean_path', caption='$caption', 
                              position='$position', status='$status'
                          WHERE id = $id";
                mysqli_query($mysqli, $sqlUp);
                echo "<script>alert('Cập nhật banner thành công!'); window.location='index.php?banner=banner_list';</script>";
                exit();
            } else {
                echo "<script>alert('Lỗi upload ảnh mới!');</script>";
            }
        } else {
            // Không đổi ảnh
            $sqlUp = "UPDATE banners 
                      SET caption='$caption', position='$position', status='$status'
                      WHERE id = $id";
            mysqli_query($mysqli, $sqlUp);
            echo "<script>alert('Cập nhật banner thành công!'); window.location='index.php?banner=banner_list';</script>";
            exit();
        }
    }

    // Lấy dữ liệu banner để hiển thị lên form sửa
    $sqlEdit = "SELECT * FROM banners WHERE id = $id";
    $resEdit = mysqli_query($mysqli, $sqlEdit);
    $editData = mysqli_fetch_assoc($resEdit);
}


// Lấy danh sách banner
$query = "SELECT * FROM banners ORDER BY position ASC";
$result = mysqli_query($mysqli, $query);
?>

<div id="content" class="container-fluid">
    <h2 class="mb-3">Quản lý Banner</h2>
    
    <!-- Nút mở modal -->
    <button id="openModalBtn" class="btn btn-success mb-3">Thêm Banner</button>

    <!-- Modal thêm banner (JS thuần) -->
    <div id="addBannerModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h3>Thêm Banner</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Ảnh:</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Mô tả:</label>
                    <input type="text" name="caption" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Thứ tự:</label>
                    <input type="number" name="position" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Trạng thái:</label>
                    <select name="status" class="form-control">
                        <option value="active">Hiển thị</option>
                        <option value="inactive">Ẩn</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Thêm Banner</button>
            </form>
        </div>
    </div>


    <!-- Nếu có action=edit, hiển thị modal Sửa banner -->
    <?php if ($editData): ?>
    <div id="editBannerModal" class="modal-overlay" style="display:block;">
        <div class="modal-content">
            <span class="close-btn-edit">&times;</span>
            <h3>Sửa Banner</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Ảnh mới (nếu muốn đổi):</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Mô tả:</label>
                    <input type="text" name="caption" class="form-control" 
                           value="<?php echo $editData['caption']; ?>">
                </div>
                <div class="mb-3">
                    <label>Thứ tự:</label>
                    <input type="number" name="position" class="form-control" 
                           value="<?php echo $editData['position']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>Trạng thái:</label>
                    <select name="status" class="form-control">
                        <option value="active"   <?php if($editData['status']=='active') echo 'selected'; ?>>Hiển thị</option>
                        <option value="inactive" <?php if($editData['status']=='inactive') echo 'selected'; ?>>Ẩn</option>
                    </select>
                </div>
                <!-- Nút ẩn để phân biệt form edit -->
                <input type="hidden" name="update_banner" value="1">
                <button type="submit" class="btn btn-warning">Cập nhật</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Mô tả</th>
                <th>Thứ tự</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><img style="width: 360px; height: 140px;" src="../<?php echo $row['image_url']; ?>" alt=""></td>
                <td><?php echo $row['caption']; ?></td>
                <td><?php echo $row['position']; ?></td>
                <td><?php echo ($row['status'] == 'active') ? 'Hiển thị' : 'Ẩn'; ?></td>
                <td>
                    <!-- Link sửa: action=edit&id=... -->
                    <a href="?banner=banner_list&action=editbanner&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <!-- Link xóa: action=delete&id=... -->
                    <a href="?banner=banner_list&action=deletebanner&id=<?php echo $row['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Bạn có chắc muốn xóa?');">
                       Xóa
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- CSS để hiển thị modal -->
<style>
    /* Ẩn modal ban đầu */
    .modal-overlay {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Làm mờ nền */
    }
    .modal-content {
        background-color: white;
        width: 40%;
        margin: 10% auto;
        padding: 20px;
        border-radius: 8px;
        position: relative;
    }
    .close-btn, .close-btn-edit {
        position: absolute;
        top: 10px; right: 15px;
        font-size: 20px; cursor: pointer;
    }
</style>

<!-- JavaScript thuần để hiển thị modal -->
<script>
    var modal = document.getElementById("addBannerModal");
    var btn = document.getElementById("openModalBtn");
    var closeBtn = document.querySelector(".close-btn");

    // Khi nhấn nút mở modal
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // Khi nhấn nút đóng modal
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }

    // Khi nhấn ra ngoài modal thì đóng
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

<!-- JS đóng modal Sửa banner (nếu đang mở) -->
<script>
    var editModal   = document.getElementById("editBannerModal");
    var closeBtnE   = document.querySelector(".close-btn-edit");
    
    if (editModal) {
        closeBtnE.onclick = function() {
            editModal.style.display = "none";
            // Khi đóng modal sửa, ta có thể chuyển hướng hoặc chỉ ẩn
            // window.location = "index.php?banner=banner_list";
        }
        window.onclick = function(event) {
            if (event.target == editModal) {
                editModal.style.display = "none";
                window.location = "index.php?banner=banner_list&action=editbanner&id=7";
            }
        }
    }
</script>
