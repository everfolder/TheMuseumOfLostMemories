<?php

namespace App\Http\Controllers;

use App\Models\Artifact;
use Illuminate\Http\Request;

class ArtifactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
            'mood' => 'required',
            'date' => 'nullable|date:before_or_equal:today',
            'sound_path' => 'nullable|file|mines:mp3',
        ]);
        $artifact = new Artifact();
        $artifact->title = $request->title;
        $artifact->date = $request->date;
        $path = $request->file('sound_path')->store('sounds');
        $artifact->sound_path = $path;
        $artifact->mood = $request->mood;
        $artifact->category = $request->category;

        $artifact->save();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Artifact $artifact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Artifact $artifact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Artifact $artifact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Artifact $artifact)
    {
        //
    }
}
