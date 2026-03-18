@extends('layout')

@section('content')
    <div class="container">
        <h2>Crear Nueva Materia</h2>
        <form action="{{ route('subjects.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nombre de la Materia</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection