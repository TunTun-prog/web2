<?php
global $mysqli;
include("./config/connection.php");
  session_start();

  if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $sql_getName = "SELECT * FROM tbladmin WHERE admin_loginname = '$username' LIMIT 1";
    $query_getName = mysqli_query($mysqli, $sql_getName);
    $row_getName = mysqli_fetch_array($query_getName);
    if ($username == '' || $password == '') {
      $checkLogin = 'Please enter complete information!';
    } else {
      $sql_login = mysqli_query($mysqli, "SELECT * FROM tbladmin WHERE 
        admin_loginname = '$username' AND admin_password = '$password' LIMIT 1");
      $count = mysqli_num_rows($sql_login);
      if ($count > 0) {
        $_SESSION['admin'] = $username;
        header("location: index.php");
      } else {
        $checkLogin = 'Username or password is incorrect!';
      }
    }
  }
  if (isset($_POST['Đăng kí'])) {
    $newUsername = $_POST['newUsername'];
    $newPassword = md5($_POST['newPassword']);

    $sql_checkUsername = "SELECT * FROM tbladmin WHERE admin_loginname = '$newUsername' LIMIT 1";
    $query_checkUsername = mysqli_query($mysqli, $sql_checkUsername);
    $row_checkUsername = mysqli_fetch_array($query_checkUsername);

    if ($row_checkUsername) {
        $checkRegister = "Username already exists!";
    } else {
        $sql_register = "INSERT INTO tbladmin (admin_loginname, admin_password)
                                VALUES ('$newUsername', '$newPassword')";
        $query_register = mysqli_query($mysqli, $sql_register);

        if ($query_register) {
            $checkRegister = "Registration successful!";
        } else {
            $checkRegister = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset=utf-8>
  <title>Đăng nhập Admin</title>
  <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/bootstrap/js/bootstrap.bundle.js">
  <link rel="stylesheet" href="../assets/bootstrap/js/bootstrap.bundle.min.js">
  <link rel="stylesheet" href="./css/style.css">
</head>

<body>
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-md-6">
        <div class="col-md-12">
          <h2 class="text-center text-info mt-5">Đăng nhập tài khoản của Admin</h2>
          <p class="text-center text-danger font-weight-bold">
            <?php if (isset($checkLogin)) {
              echo $checkLogin;
            } else {
              echo " ";
            }
            ?>
          </p>
          <form method="POST" action="">
              <div class="form-group">
                <td class="text-info">Tài khoản</td>
                <td><input class="form-control" type="text" name="username"></td>
              </div>
              <div class="form-group">
                <td class="text-info">Mật khẩu</td>
                <td> <input class="form-control" type="password" name="password"></td>
              </div>
              <div class="text-center"> 
                <input type="submit" 
                class="btn btn-danger" name="login" value="Đăng nhập">
              </div>
          </form>
          
        </div>
      </div>
    </div>
  </div>
</body>
</html>
