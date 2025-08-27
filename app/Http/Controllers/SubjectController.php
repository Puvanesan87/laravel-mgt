<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $subjects=Subject::all();
        return view('subject.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('subject.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name'=>'required|string|max:255',
           
              'grade'=>'required|string|max:255',
               'medium'=>'required|string|max:255',

        ]);
             Subject::create($request->all());
           

        return redirect()->route('subject.index')->with('success', 'subject successfully added database');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $subject=Subject::find($id);
        return view('subject.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
          $subject=Subject::find($id);
        return view('subject.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validated=$request->validate([
            'name'=>'required|string|max:255',
           
              'grade'=>'required|string|max:255',
               'medium'=>'required|string|max:255',

        ]);
           

             $validated->update();

        return redirect()->route('subject.index', $subject->id)->with('success', 'subject successfully update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $subject=Subject::find($id);

         $subject->delete();

         return redirect()->route('subject.index', $subject->id)->with('success', 'subject successfully delete');
    }
}
