<h1>✏️ Editar Usuario</h1>

<form method="POST" action="{{ route('users.update', $user) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $user->name }}"><br><br>
    <input type="email" name="email" value="{{ $user->email }}"><br><br>

    <select name="role">
        <option value="usuario" {{ $user->role == 'usuario' ? 'selected' : '' }}>Usuario</option>
        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
    </select><br><br>

    <button type="submit">Actualizar</button>
</form>