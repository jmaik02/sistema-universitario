<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Sistema Universitario</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f4f7;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #1f3c88;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            margin: auto;
            box-shadow: 0px 0px 10px #ccc;
        }

        button {
            background: #1f3c88;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🎓 Sistema Universitario</h1>
</div>

<div class="container">

    <div class="card">
        <h2>👤 Perfil del Estudiante</h2>

        <p><b>Nombre:</b> {{ auth()->user()->name }}</p>
        <p><b>Email:</b> {{ auth()->user()->email }}</p>
        <p><b>Rol:</b> {{ auth()->user()->role }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button>Cerrar sesión</button>
        </form>
    </div>

</div>

</body>
</html>