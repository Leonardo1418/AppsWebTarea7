<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index() {
    $subjects = \App\Models\Subject::all();
    return view('subjects.index', compact('subjects'));
    }

    public function create() {
        return view('subjects.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        \App\Models\Subject::create($request->only('name'));

        return redirect()->route('subjects.index');
    }

    public function show(\App\Models\Subject $subject) {
        $activities = $subject->activities;
        return view('subjects.show', compact('subject', 'activities'));
    }
}
