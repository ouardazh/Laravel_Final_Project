
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Owner Dashboard | BackHome</title>
    <script>
    window.ownerData = @json(auth()->user()->only('name', 'email'));
    </script>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/owner.jsx'])
</head>
<body class="bg-gray-50">
    <div id="root"></div>
</body>
</html>
