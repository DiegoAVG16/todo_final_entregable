<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tareas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5 bg-light">
    <div class="card shadow p-4">
        <h2>Mis Tareas</h2>
        <form action="{{ route('add') }}" method="POST" class="input-group mb-3">
            @csrf
            <input type="text" name="title" class="form-control" placeholder="Nueva tarea..." required>
            <button class="btn btn-primary">Añadir</button>
        </form>
        <ul class="list-group">
            @foreach($tasks as $task)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $task->title }}
                    <form action="{{ route('delete', $task->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Borrar</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>
