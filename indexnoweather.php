<?php

// absolutely PROFESSIONAL xX_27YetAnotherFRAme27_Xx photoframe
// gen by gemini by the way
  
// 1. getting all pics from "i" folder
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

// trans mass php to js
$imagesJson = json_encode($images);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>xX_27YetAnotherFRAme27_Xx</title>
    <style>
        /* html ig */
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: #000000;
            color: #ffffff;
            font-family: system-ui, Arial, Helvetica, sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* photoframe container */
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
            background-size: cover; /* no more l3tt3rb0x1ng */
            opacity: 0;
            filter: alpha(opacity=0); /* compatbility with ie8 2 ie10 */
            -webkit-transition: opacity 1.5s ease-in-out;
            -moz-transition: opacity 1.5s ease-in-out;
            -o-transition: opacity 1.5s ease-in-out;
            transition: opacity 1.5s ease-in-out;
        }

        .photo.active {
            opacity: 1;
            filter: alpha(opacity=100);
        }

        /* darkener */
        .overlay-gradient {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 180px;
            z-index: 2;
            /* fallback for old ies */
            background: -webkit-linear-gradient(bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            background: -moz-linear-gradient(bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            background: -o-linear-gradient(bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
            background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 100%);
        }

        /* interface elements */
        .widget {
            position: absolute;
            bottom: 25px;
            z-index: 3;
            color: #ffffff;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.9);
        }

        /* obv not cl0ck */
        #clock-widget {
            left: 35px;
        }

        #clock {
            font-size: 80px;

            line-height: 1;
            letter-spacing: -1px;
        }

        #date {
            font-size: 22px;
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

    <script type="text/javascript">
        // var imgs from php
        var images = <?php echo $imagesJson; ?>;
        
        // openmeteo weather location settings
        var LAT = 55.7558; // lat (moscow)
        var LON = 37.6173; // lon (moscow)
        
        // update interval ig
        var SLIDESHOW_INTERVAL = 10000; // 10 secs
        var WEATHER_INTERVAL = 1800000; // 30 mins

        // ----------------------------------------------------
        // 1. slidesh0w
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

            // back img preload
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
        // 2. date and time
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
        // init
        // ----------------------------------------------------
        window.onload = function() {
            initSlideshow();
            
            updateClock();
            setInterval(updateClock, 1000);

            updateWeather();
            setInterval(updateWeather, WEATHER_INTERVAL);
        };

        // ----------------------------------------------------
        // made 4 surfuck rt without l0v3
        // ----------------------------------------------------
    </script>
</body>
</html>
