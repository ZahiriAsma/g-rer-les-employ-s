<?php


namespace App\Http\Controllers; 

use App\Models\Employe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; 

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::all();
        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        return view('employes.create');
    }

    public function store(Request $request)
    {
        Employe::create($request->all());
        return redirect()->route('employes.index');
    }

    public function edit(Employe $employe)
    {
        return view('employes.edit', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        $employe->update($request->all());
        return redirect()->route('employes.index');
    }

    public function destroy(Employe $employe)
    {
        $employe->delete();
        return redirect()->route('employes.index');
    }
}

