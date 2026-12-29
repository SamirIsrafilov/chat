<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Ping</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <h3>Gələn mesajlar:</h3>
    <ul id="log"></ul>

    <script type="module">
        window.Echo.channel('ping').listen('PingEvent', (e) => {
            const li = document.createElement('li');
            li.textContent = e.text;          // textContent: XSS-dən təhlükəsizdir
            document.getElementById('log').appendChild(li);
        });
    </script>
</body>
</html>