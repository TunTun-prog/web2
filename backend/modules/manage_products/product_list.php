
<?php
    if(isset($_GET['page'])){
        $page = $_GET['page'];
    } else{
        $page = 1;
    }
    if($page == '' || $page == 1){
        $begin = 0;
    } else{
        $begin = ($page*8)-8;
    }
    $sql_product="SELECT * FROM tblproduct Where product_enabled = 1 ORDER BY product_id DESC";
    if (isset($_POST['keyword'])) {
        $keyword= $_POST['keyword'];
        $sql_product = "SELECT * FROM tblproduct where product_enabled = 1 AND tblproduct.product_title LIKE '%" . $keyword . "%' OR tblproduct.product_author LIKE '%" . $keyword . "%'";
        $title = "Search results";
    }
    $query_product=mysqli_query($mysqli,$sql_product);
?>
<div id="content" class="container-fluid">
    <div class="card">
        <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
            <h5 class="m-0 ">Danh sách sản phẩm</h5>
            <div class="form-search form-inline">
                <form action="" method="POST" class="d-flex">
                    <input type="text" class="form-control form-search" placeholder="search" name="keyword">
                    <input type="submit" name="btn-search" value="Search" class="btn btn-info">
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="tableInfo">
                <table class="table">
                    <thead>
                        <tr>
                        <th>No.</th>
                        <th>ID</th>
                        <th>Tiêu đề</th>
                        <th>Số lượng</th>
                        <th>Hình ảnh</th>
                        <th>Giá</th>
                        <th>Giảm giá</th>
                        <th>Cập nhật</th>
                    </tr>
                </thead>
                        <?php
                        $i=0;
                        while ($row_product= mysqli_fetch_array($query_product)){
                            $i++;
                            ?>
                            <tbody>
                                <td><?php echo $i ?></td> 
                                <td><?php echo $row_product['product_id'];?></td>
                                <td><?php echo $row_product['product_title'];?></td>
                                <td><?php echo $row_product['product_quantity'];?></td>
                                <td> <img style="width: 180px; height: 180px; object-fit: contain; object-position: center center;" 
                                    src="../assets/images/products/<?php echo $row_product['product_image'];?>"/></td>
                                <td><?php echo number_format($row_product['product_price'],0,',','.');?></td>
                                <td><?php echo $row_product['product_discount'];?>%</td>
                                <td>
                                    <a href="?product=update_product&id=<?php echo $row_product['product_id'];?>" class="btn btn-success btn-sm rounded text-white mr-2" type="button" data-toggle="tooltip" data-placement="top" title="Edit"><i class="fa fa-edit"></i></a>
                                    <a href="#" onclick="handleDelete(<?php echo $row_product['product_id']; ?>)" class="btn btn-danger btn-sm rounded text-white" type="button" data-toggle="tooltip" data-placement="top" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </a>

                                </td>   
                            </tbody>
                        <?php
                        }
                    ?>
                </table>
            </div>      
            <?php
            if(!isset($_POST['keyword'])) {
            $sql_page= mysqli_query($mysqli, "SELECT * FROM tblproduct WHERE product_enabled = 1");
            $row_count = mysqli_num_rows($sql_page);
            $page = ceil($row_count/8);
            ?>				
            <ul class="d-flex justify-content-center list-unstyled">
                <?php
                  for($i=1;$i<=$page;$i++){
                ?>
                    <li class="p-2 m-1" <?php if($i==$page){echo 'style="background: #ccc"';}else{echo 'style="background: #fffff';}?>>
                        <a class="text-dark" href="index.php?product=product_list&page=<?php echo $i ?>"><?php echo $i ?></a>
                    </li>
                <?php
                } 
            }
                ?>
            </ul>
        </div>
    </div>
</div>
<script>
function handleDelete(productId) {
    // Gọi API nhỏ để kiểm tra sản phẩm đã bán chưa
    fetch('modules/manage_products/check_product_sold.php?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.sold) {
                // Nếu đã bán → tự động ẩn không hỏi
                window.location.href = 'modules/manage_products/delete_products.php?id=' + productId + '&mode=hide';
            } else {
                // Nếu chưa bán → hỏi xác nhận
                if (confirm('Sản phẩm chưa bán ra, bạn có chắc chắn muốn xóa?')) {
                    window.location.href = 'modules/manage_products/delete_products.php?id=' + productId + '&mode=delete';
                }
            }
        })
        .catch(error => {
            console.error('Lỗi:', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại.');
        });
}
</script>
