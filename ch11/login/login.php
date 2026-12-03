<?php
session_start();  // 啟用交談期
$username = "";
$password = "";

// 取得表單欄位值
if (isset($_POST["Username"]))
   $username = $_POST["Username"];
if (isset($_POST["Password"]))
   $password = $_POST["Password"];

if ($username != "" && $password != "") {
   // 【請確認這裡】改成你在 phpMyAdmin 裡的實際資料庫名稱
   $link = mysqli_connect("localhost", "root", "", "myschool");
   mysqli_query($link, 'SET NAMES utf8'); // 避免中文亂碼

   $sql = "SELECT * FROM students WHERE password='" . $password . "' AND username='" . $username . "'";
   $result = mysqli_query($link, $sql);
   $total_records = mysqli_num_rows($result);

   // 判斷是否有查詢到使用者資料
   if ($total_records > 0) {
      $row = mysqli_fetch_assoc($result);
      
      // 將資料庫抓到的欄位存入 Session
      // (註：若你的資料表欄位名稱不是 sno 或 name，請依實際欄位名稱修改)
      $_SESSION["login_session"] = true;
      $_SESSION["username"] = $row["username"]; 
      $_SESSION["name"] = $row["name"]; 

      mysqli_close($link);
      // 登入成功，跳轉到歡迎畫面 (index.php)
      header("Location: index.php");
      exit();
   } else {
      echo "<center><font color='red'>使用者名稱或密碼錯誤!</font></center>";
      $_SESSION["login_session"] = false;
   }
   mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>會員登入</title>
</head>
<body>

<form action="login.php" method="post">
    <table align="center" bgcolor="#FFCC99">
        <tr>
            <td><font size="2">使用者名稱:</font></td>
            <td><input type="text" name="Username" size="15" maxlength="10" /></td>
        </tr>
        <tr>
            <td><font size="2">使用者密碼:</font></td>
            <td><input type="password" name="Password" size="15" maxlength="10" /></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="登入網站" />
            </td>
        </tr>
    </table>
</form>

</body>
</html>