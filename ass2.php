<?php
session_start();

function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

$result = "";
$hash_value = "";

if (isset($_POST['hash'])) {
    $password = $_POST['password'];
    $hash_value = hash_password($password);
    $_SESSION['hash'] = $hash_value;
    $result = "تم إنشاء التجزئة بنجاح";
}

if (isset($_POST['verify'])) {
    $password = $_POST['password'];

    if (isset($_SESSION['hash'])) {
        if (verify_password($password, $_SESSION['hash'])) {
            $result = "Match ✔️ كلمة المرور متطابقة";
        } else {
            $result = "No Match ❌ كلمة المرور غير متطابقة";
        }
    } else {
        $result = "يجب إنشاء التجزئة أولاً";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Hashing</title>
</head>
<body>

<h2>اختبار كلمة المرور</h2>

<form method="post">
    <label>أدخل كلمة المرور:</label><br>
    <input type="text" name="password" required><br><br>

    <button type="submit" name="hash">Hashing</button>
    <button type="submit" name="verify">Verify</button>
</form>

<br>

<?php
if (!empty($hash_value)) {
    echo "<strong>التجزئة (Hash):</strong><br>";
    echo $hash_value . "<br><br>";
}

if (!empty($result)) {
    echo "<strong>النتيجة:</strong><br>";
    echo $result;
}
?>

</body>
</html>
