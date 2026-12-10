<?php
interface INotification {
    public function sendNotification(string $message): void;
}
class EmailNotification implements INotification {
    public function sendNotification(string $message): void {
        echo "Gửi Email: $message";
    }
}
class SMSNotification implements INotification {
    public function sendNotification(string $message): void {
        echo "Gửi SMS: $message";
    }
}
$receiver = $_POST['receiver'] ?? '';
$message = $_POST['message'] ?? '';
if (filter_var($receiver, FILTER_VALIDATE_EMAIL)) {
    $notification = new EmailNotification();
} else {
    $notification = new SMSNotification();
}

ob_start();
$notification->sendNotification($message);
$result = ob_get_clean();
header("Location: result.php?result=" . urlencode($result));
exit;