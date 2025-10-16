
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $degree = $_POST['degree'];

    echo "<h1>البيانات المدخلة</h1>";
    echo "الاسم الأول: " . $firstName . "<br>";
    echo "الاسم الأخير: " . $lastName . "<br>";
    echo "البريد الإلكتروني: " . $email . "<br>";
    echo "الدرجة العلمية: " . $degree . "<br>";
}
?>
