<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<nav>
    <h1 class="text-4xl bg-blue-400">TIIIIITEL</h1>
    <a href="/">Home</a>
    <a href="/contact">Contact</a>
</nav>
<main>
    {{ $slot }}
</main>

<footer>
    copywright blabla
</footer>

</body>
</html>
