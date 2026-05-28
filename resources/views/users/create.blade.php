<h1>➕ Crear Usuario</h1>

<form method="POST" action="{{ route('users.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Nombre"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="password" name="password" placeholder="Password"><br><br>

    <select name="role">
        <option value="usuario">Usuario</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>