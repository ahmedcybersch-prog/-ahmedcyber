<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST['message'] ?? '');
    $service = trim($_POST['serviceName'] ?? 'طلب خدمة');

    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "الرجاء تعبئة الاسم وبريد إلكتروني صالح.";
        exit;
    }

    $to = "ahmedcyber.sch@gmail.com";
    $subject = "طلب خدمة من موقع AhmedCyber: $service";
    $body = "الاسم: $name\nالبريد: $email\nالخدمة: $service\n\nالرسالة:\n$message\n";
    $headers = "From: $name <$email>\r\n";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: thankyou.html");
        exit;
    } else {
        http_response_code(500);
        echo "حدث خطأ أثناء إرسال الرسالة.";
    }
} else {
    http_response_code(405);
    echo "طريقة الطلب غير مدعومة.";
}
?>