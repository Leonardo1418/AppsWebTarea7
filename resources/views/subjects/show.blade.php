@extends('layout')

@section('content')
    <div class="container">
        <h2>{{ $subject->name }}</h2>
        <a href="{{ route('activities.create', $subject) }}" class="btn btn-primary mb-3">+ Nueva Actividad</a>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary mb-3">Volver a Materias</a>

        <div class="row">
            @forelse($activities as $activity)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $activity->type }}</h5>
                            <p class="card-text">Calificación: {{ $activity->grade }}</p>
                            <p class="card-text">Fecha: {{ $activity->activity_date }}</p>
                            <p class="card-text">Notas: {{ $activity->notes }}</p>
                            <a href="{{ route('activities.edit', $activity) }}" class="btn btn-warning">Editar</a>
                            <form action="{{ route('activities.destroy', $activity) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">No hay actividades registradas para esta materia.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection