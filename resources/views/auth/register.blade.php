<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Register</h1>
    @csrf
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    <form>
        <lable for="first_name">first_name<label>
        <input id="first_name" type="first_name" name="first_name" required>
        <lable for="last_name">last_name<label>
        <input id="last_name" type="laste_name" name="last_name" required>
        <lable for="email">email<label>
        <input id="email" type="email" name="email" required>
        <lable for="password">password<label>
        <input id="password" type="password" name="password" required>
    </form>
    <p>
        <button>submit</button>
    </p>
</body>
</html>