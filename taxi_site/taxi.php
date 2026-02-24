<?php
// Подключаем PHPMailer (нужно скачать с https://github.com/PHPMailer/PHPMailer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // или путь к PHPMailer

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);
    
    try {
        // Настройки SMTP (пример для Яндекса)
        $mail->isSMTP();
        $mail->Host = 'smtp.yandex.ru';
        $mail->SMTPAuth = true;
        $mail->Username = 'ваш-логин@yandex.ru';
        $mail->Password = 'пароль-приложения'; // Не обычный пароль, а пароль приложения!
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';
        
        // От кого и кому
        $mail->setFrom('ваш-логин@yandex.ru', 'Таксопарк Айлин');
        $mail->addAddress('89083293726@ya.ru', 'Айлин'); // Можно на email
        
        // Контент письма
        $mail->isHTML(true);
        $mail->Subject = 'Новая заявка на аренду';
        
        $body = "<h2>Новая заявка на аренду авто</h2>";
        $body .= "<p><b>ФИО:</b> " . $_POST['fio'] . "</p>";
        $body .= "<p><b>Телефон:</b> " . $_POST['phone'] . "</p>";
        $body .= "<p><b>Автомобиль:</b> " . $_POST['car'] . "</p>";
        $body .= "<p><b>Дата начала:</b> " . $_POST['date_start'] . "</p>";
        $body .= "<p><b>Дата окончания:</b> " . $_POST['date_end'] . "</p>";
        
        $mail->Body = $body;
        $mail->send();
        
        header("Location: index.html?success=1");
    } catch (Exception $e) {
        header("Location: index.html?error=1");
    }
}
?>