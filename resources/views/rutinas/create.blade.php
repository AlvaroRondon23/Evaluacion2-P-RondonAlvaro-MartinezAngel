<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gimnasio - Nueva Rutina</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Registrar Nueva Rutina</h4>
                </div>
                <div class="card-body">
                    
                    <form action="{{ route('rutinas.store') }}" method="POST">
                        @csrf <div class="mb-3">
                            <label class="form-label">Seleccionar Instructor</label>
                            <select name="instructor_id" class="form-select" required>
                                <option value="">Seleccione uno...</option>
                                @foreach($instructores as $ins)
                                    <option value="{{ $ins->id }}">{{ $ins->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre de la Rutina</label>
                            <input type="text" name="nombre_rutina" value="{{ old('nombre_rutina') }}" class="form-control" placeholder="Ej: Cardio Intenso" required>
                            @error('nombre_rutina')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Días por semana</label>
                            <input type="number" name="dias_semana" value="{{ old('dias_semana') }}" class="form-control" placeholder="1-7" min="1" max="7" required>
                            @error('dias_semana')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Objetivo</label>
                            <input type="text" name="objetivo" value="{{ old('objetivo') }}" class="form-control" placeholder="Ej: Pérdida de peso" required>
                            @error('objetivo')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Guardar Rutina</button>
                            <a href="{{ route('rutinas.index') }}" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>

                    @if ($errors->any())
                        <div class="alert alert-danger mt-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

</body>
</html>