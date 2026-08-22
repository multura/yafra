<?php
  
// gen by gemini by the way
  
// 1. Получаем список всех изображений из папки 'i'
$dir = 'i/';
$allowedExtensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');
$images = array();

if (is_dir($dir)) {
    if ($handle = opendir($dir)) {
        while (($file = readdir($handle)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExtensions)) {
                    $images[] = $dir . $file;
                }
            }
        }
        closedir($handle);
    }
}

// Преобразуем массив PHP в JSON для JavaScript
$imagesJson = json_encode($images);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Photo Frame</title>
    <style>
        /* Базовые сбросы и стили для старых браузеров */
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: #000000;
            color: #ffffff;
            font-family: Arial, Helvetica, sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Контейнеры фоторамки */
        #photo-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .photo {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover; /* Заполняет весь экран без черных полос */
            opacity: 0;
            filter: alpha(opacity=0); /* Совместимость с IE8-10 */
            -webkit-transition: opacity 1.5s ease-in-out;
            -moz-transition: opacity 1.5s ease-in-out;
            -o-transition: opacity 1.5s ease-in-out;
            transition: opacity 1.5s ease-in-out;
        }

        .photo.active {
            opacity: 1;
            filter: alpha(opacity=100);
        }

        /* Затемнение снизу для лучшей читаемости текста */
        .overlay-gradient {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 180px;
            z-index: 2;
            /* Фолбэк для IE10/старых браузеров */
            background: -webkit-linear-gradient(bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            background: -moz-linear-gradient(bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            background: -o-linear-gradient(bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
        }

        /* Элементы интерфейса */
        .widget {
            position: absolute;
            bottom: 25px;
            z-index: 3;
            color: #ffffff;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.9);
        }

        /* Часы (левый нижний угол) */
        #clock-widget {
            left: 35px;
        }

        #clock {
            font-size: 80px;
            font-weight: bold;
            line-height: 1;
            letter-spacing: -1px;
        }

        #date {
            font-size: 22px;
            margin-top: 5px;
            color: #dddddd;
        }

        /* Погода (правый нижний угол) */
        #weather-widget {
            right: 35px;
            text-align: right;
        }

        #weather-temp {
            font-size: 70px;
            font-weight: bold;
            line-height: 1;
        }

        #weather-desc {
            font-size: 20px;
            margin-top: 5px;
            color: #dddddd;
        }

        #no-photos {
            position: absolute;
            top: 50%;
            left: 50%;
            margin-top: -20px;
            margin-left: -150px;
            width: 300px;
            text-align: center;
            font-size: 20px;
            z-index: 1;
            color: #888888;
        }
    </style>
</head>
<body>

    <div id="photo-container">
        <div id="photo-a" class="photo"></div>
        <div id="photo-b" class="photo"></div>
    </div>

    <div id="no-photos" style="display: none;">Изображения отсутствуют</div>

    <div class="overlay-gradient"></div>

    <div id="clock-widget" class="widget">
        <div id="clock">00:00</div>
        <div id="date">--.--.----</div>
    </div>

    <div id="weather-widget" class="widget">
        <div id="weather-temp">--°C</div>
        <div id="weather-desc">Загрузка...</div>
    </div>

    <script type="text/javascript">
        // Данные изображений из PHP
        var images = <?php echo $imagesJson; ?>;
        
        // Настройки погоды (Open-Meteo: бесплатный Open Source API без ключей)
        var LAT = 55.7558; // Широта (по умолчанию Москва)
        var LON = 37.6173; // Долгота
        
        // Интервалы обновления (в мс)
        var SLIDESHOW_INTERVAL = 10000; // 10 секунд на фото
        var WEATHER_INTERVAL = 1800000; // Погода обновляется раз в 30 минут

        // ----------------------------------------------------
        // 1. Слайдшоу
        // ----------------------------------------------------
        var currentIndex = 0;
        var activeLayer = 'a';

        function initSlideshow() {
            if (!images || images.length === 0) {
                document.getElementById('no-photos').style.display = 'block';
                return;
            }
            
            showNextImage();
            if (images.length > 1) {
                setInterval(showNextImage, SLIDESHOW_INTERVAL);
            }
        }

        function showNextImage() {
            var imgPath = images[currentIndex];
            var currentLayerEl = document.getElementById('photo-' + activeLayer);
            var nextLayer = (activeLayer === 'a') ? 'b' : 'a';
            var nextLayerEl = document.getElementById('photo-' + nextLayer);

            // Предзагрузка фонового изображения
            var img = new Image();
            img.onload = function() {
                nextLayerEl.style.backgroundImage = 'url("' + imgPath + '")';
                nextLayerEl.className = 'photo active';
                currentLayerEl.className = 'photo';
                activeLayer = nextLayer;
            };
            img.src = imgPath;

            currentIndex = (currentIndex + 1) % images.length;
        }

        // ----------------------------------------------------
        // 2. Часы и Дата
        // ----------------------------------------------------
        function updateClock() {
            var now = new Date();
            
            var hours = now.getHours();
            var minutes = now.getMinutes();
            if (hours < 10) hours = '0' + hours;
            if (minutes < 10) minutes = '0' + minutes;
            
            var day = now.getDate();
            var month = now.getMonth() + 1;
            var year = now.getFullYear();
            if (day < 10) day = '0' + day;
            if (month < 10) month = '0' + month;

            var daysOfWeek = ['Воскресенье', 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота'];
            var dayName = daysOfWeek[now.getDay()];

            document.getElementById('clock').innerHTML = hours + ':' + minutes;
            document.getElementById('date').innerHTML = dayName + ', ' + day + '.' + month + '.' + year;
        }

        // ----------------------------------------------------
        // 3. Погода через Open-Meteo (Open Source API)
        // ----------------------------------------------------
        // Перевод кодов WMO погоды
        function getWeatherDescription(code) {
            var weatherCodes = {
                0: 'Ясно',
                1: 'Преимущественно ясно', 2: 'Переменная облачность', 3: 'Пасмурно',
                45: 'Туман', 48: 'Изморозь',
                51: 'Морось', 53: 'Умеренная морось', 55: 'Плотная морось',
                61: 'Небольшой дождь', 63: 'Умеренный дождь', 65: 'Сильный дождь',
                71: 'Небольшой снег', 73: 'Умеренный снег', 75: 'Сильный снег',
                77: 'Снежные зерна',
                80: 'Ливень', 81: 'Умеренный ливень', 82: 'Сильный ливень',
                85: 'Снегопад', 86: 'Сильный снегопад',
                95: 'Гроза', 96: 'Гроза с градом', 99: 'Сильная гроза с градом'
            };
            return weatherCodes[code] || 'Погода';
        }

        function updateWeather() {
            // Использование XMLHttpRequest (XHR) для гарантированной работы в IE10
            var xhr = new XMLHttpRequest();
            var url = 'https://api.open-meteo.com/v1/forecast?latitude=' + LAT + '&longitude=' + LON + '&current_weather=true';

            xhr.open('GET', url, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            var data = JSON.parse(xhr.responseText);
                            if (data && data.current_weather) {
                                var temp = Math.round(data.current_weather.temperature);
                                var code = data.current_weather.weathercode;
                                
                                document.getElementById('weather-temp').innerHTML = (temp > 0 ? '+' : '') + temp + '°C';
                                document.getElementById('weather-desc').innerHTML = getWeatherDescription(code);
                            }
                        } catch (e) {
                            document.getElementById('weather-desc').innerHTML = 'Ошибка данных';
                        }
                    } else {
                        document.getElementById('weather-desc').innerHTML = 'Нет связи';
                    }
                }
            };
            xhr.send();
        }

        // ----------------------------------------------------
        // Инициализация
        // ----------------------------------------------------
        window.onload = function() {
            initSlideshow();
            
            updateClock();
            setInterval(updateClock, 1000);

            updateWeather();
            setInterval(updateWeather, WEATHER_INTERVAL);
        };
    </script>
</body>
</html>
