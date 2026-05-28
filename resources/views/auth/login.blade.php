<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistema Universitario</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;

            background: url("https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80")
            no-repeat center center fixed;

            background-size: cover;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .login-box {
            position: relative;
            width: 360px;
            margin: 10% auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 0px 15px black;
        }

        h2 {
            margin-bottom: 10px;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 95%;
            padding: 10px;
            background: #1f3c88;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #162a5c;
        }

        .title {
            color: #1f3c88;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<div class="login-box">
    <h2 class="title">🎓 Sistema Universitario</h2>
    <p>Inicio de sesión</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>