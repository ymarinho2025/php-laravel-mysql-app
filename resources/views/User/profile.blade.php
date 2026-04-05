<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    
    <form action="{{ route('store.Profile', ['id' => $user->id]) }}" method="POST">
        @csrf
        @method("PUT")
        <input type="text" name="name" id="name" placeholder="Name">
        <input type="text" name="email" id="email" placeholder="Email">
        <input type="password" name="password" id="password" placeholder="Password">
        <button type="submit">Update Profile</button>
    </form>

    <form action="{{ route('delete.User', ['id' => $user->id]) }}" method="POST">
        @csrf
        @method("DELETE")
        <button type="submit">Delete Profile</button>
    </form>
</body>
</html>