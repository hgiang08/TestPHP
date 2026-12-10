<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Kết quả thông báo</h3>
    <?php
    $result = $_GET['result'] ?? '';
    echo "<p>$result</p>";
    ?>
</body>
</html>