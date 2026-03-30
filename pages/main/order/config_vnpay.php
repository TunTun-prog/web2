<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
/*
  * Để thay đổi tiêu đề giấy phép này, hãy chọn Tiêu đề giấy phép trong Thuộc tính dự án.
  * Để thay đổi file mẫu này, chọn Tools | Mẫu
  * và mở mẫu trong trình chỉnh sửa.
 */

$vnp_TmnCode = "6448J9KM"; //Mã định danh merchant kết nối (Terminal Id)
$vnp_HashSecret = "SVNGVSURPDMNKHKCARGKTYPSZVYJREHU"; //Secret key
$vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";  //http://sandbox.vnpayment.vn/tryitnow/Home/CreateOrder
$vnp_Returnurl = "http://localhost:81/Webbandienthoai/Frontend/index.php?navigate=finish";
$vnp_apiUrl = "http://sandbox.vnpayment.vn/merchant_webapi/merchant.html";//https://sandbox.vnpayment.vn/merchant_webapi/merchant.html
$apiUrl = "https://sandbox.vnpayment.vn/merchant_webapi/api/transaction";
//Config input format
//Expire
$startTime = date("YmdHis");
$expire = date('YmdHis',strtotime('+15 minutes',strtotime($startTime)));
if ($data["vnp_ResponseCode"] == "00") {

    // Thanh toán thành công

    // Hiển thị thông báo thanh toán thành công
    echo "<h1>Thanh toán thành công</h1>";
    echo "<p>Mã đơn hàng: " . $data["vnp_OrderInfo"] . "</p>";
    echo "<p>Số tiền thanh toán: " . $data["vnp_Amount"] . "</p>";
    echo "<p>Ngân hàng thanh toán: " . $data["vnp_BankCode"] . "</p>";
    echo "<p>Thời gian thanh toán: " . $data["vnp_TransactionDate"] . "</p>";

} else {

    // Thanh toán thất bại
    // Hiển thị thông báo thanh toán thất bại
    echo "<h1>Thanh toán thất bại</h1>";
    echo "<p>Lý do thất bại: " . $data["vnp_ResponseMessage"] . "</p>";

}

?>