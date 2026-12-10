
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo</title>
</head>
<body>
    <form action="process.php" method="post">
        <h3>Gửi thông báo</h3>
        <label for="receiver">Email hoặc số điện thoại:</label>
        <input type="text" name="receiver" id="receiver" required>
        <br><br>
        <label for="message">Nội dung thông báo:</label>
        <input type="text" name="message" id="message" required>
        <br><br>

        <button type="submit">Gửi</button>
    </form>
</body>
</html>
