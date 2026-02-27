<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gimnasio - Lista de Rutinas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Rutinas Registradas</h2>
        <a href="{{ route('rutinas.create') }}" class="btn btn-primary">Nueva Rutina</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Nombre de Rutina</th>
                <th>Días</th>
                <th>Objetivo</th>
                <th>Instructor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rutinas as $rutina)
                <tr>
                    <td>{{ $rutina->nombre_rutina }}</td>
                    <td>{{ $rutina->dias_semana }}</td>
                    <td>{{ $rutina->objetivo }}</td>
                    <td>{{ $rutina->instructor->nombre }}</td>
                    <td>
                        <a href="{{ route('rutinas.edit', $rutina->id) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('rutinas.destroy', $rutina->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar esta rutina?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay rutinas guardadas todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>