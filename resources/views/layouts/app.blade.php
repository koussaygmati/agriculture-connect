<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Auth')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 80px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
        h1 { text-align: center; margin-bottom: 20px; color: #333; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;
        }
        button { width: 100%; padding: 10px; background: #007bff; color: #fff; border: none; border-radius: 5px; cursor: pointer;}
        button:hover { background: #0056b3; }
        a { text-decoration: none; color: #007bff; display: block; text-align: center; margin-top: 10px; }
        .error { color: red; font-size: 0.9em; }
        .success { color: green; font-size: 0.9em; text-align:center; margin-bottom:10px;}
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
