<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="{{asset('css/lec06.css')}}">
    <title>{{$title}}</title>
</head>
<body>
    <header id="app-cmp-main-header">
        <nav>
            <ul class="app-cmp-links">
                <li>
                    <a href="{{route('products.list')}}">Product</a>
                </li>
            </ul>
        </nav>
    </header>
    <main id="app-cmp-main-content">
        <header>
            <h1>{{$title}}</h1>
            @yield('header')
        </header>
            @yield('content')
    </main>
    <footer id="app-cmp-main-footer">
        &#xA9; Copyright Ratchanon's Database.
    </footer>
</body>
</html>