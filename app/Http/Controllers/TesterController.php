<?php

namespace App\Http\Controllers;

use App\Models\Tester;
use Illuminate\Http\Request;

class TesterController extends Controller
{
    public function index()
    {
        $testers = Tester::latest()->get();
        return view('testers.index', compact('testers'));
    }

    public function create()
    {
        return view('testers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:testers,email',
            'department' => 'nullable',
        ]);

        Tester::create($request->all());

        return redirect()->route('testers')->with('success', 'Tester added successfully.');
    }

    
    public function edit($id)
    {
        $tester = Tester::findOrFail($id);
        return view('testers.edit', compact('tester'));
    }

    
    public function update(Request $request, $id)
    {
        $tester = Tester::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:testers,email,' . $tester->id,
            'department' => 'nullable',
        ]);

        $tester->update($request->all());

        return redirect()->route('testers')->with('success', 'Tester updated successfully.');
    }

    
    public function destroy($id)
    {
        $tester = Tester::findOrFail($id);
        $tester->delete();

        return redirect()->route('testers')->with('success', 'Tester deleted successfully.');
    }
}
