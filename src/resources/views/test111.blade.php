<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/test.css') }}">
</head>

<body>
    <header class="header">
        <nav>
            <div>logo</div>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>TEST111</h1>
        <a href="/">リンク </a>
        <div>{{ $content }}</div>
    </main>
    <footer class="footer">
        <p>Copyright 2025</p>
    </footer>
</body>

</html>