<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        .success { color: green; margin-bottom: 15px; }
        .error { color: red; margin-bottom: 15px; }
        a { margin-right: 5px; }
    </style>
</head>
<body>
<nav>
    <a href="{{ route('organizers.index') }}">Organizers</a> |
    <a href="{{ route('events.index') }}">Events</a>
</nav>
@if(session('success'))
    <div style="background-color: #d4edda; padding: 10px; margin-bottom: 10px;">
        {{ session('success') }}
    </div>
@endif
{{--@if(session('success'))--}}
{{--    <div class="success">{{ session('success') }}</div>--}}
{{--@endif--}}

@yield('content')
</body>
</html>
