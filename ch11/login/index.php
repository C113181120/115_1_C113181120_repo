
<?php
session_start(); // 啟用交談期

// 檢查是否已經登入，若未登入則踢回 login.php
if (!isset($_SESSION["login_session"]) || $_SESSION["login_session"] != true) {
   header("Location: login.php");
   exit();
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>網站首頁</title>
</head>
<body>

<?php
// 印出圖片中的歡迎訊息
echo "歡迎使用者 " . $_SESSION["username"] . " " . $_SESSION["name"] . " 進入網站!";
?>

</body>
</html>