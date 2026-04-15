<?php
// Telegram Bot Webhook для УЗВ Профессионал
// Размещен на GitHub Pages: https://твой-username.github.io/uzv-telegram-bots/telegram-webhook.php

// Конфигурация ботов УЗВ
$bots = [
    'main' => [
        'token' => '8205134981:AAGuy_n5eRN9fI4Anbqkkkze-EPI9jqk0yE',
        'username' => '@uzv_pro_assistant_bot',
        'name' => 'Главный бот УЗВ'
    ],
    'calculators' => [
        'token' => '8796773671:AAGGQdlOwpXVRupsnYpJSQUp0tBYjJ_HMJI',
        'username' => '@uzv_calculators_bot',
        'name' => 'Калькуляторы УЗВ'
    ],
    'journal' => [
        'token' => '8681782446:AAG6i1em-mg2c-WsjYXLbQ3bz0-zoe2gbjk',
        'username' => '@uzv_journal_bot',
        'name' => 'Журнал учета УЗВ'
    ],
    'knowledge' => [
        'token' => '8456795741:AAFsEe7Vcjuqc08UIeR4gp4HaQxBaP6Lnas',
        'username' => '@uzv_knowledge_bot',
        'name' => 'База знаний УЗВ'
    ]
];

// Получаем входящие данные от Telegram
$update = json_decode(file_get_contents('php://input'), true);

if (!$update) {
    // Если запрос не от Telegram, показываем информацию
    showInfo();
    exit;
}

// Определяем, от какого бота пришло сообщение
$botType = detectBotType($update);
$botConfig = $bots[$botType] ?? $bots['main'];

// Обрабатываем сообщение
processUpdate($update, $botConfig);

// Функция определения типа бота
function detectBotType($update) {
    if (isset($update['message']['text'])) {
        $text = strtolower($update['message']['text']);
        
        if (strpos($text, '/calc') !== false || strpos($text, 'калькулятор') !== false) {
            return 'calculators';
        } elseif (strpos($text, '/journal') !== false || strpos($text, 'журнал') !== false) {
            return 'journal';
        } elseif (strpos($text, '/knowledge') !== false || strpos($text, 'знания') !== false) {
            return 'knowledge';
        }
    }
    return 'main';
}

// Функция обработки обновления
function processUpdate($update, $botConfig) {
    if (isset($update['message'])) {
        $message = $update['message'];
        $chatId = $message['chat']['id'];
        $text = $message['text'] ?? '';
        
        // Обработка команд
        switch ($text) {
            case '/start':
                sendWelcomeMessage($chatId, $botConfig);
                break;
            case '/menu':
                sendMainMenu($chatId, $botConfig);
                break;
            case '/help':
                sendHelp($chatId, $botConfig);
                break;
            case '/bots':
                sendBotsInfo($chatId, $botConfig);
                break;
            default:
                // Если команда не распознана
                sendMessage($chatId, "🤖 *{$botConfig['name']}*\n\nЯ получил ваше сообщение: `$text`\n\nИспользуйте /menu для навигации.", $botConfig);
        }
    }
}

// Функция отправки приветственного сообщения
function sendWelcomeMessage($chatId, $botConfig) {
    $message = "🎣 *Добро пожаловать в УЗВ Профессионал!*\n\n";
    $message .= "Я {$botConfig['name']}, ваш помощник в управлении УЗВ фермой.\n\n";
    $message .= "*Доступные команды:*\n";
    $message .= "• /menu - Главное меню\n";
    $message .= "• /help - Помощь и поддержка\n";
    $message .= "• /bots - Список всех ботов УЗВ\n\n";
    $message .= "Выберите действие или используйте команду /menu";
    
    sendMessage($chatId, $message, $botConfig);
}

// Функция отправки главного меню
function sendMainMenu($chatId, $botConfig) {
    $keyboard = [
        'keyboard' => [
            [
                ['text' => '🧮 Калькуляторы'],
                ['text' => '📊 Журнал']
            ],
            [
                ['text' => '📚 База знаний'],
                ['text' => '🛒 Маркетплейс']
            ],
            [
                ['text' => '👥 Сообщество'],
                ['text' => 'ℹ️ О проекте']
            ],
            [
                ['text' => '🆘 Помощь']
            ]
        ],
        'resize_keyboard' => true,
        'one_time_keyboard' => false
    ];
    
    $message = "🏠 *Главное меню УЗВ Профессионал*\n\n";
    $message .= "Выберите раздел:\n\n";
    $message .= "• 🧮 *Калькуляторы* - расчеты для УЗВ\n";
    $message .= "• 📊 *Журнал* - учет параметров\n";
    $message .= "• 📚 *База знаний* - статьи и материалы\n";
    $message .= "• 🛒 *Маркетплейс* - оборудование и корма\n";
    $message .= "• 👥 *Сообщество* - общение с рыбоводами\n";
    $message .= "• ℹ️ *О проекте* - информация о платформе\n";
    $message .= "• 🆘 *Помощь* - поддержка и вопросы";
    
    sendMessage($chatId, $message, $botConfig, $keyboard);
}

// Функция отправки помощи
function sendHelp($chatId, $botConfig) {
    $message = "🆘 *Помощь по УЗВ Профессионал*\n\n";
    $message .= "Если у вас возникли вопросы:\n\n";
    $message .= "• Используйте команду /menu для навигации\n";
    $message .= "• Для расчетов выберите 'Калькуляторы'\n";
    $message .= "• Для учета параметров - 'Журнал'\n";
    $message .= "• Для обучения - 'База знаний'\n\n";
    $message .= "*Техническая поддержка:* @yaku08\n";
    $message .= "*Все боты УЗВ:* /bots";
    
    sendMessage($chatId, $message, $botConfig);
}

// Функция отправки информации о всех ботах
function sendBotsInfo($chatId, $botConfig) {
    global $bots;
    
    $message = "🤖 *Все боты платформы УЗВ Профессионал*\n\n";
    
    foreach ($bots as $type => $bot) {
        $message .= "• *{$bot['name']}*\n";
        $message .= "  Username: {$bot['username']}\n";
        $message .= "  Команда: /start\n\n";
    }
    
    $message .= "📌 *Как использовать:*\n";
    $message .= "1. Найдите нужного бота в Telegram\n";
    $message .= "2. Нажмите 'Старт'\n";
    $message .= "3. Используйте /menu для навигации\n\n";
    $message .= "🚀 *Разработано специально для рыбоводов УЗВ*";
    
    sendMessage($chatId, $message, $botConfig);
}

// Функция отправки сообщения
function sendMessage($chatId, $text, $botConfig, $replyMarkup = null) {
    $url = "https://api.telegram.org/bot{$botConfig['token']}/sendMessage";
    
    $data = [
        'chat_id' => $chatId,
        'text' => $text,
        'parse_mode' => 'Markdown'
    ];
    
    if ($replyMarkup) {
        $data['reply_markup'] = json_encode($replyMarkup);
    }
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ];
    
    $context = stream_context_create($options);
    @file_get_contents($url, false, $context);
}

// Функция показа информации о вебхуке
function showInfo() {
    echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Telegram Bot Webhook для УЗВ Профессионал</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: linear-gradient(135deg, #1a5f7a 0%, #2a9d8f 100%); color: white; }
        .container { max-width: 800px; margin: 0 auto; background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px); }
        h1 { text-align: center; margin-bottom: 30px; color: #2a9d8f; }
        .bot-card { background: rgba(255,255,255,0.15); padding: 20px; margin: 15px 0; border-radius: 10px; border-left: 5px solid #2a9d8f; }
        .status { display: inline-block; padding: 5px 10px; border-radius: 5px; margin: 10px 0; }
        .online { background: #28a745; color: white; }
        .button { background: #2a9d8f; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .button:hover { background: #1a5f7a; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🤖 Telegram Bot Webhook для УЗВ Профессионал</h1>
        
        <p>Этот скрипт обрабатывает сообщения от Telegram ботов платформы УЗВ Профессионал.</p>
        
        <h2>⚙️ Настроенные боты:</h2>
        
        <div class='bot-card'>
            <h3>🎣 Главный бот УЗВ</h3>
            <p><strong>Username:</strong> @uzv_pro_assistant_bot</p>
            <p><strong>Назначение:</strong> Навигация и помощь</p>
            <span class='status online'>🟢 Онлайн</span>
            <a href='https://t.me/uzv_pro_assistant_bot' class='button'>Открыть в Telegram</a>
        </div>
        
        <div class='bot-card'>
            <h3>🧮 Калькуляторы УЗВ</h3>
            <p><strong>Username:</strong> @uzv_calculators_bot</p>
            <p><strong>Назначение:</strong> Расчеты для УЗВ</p>
            <span class='status online'>🟢 Онлайн</span>
            <a href='https://t.me/uzv_calculators_bot' class='button'>Открыть в Telegram</a>
        </div>
        
        <div class='bot-card'>
            <h3>📊 Журнал учета УЗВ</h3>
            <p><strong>Username:</strong> @uzv_journal_bot</p>
            <p><strong>Назначение:</strong> Учет параметров</p>
            <span class='status online'>🟢 Онлайн</span>
            <a href='https://t.me/uzv_journal_bot' class='button'>Открыть в Telegram</a>
        </div>
        
        <div class='bot-card'>
            <h3>📚 База знаний УЗВ</h3>
            <p><strong>Username:</strong> @uzv_knowledge_bot</p>
            <p><strong>Назначение:</strong> Обучающие материалы</p>
            <span class='status online'>🟢 Онлайн</span>
            <a href='https://t.me/uzv_knowledge_bot' class='button'>Открыть в Telegram</a>
        </div>
        
        <h2>🔧 Техническая информация:</h2>
        <p><strong>Хостинг:</strong> GitHub Pages</p>
        <p><strong>Протокол:</strong> HTTPS (обязательно для Telegram)</p>
        <p><strong>Статус:</strong> Вебхук активен</p>
        
        <h2>🚀 Как проверить:</h2>
        <ol>
            <li>Откройте Telegram</li>
            <li>Найдите @uzv_pro_assistant_bot</li>
            <li>Нажмите 'Старт'</li>
            <li>Отправьте команду /start</li>
            <li>Бот должен ответить приветственным сообщением</li>
        </ol>
        
        <p style='text-align: center; margin-top: 30px;'>
            <strong>Разработано специально для рыбоводов УЗВ</strong><br>
            🎣 УЗВ Профессионал • 2026
        </p>
    </div>
</body>
</html>";
}

?>