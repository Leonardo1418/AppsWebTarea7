<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function create(\App\Models\Subject $subject) {
    return view('activities.create', compact('subject'));
}

public function store(\Illuminate\Http\Request $request, \App\Models\Subject $subject) {
    $request->validate([
        'type' => 'required',
        'grade' => 'required|numeric',
        'activity_date' => 'required|date',
    ]);

    // Creamos la actividad ligada a la materia automáticamente
    $subject->activities()->create($request->all());

    return redirect()->route('subjects.show', $subject->id);
}

    public function edit(\App\Models\Grade $activity) {
        return view('activities.edit', compact('activity'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Grade $activity) {
        $request->validate([
            'type' => 'required',
            'grade' => 'required|numeric',
            'activity_date' => 'required|date',
        ]);

        $activity->update($request->all());

        return redirect()->route('subjects.show', $activity->subject_id);
    }
}
