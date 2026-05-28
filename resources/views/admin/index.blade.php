<!DOCTYPE html>
<html>
<head>
    <title>Admin - Sistema Universitario</title>

    <style>
        body {
            font-family: Arial;
            background: #eef1f5;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .container {
            padding: 20px;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        button {
            background: red;
            color: white;
            border: none;
            padding: 5px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>👨‍🏫 Panel Administrativo Universitario</h1>
</div>

<div class="container">

    <a href="{{ route('users.create') }}">➕ Crear usuario</a>

    <br><br>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        @foreach($usuarios as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <a href="{{ route('users.edit', $user->id) }}">Editar</a>

                <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button>Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>