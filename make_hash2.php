<?php
// public/make_hash.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <style>
        body{font-family:Arial;background:#f5f7fb;padding:40px}
        .box{background:white;padding:20px;border-radius:10px;width:500px}
        input,button{padding:10px;margin-top:10px;width:100%}
        textarea{width:100%;height:80px;margin-top:10px}
    </style>
</head>
<body>

<div class="box">
<h2>Generate Password Hash</h2>

<form method="post">
<input type="text" name="password" placeholder="Enter password" required>
<button type="submit">Generate Hash</button>
</form>

<?php
if(isset($_POST["password"])){
    $password = $_POST["password"];
    $hash = password_hash($password, PASSWORD_DEFAULT);

    echo "<h3>Generated Hash</h3>";
    echo "<textarea>$hash</textarea>";
}
?>

</div>

</body>
</html>