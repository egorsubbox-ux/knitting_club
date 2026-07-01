<?php
header('Content-Type: application/json; charset=utf-8');

// Запрашиваем 6 самых популярных новых цветовых палитр с ColourLovers
$apiUrl = "http://www.colourlovers.com/api/palettes/new?format=json&numResults=6";

// Инициализируем curl
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Настройки таймаута (чтобы скрипт не зависал долго при отсутствии интернета)
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);

// Отключаем проверку SSL для совместимости с локальными сборками XAMPP
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

// Полный набор заголовков, чтобы API не блокировало запрос
$headers = [
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept: application/json, text/plain, */*',
    'Accept-Language: ru-RU,ru;q=0.9,en-US;q=0.8,en;q=0.7'
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Проверяем корректность ответа
if ($response && $http_code === 200) {
    // Декодируем и отдаем оригинальный ответ
    echo $response;
} else {
    // ФОЛБЕК: Если API лежит или нет интернета, отдаем качественные вязальные палитры
    $fallback_palettes = [
        [
            "title" => "Теплый Свитер",
            "userName" => "KnittingClub",
            "colors" => ["703811", "8B4513", "DF7422", "DFB786", "FCEFD2"]
        ],
        [
            "title" => "Осенний Лес",
            "userName" => "KnittingClub",
            "colors" => ["326A3D", "C15C56", "351C0F", "DF7422", "E8CDA9"]
        ],
        [
            "title" => "Нежная Альпака",
            "userName" => "KnittingClub",
            "colors" => ["FCEFD2", "E8CDA9", "FFFFFF", "DFB786", "A97544"]
        ],
        [
            "title" => "Ягодный Мусс",
            "userName" => "KnittingClub",
            "colors" => ["C15C56", "351C0F", "E8CDA9", "FFFFFF", "703811"]
        ],
        [
            "title" => "Утренний Туман",
            "userName" => "KnittingClub",
            "colors" => ["351C0F", "703811", "8B4513", "FFFFFF", "FCEFD2"]
        ],
        [
            "title" => "Хвойный Вечер",
            "userName" => "KnittingClub",
            "colors" => ["326A3D", "351C0F", "703811", "E8CDA9", "FFFFFF"]
        ]
    ];
    echo json_encode($fallback_palettes, JSON_UNESCAPED_UNICODE);
}
?>