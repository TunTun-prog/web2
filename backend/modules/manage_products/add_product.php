<?php 
$sql_category = "SELECT * FROM tblcategory ORDER BY category_id DESC";
$query_category = mysqli_query($mysqli, $sql_category);
?>

<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold">
            Thêm sản phẩm
        </div>
        <div class="card-body">
            <form action="modules/manage_products/add.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="product_title">Tiêu đề</label>
                            <input class="form-control" required type="text" name="product_title" id="product_title">
                        </div>
                        <div class="form-group">
                            <label for="product_price">Giá</label>
                            <input class="form-control" required type="text" name="product_price" id="product_price">
                        </div>
                        <div class="form-group">
                            <label for="product_quantity">Số lượng</label>
                            <input class="form-control" required type="text" name="product_quantity" id="product_quantity">
                        </div>
                        <div class="form-group">
                            <label for="product_author">Tác giả</label>
                            <input class="form-control" required type="text" name="product_author" id="product_author">
                        </div>
                    </div>      
                    <div class="col-6">
                        <div class="form-group">
                            <label for="product_description">Mô tả</label>
                            <textarea name="product_description" class="form-control" required id="product_description" cols="30" rows="5"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Ảnh</label>
                            <input class="form-control" required type="file" name="product_image" id="product_image" accept="image/*" onchange="previewImage(event)">
                            <div id="image-preview" style="margin-top: 10px;">
                                <!-- Ảnh xem trước sẽ xuất hiện ở đây -->
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Danh mục</label>
                    <select class="form-control" required name="category">
                        <option value="">-- Chọn thể loại --</option>
                        <?php while ($row_category = mysqli_fetch_array($query_category)) { ?>
                            <option value="<?php echo $row_category['category_id']; ?>">
                                <?php echo $row_category['category_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="product_discount">Giảm giá (%)</label>
                    <input class="form-control" required type="text" name="product_discount" id="product_discount">
                </div>

                <input type="submit" class="btn btn-primary" value="Thêm" name="submit">
            </form>
        </div>
    </div>
</div>

<!-- JavaScript để xem trước hình ảnh -->
<script>
function previewImage(event) {
    var input = event.target;
    var previewDiv = document.getElementById('image-preview');
    previewDiv.innerHTML = ''; // Clear ảnh cũ (nếu có)

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var imgElement = document.createElement("img");
            imgElement.src = e.target.result;
            imgElement.style.maxWidth = "200px"; // Giới hạn chiều rộng ảnh
            imgElement.style.maxHeight = "200px"; // Giới hạn chiều cao ảnh
            imgElement.className = "img-thumbnail"; // Bootstrap class cho đẹp
            previewDiv.appendChild(imgElement);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
