<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use Illuminate\Http\Request;

class FruitController extends Controller
{
    public function index()
    {
        $fruits = Fruit::all();
        return view('fruits.index', compact('fruits'));
    }
    public function viewFruits()
    {
        $fruits = Fruit::all();
        return view('fruits.view', compact('fruits'));
    }

    public function create()
    {
        return view('fruits.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:50',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Fruit::create($request->all());
        return redirect()->route('fruits.index')->with('success', 'Fruit added successfully.');
    }

    public function edit($id)
    {
        $fruit = Fruit::findOrFail($id);
        return view('fruits.edit', compact('fruit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:50',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $fruit = Fruit::findOrFail($id);
        $fruit->update($request->all());
        return redirect()->route('fruits.index')->with('success', 'Fruit updated successfully.');
    }

    public function destroy($id)
    {
        $fruit = Fruit::findOrFail($id);
        $fruit->delete();
        return redirect()->route('fruits.index')->with('success', 'Fruit deleted successfully.');
    }

    
    public function selectForEdit()
    {
        $fruits = Fruit::all();
        return view('fruits.select-edit', compact('fruits'));
    }

    public function selectForDelete()
    {
        $fruits = Fruit::all();
        return view('fruits.delete', compact('fruits'));
    }
}
