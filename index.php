<?php
// Крок 1: Отримання даних з API
$url = 'http://lab.vntu.org/api-server/lab8.php';
$params = [
    'user' => 'student',
    'pass' => 'p@ssw0rd'
];

$requestUrl = $url . '?' . http_build_query($params);

// Отримуємо дані
$jsonData = file_get_contents($requestUrl);

if ($jsonData === FALSE) {
    die("Помилка: Не вдалося отримати дані з API");
}

// Крок 2: Декодуємо JSON
$data = json_decode($jsonData, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Помилка декодування JSON: " . json_last_error_msg());
}

// Крок 3: Об'єднуємо всі записи в один масив
$allPeople = [];

if (is_array($data)) {
    foreach ($data as $group) {
        if (is_array($group)) {
            foreach ($group as $person) {
                if (is_array($person) && isset($person['name'])) {
                    $allPeople[] = $person;
                }
            }
        }
    }
}

// Якщо не знайшли в багатовимірному масиві, перевіряємо інші варіанти
if (empty($allPeople) && isset($data[0]) && is_array($data[0])) {
    $allPeople = $data[0];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список персонажів - Завдання з API</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2.5em;
            background: linear-gradient(90deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 5px solid #667eea;
        }
        
        .stats {
            display: flex;
            justify-content: space-around;
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        
        .stat-item {
            flex: 1;
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            display: block;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 30px 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        thead {
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        th {
            color: white;
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            border: none;
        }
        
        tbody tr {
            transition: all 0.3s ease;
        }
        
        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        tbody tr:nth-child(odd) {
            background: white;
        }
        
        tbody tr:hover {
            background: #e3f2fd;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            color: #555;
        }
        
        .affiliation-alliance {
            background: #e3f2fd;
            color: #1976d2;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .affiliation-empire {
            background: #ffebee;
            color: #d32f2f;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .rank-admiral {
            background: #e8f5e9;
            color: #388e3c;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .rank-lieutenant {
            background: #fff3e0;
            color: #f57c00;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .debug-panel {
            background: #272822;
            color: #f8f8f2;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            display: none;
        }
        
        .debug-toggle {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 0;
        }
        
        .debug-toggle:hover {
            background: #5a6268;
        }
        
        .api-url {
            background: #f1f3f4;
            padding: 12px;
            border-radius: 8px;
            font-family: monospace;
            word-break: break-all;
            margin: 15px 0;
            border: 1px solid #ddd;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 0.9em;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            table {
                font-size: 0.9em;
            }
            
            th, td {
                padding: 10px 8px;
            }
            
            .stats {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎖️ Список персонажів з API</h1>
        <div class="subtitle">Дані отримані з використанням file_get_contents() та json_decode()</div>
        
        <div class="info-card">
            <h3>📡 Інформація про API:</h3>
            <div class="api-url">
                <strong>URL запиту:</strong><br>
                <?php echo htmlspecialchars($requestUrl); ?>
            </div>
            <p><strong>Методи:</strong> file_get_contents(), json_decode(), http_build_query()</p>
        </div>
        
        <?php if (empty($allPeople)): ?>
            <div style="background: #ffebee; color: #c62828; padding: 20px; border-radius: 10px; text-align: center;">
                <h3>⚠️ Дані не знайдено</h3>
                <p>Структура отриманих даних:</p>
                <pre style="background: white; padding: 15px; border-radius: 5px; overflow: auto;"><?php print_r($data); ?></pre>
            </div>
        <?php else: ?>
            <div class="stats">
                <div class="stat-item">
                    <span class="stat-number"><?php echo count($allPeople); ?></span>
                    <span class="stat-label">всього персонажів</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo date('H:i:s'); ?></span>
                    <span class="stat-label">час отримання</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">✅</span>
                    <span class="stat-label">успішно</span>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ім'я</th>
                        <th>Приналежність</th>
                        <th>Звання</th>
                        <th>Місцезнаходження</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allPeople as $index => $person): ?>
                        <tr>
                            <td><strong><?php echo $index + 1; ?></strong></td>
                            <td>
                                <strong><?php echo htmlspecialchars($person['name'] ?? 'Невідомо'); ?></strong>
                            </td>
                            <td>
                                <?php
                                $affiliation = $person['affiliation'] ?? '';
                                $affiliationClass = strpos(strtolower($affiliation), 'empire') !== false 
                                    ? 'affiliation-empire' 
                                    : 'affiliation-alliance';
                                ?>
                                <span class="<?php echo $affiliationClass; ?>">
                                    <?php echo htmlspecialchars(ucfirst($affiliation)); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                $rank = $person['rank'] ?? '';
                                $rankClass = 'rank-' . str_replace(' ', '-', strtolower($rank));
                                ?>
                                <span class="<?php echo $rankClass; ?>">
                                    <?php echo htmlspecialchars(ucfirst($rank)); ?>
                                </span>
                            </td>
                            <td>
                                📍 <?php echo htmlspecialchars($person['location'] ?? 'Невідомо'); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <button class="debug-toggle" onclick="toggleDebug()">🔍 Показати/Приховати відлагоджувальну інформацію</button>
            
            <div id="debugPanel" class="debug-panel">
                <h3>Відлагоджувальна інформація:</h3>
                
                <h4>Сирі дані JSON:</h4>
                <pre><?php echo htmlspecialchars($jsonData); ?></pre>
                
                <h4>Структура PHP масиву:</h4>
                <pre><?php print_r($data); ?></pre>
                
                <h4>Об'єднаний масив персонажів:</h4>
                <pre><?php print_r($allPeople); ?></pre>
            </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>Завдання виконано з використанням: file_get_contents() / json_decode() / http_build_query()</p>
            <p>© <?php echo date('Y'); ?> | Кількість записів: <?php echo count($allPeople); ?></p>
        </div>
    </div>
    
    <script>
        function toggleDebug() {
            const panel = document.getElementById('debugPanel');
            const button = document.querySelector('.debug-toggle');
            
            if (panel.style.display === 'block') {
                panel.style.display = 'none';
                button.textContent = '🔍 Показати відлагоджувальну інформацію';
            } else {
                panel.style.display = 'block';
                button.textContent = '🔍 Приховати відлагоджувальну інформацію';
            }
        }
    </script>
</body>
</html>