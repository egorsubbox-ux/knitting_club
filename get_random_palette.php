<?php
require_once 'db.php';

// Прокси-скрипт для получения случайной палитры с ColourLovers API
$url = 'http://www.colourlovers.com/api/palettes/random?format=json';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200 && !empty($response)) {
    // API возвращает массив с одним объектом палитры
    echo $response;
} else {
    // Резервный генератор уникальной случайной палитры, если внешнее API недоступно
    $fallback_titles = [
        'Утренний туман', 'Мятный чай', 'Осенний урожай', 
        'Ягодный мусс', 'Лавандовый вечер', 'Горный ручей', 
        'Морской бриз', 'Золотой закат', 'Хвойный бор'
    ];
    
    // Генерация 5 случайных HEX-цветов
    $random_colors = [];
    for ($i = 0; $i < 5; $i++) {
        $random_colors[] = sprintf('%06X', mt_rand(0, 0xFFFFFF));
    }
    
    $random_palette = [
        [
            'title' => $fallback_titles[array_rand($fallback_titles)],
            'userName' => 'KnittingClubBot',
            'colors' => $random_colors
        ]
    ];
    
    echo json_encode($random_palette, JSON_UNESCAPED_UNICODE);
}
?>