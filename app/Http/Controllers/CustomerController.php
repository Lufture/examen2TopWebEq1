<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index', [
            'customers' => []
        ]);
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('customers.index')
            ->with('success', 'Funcionalidad en desarrollo');
    }

    public function show($id)
    {
        return view('customers.show', ['id' => $id]);
    }

    public function edit($id)
    {
        return view('customers.edit', ['id' => $id]);
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('customers.index')
            ->with('success', 'Funcionalidad en desarrollo');
    }

    public function destroy($id)
    {
        return redirect()->route('customers.index')
            ->with('success', 'Funcionalidad en desarrollo');
    }
}