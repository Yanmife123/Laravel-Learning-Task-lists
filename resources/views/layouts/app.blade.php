<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>laravel 10 Tasks App</title>
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    @yield('styles')
</head>

<body class="container mx-auto mt-10 mb-10 max-w-lg">
    <h1>@yield('title')</h1>
    <div>
        @if (session()->has('success'))
        <div>{{session('success')}}</div>
        @endif
        @yield('content')
    </div>
</body>

</html>