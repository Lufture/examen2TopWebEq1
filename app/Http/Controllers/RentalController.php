<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        return view('rentals.index', [
            'rentals' => []
        ]);
    }

    public function myRentals()
    {
        return view('rentals.my', [
            'rentals' => []
        ]);
    }

    public function catalog()
    {
        return view('rentals.catalog', [
            'films' => []
        ]);
    }

    public function create()
    {
        return view('rentals.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('rentals.index')
            ->with('success', 'Funcionalidad en desarrollo');
    }

    public function show($id)
    {
        return view('rentals.show', ['id' => $id]);
    }

    public function edit($id)
    {
        return view('rentals.edit', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('rentals.index')
            ->with('success', 'Funcionalidad en desarrollo');
    }

    public function destroy($id)
    {
        return redirect()->route('rentals.index')
            ->with('success', 'Funcionalidad en desarrollo');
    }
}