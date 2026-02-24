<?php

$token = "8258852892:AAFEnFp-C9kq32zSsXqCSPcsj79igSHiaMI";
$chat_id = "1046251424";

$fio = $_POST['fio'];
$phone = $_POST['phone'];
$car = $_POST['car'];
$date_start = $_POST['date_start'];
$date_end = $_POST['date_end'];

$message = "🚖 Новая заявка с сайта\n\n";
$message .= "👤 ФИО: $fio\n";
$message .= "📞 Телефон: $phone\n";
$message .= "🚗 Авто: $car\n";
$message .= "📅 Начало: $date_start\n";
$message .= "📅 Конец: $date_end";

$url = "https://api.telegram.org/bot$token/sendMessage";

$data = [
    'chat_id' => $chat_id,
    'text' => $message
];

$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query($data),
    ]
];

$context = stream_context_create($options);
file_get_contents($url, false, $context);

// возврат на сайт
header("Location: index.php?success=1");
exit;
?>