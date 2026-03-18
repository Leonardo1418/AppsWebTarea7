@extends('layout')

@section('content')
    <div class="container">
        <h2>Crear Nueva Actividad para {{ $subject->name }}</h2>
        <form action="{{ route('activities.store', $subject) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="type" class="form-label">Tipo de Actividad</label>
                <input type="text" class="form-control" id="type" name="type" required>
            </div>
            <div class="mb-3">
                <label for="grade" class="form-label">Calificación</label>
                <input type="number" step="0.01" class="form-control" id="grade" name="grade" required>
            </div>
            <div class="mb-3">
                <label for="activity_date" class="form-label">Fecha de Actividad</label>
                <input type="date" class="form-control" id="activity_date" name="activity_date" required>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Notas</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('subjects.show', $subject) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection