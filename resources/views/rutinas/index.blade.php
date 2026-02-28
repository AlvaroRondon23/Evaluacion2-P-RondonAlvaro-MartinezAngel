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

                        <form id="delete-form" action="{{ route('rutinas.destroy', $rutina->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-url="{{ route('rutinas.destroy', $rutina->id) }}" data-nombre="{{ $rutina->nombre_rutina }}" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">Eliminar</button>
                        
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No hay rutinas guardadas todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar eliminacion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmDeleteText">¿Borrar esta rutina?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Si, borrar</button>
                </div>
            </div>
        </div>
    </div>

    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const deleteForm = document.getElementById('delete-form');
            const modalEl = document.getElementById('confirmDeleteModal');
            const confirmText = document.getElementById('confirmDeleteText');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const bsModal = new bootstrap.Modal(modalEl);

            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function(){
                    const url = this.dataset.url;
                    const nombre = this.dataset.nombre || 'esta rutina';

                    deleteForm.action = url;
                    confirmText.textContent = '¿Borrar "' + nombre + '"? Esta accion no se puede deshacer.';
                    bsModal.show();
                    
                });
            });

            confirmBtn.addEventListener('click', function(){
                deleteForm.submit();
            });
        });
    </script>
</body>
</html>