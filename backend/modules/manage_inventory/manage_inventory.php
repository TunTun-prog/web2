<?php
// Xử lý khi admin cập nhật số lượng tồn kho
if (isset($_POST['update_inventory'])) {
    $product_id   = intval($_POST['product_id']);
    $new_quantity = floatval($_POST['product_quantity']);

    $stmt = $mysqli->prepare("UPDATE tblproduct SET product_quantity = ? WHERE product_id = ?");
    $stmt->bind_param("di", $new_quantity, $product_id);

    if ($stmt->execute()) {
        $message = "Cập nhật tồn kho thành công!";
    } else {
        $message = "Lỗi cập nhật tồn kho: " . $stmt->error;
    }
    $stmt->close();
}
?>
<style>
        /* Đặt font chữ chung cho trang */
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 20px;
        }
        /* Container tổng */
        #content.container-fluid {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        /* Tiêu đề */
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        /* Thông báo */
        .message, .error {
            text-align: center;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .message {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
        /* Bảng */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background: #007bff;
            color: #fff;
        }
        table th, table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        /* Form trong bảng */
        form {
            display: inline-block;
            margin: 0;
        }
        input[type="number"] {
            width: 70px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
        }
        input[type="submit"] {
            padding: 6px 12px;
            background: #28a745;
            border: none;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #218838;
        }
        /* Responsive cho bảng */
        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            table tr {
                margin-bottom: 15px;
            }
            table th {
                background: none;
                color: #333;
                text-align: left;
            }
            table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 45%;
                padding-left: 15px;
                font-weight: bold;
                text-align: left;
            }
        }
    </style>
    <div id="content" class="container-fluid">
        <h1>Quản lý tồn kho</h1>
        <?php if(isset($message)): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Số lượng tồn kho</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Lấy danh sách sản phẩm chưa bị xóa
            $result = $mysqli->query("SELECT product_id, product_title, product_quantity FROM tblproduct WHERE product_deleted = 0");
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()):
            ?>
                    <tr>
                        <td data-label="ID sản phẩm"><?php echo $row['product_id']; ?></td>
                        <td data-label="Tên sản phẩm"><?php echo htmlspecialchars($row['product_title']); ?></td>
                        <td data-label="Số lượng tồn kho">
                            <form method="post" action="">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <input type="number" name="product_quantity" value="<?php echo $row['product_quantity']; ?>" min="0">
                        </td>
                        <td data-label="Hành động">
                                <input type="submit" name="update_inventory" value="Cập nhật">
                            </form>
                        </td>
                    </tr>
            <?php
                endwhile;
            } else {
                echo "<tr><td colspan='4'>Không có sản phẩm nào</td></tr>";
            }
            $result->free();
            $mysqli->close();
            ?>
            </tbody>
        </table>
    </div>
