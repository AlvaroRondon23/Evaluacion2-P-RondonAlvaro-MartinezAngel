<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Rutina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark"><h4>Editar Rutina</h4></div>
                <div class="card-body">
                    <form action="{{ route('rutinas.update', $rutina->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="mb-3">
                            <label>Instructor</label>
                            <select name="instructor_id" class="form-select" required>
                                @foreach($instructores as $ins)
                                    <option value="{{ $ins->id }}" {{ $ins->id == $rutina->instructor_id ? 'selected' : '' }}>
                                        {{ $ins->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Nombre de la Rutina</label>
                            <input type="text" name="nombre_rutina" value="{{ $rutina->nombre_rutina }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Días por semana</label>
                            <input type="number" name="dias_semana" value="{{ $rutina->dias_semana }}" class="form-control" min="1" max="7" required>
                        </div>

                        <div class="mb-3">
                            <label>Objetivo</label>
                            <input type="text" name="objetivo" value="{{ $rutina->objetivo }}" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
                        <a href="{{ route('rutinas.index') }}" class="btn btn-secondary">Volver</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>