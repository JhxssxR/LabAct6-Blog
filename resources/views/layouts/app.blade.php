<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Antukan Blog</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1e3c72, #9b59b6);
            color: #fff;
            min-height: 100vh;
            padding: 40px;
        }

        h1, h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        a, button {
            background-color: #ffffff;
            color: #1e3c72;
            padding: 10px 15px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        a:hover, button:hover {
            background-color: #9b59b6;
            color: #fff;
        }

        .post-card {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 20px;
            margin: 20px auto;
            border-radius: 10px;
            max-width: 600px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        form {
            display: block;
            margin-top: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            border-radius: 5px;
            border: none;
            font-size: 16px;
            background-color: rgba(255, 255, 255, 0.9);
            color: #1e3c72;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .form-title {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
