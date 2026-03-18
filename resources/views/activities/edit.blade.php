@extends('layout')

@section('content')
    <div class="container">
        <h2>Editar Actividad</h2>
        <form action="{{ route('activities.update', $activity) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="type" class="form-label">Tipo de Actividad</label>
                <input type="text" class="form-control" id="type" name="type" value="{{ $activity->type }}" required>
            </div>
            <div class="mb-3">
                <label for="grade" class="form-label">Calificación</label>
                <input type="number" step="0.01" class="form-control" id="grade" name="grade" value="{{ $activity->grade }}" required>
            </div>
            <div class="mb-3">
                <label for="activity_date" class="form-label">Fecha de Actividad</label>
                <input type="date" class="form-control" id="activity_date" name="activity_date" value="{{ $activity->activity_date }}" required>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notas</label>
                <textarea class="form-control" id="notes" name="notes" rows="3">{{ $activity->notes }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('subjects.show', $activity->subject_id) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection