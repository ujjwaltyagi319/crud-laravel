<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ujjwaltyagi;

class UjjwaltyagiController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
{
    $this->middleware('auth');
}
    public function index()
    {
        
        $data = Ujjwaltyagi::all();
        return view('ujjwaltyagi.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ujjwaltyagi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
       {


       
         $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:ujjwaltyagi',
            'mobile'=>'required|numeric',
        ]);

        Ujjwaltyagi::create($request->all());
        return redirect()->route('ujjwaltyagi.index')->with('success', 'Record Added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    $record = Ujjwaltyagi::findOrFail($id);
    return view('ujjwaltyagi.show', compact('record'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
        $record = Ujjwaltyagi::findOrFail($id);
        return view('ujjwaltyagi.edit', compact('record'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
      $record = Ujjwaltyagi::findOrFail($id);
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:ujjwaltyagi,email,' . $id,
            'mobile'=>'required|numeric',
        ]);


        $record->update($request->all());
        return redirect()->route('ujjwaltyagi.index')->with('success', 'Record Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        $record = Ujjwaltyagi::findOrFail($id);
        $record->delete();
        return redirect()->route('ujjwaltyagi.index')->with('success', 'Record Deleted!');
    }
}
