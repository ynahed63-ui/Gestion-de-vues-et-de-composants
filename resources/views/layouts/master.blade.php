<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Title - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        @include("partials.navbar")
    </header>

    <div class="container h-[100vh] grid grid-flow-col">
        <div class="grid-cols-3" >
            @include("partials.sidebar")
        </div>
        <div class="grid-cols-9">
            @yield('content')
        </div>
    </div>


    @include("partials.footer")
</body>
</html>