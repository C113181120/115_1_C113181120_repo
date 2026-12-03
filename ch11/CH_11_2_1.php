<?php
require("about_me.php");
echo "W13_EX02<br/><HR>";


$link =
    mysqli_connect("localhost", "root", "", "myschool")
    or die("failed to connect to MySQL database!<br/>");

echo "Connected database successfully!<br/>";

$sql = "SELECT * FROM students"; // SQL query string
echo "SQL query string $sql <br/>";

if ($result = mysqli_query($link, $sql)) {
    echo "Student data from myschool_c113181120:<br/>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"] . "-" . $row["name"] . "<br/>";
    }
    mysqli_free_result($result);
}
mysqli_close($link);