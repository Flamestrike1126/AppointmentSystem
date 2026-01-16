<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <nav style="background-color:#333; color:#fff; padding:10px;">
        <h2>Admin Panel</h2>
        <a href="{{ route('admin.dashboard') }}" style="color:white; margin-right:15px;">Dashboard</a>
        <a href="{{ route('logout') }}" style="color:white;">Logout</a>
    </nav>

    <div class="container" style="margin: 30px;">
        @yield('content')
    </div>
</body>
</html>
