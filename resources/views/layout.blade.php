<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
	<title>Document</title>
</head>
<body>
    <header class="container d-flex gap-2 nav">
        <a class="nav-link" href="/">на главную</a>
        @auth
            <a class="nav-link" href="/add_post">создать пост</a>
            <a class="nav-link" class="nav-link" href="/logout">выход</a>
            <p class="nav-link">{{ Auth::user()->name }}</p>
        @endauth
        @guest
            <a class="nav-link" href="/reg">регистрация</a>
            <a class="nav-link" href="/auth">вход</a>
        @endguest
    </header>
    <main class="container">
        @yield('content')
    </main>
</body>
</html>
