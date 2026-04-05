<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <style>
        body {
            background-color: rgb(121, 121, 121)
        }
    </style>
    @if ($mensagem = Session::get('success'))
        <p>{{ $mensagem }}</p>
    @endif

    <header>
        <h1>Home</h1>
        <p>Welcome, {{ $user->name }}</p>
        <a href="{{ route('logout') }}">Logout</a>
    </header>
    <a href="{{ route('show.Profile') }}">Profile</a>
    @foreach ($allUsers as $user)
        <p>{{ $user->name }}</p>
        <p>{{ $user->email }}</p>
        <p>{{ $user->password }}</p>

    @endforeach
</body>
</html>