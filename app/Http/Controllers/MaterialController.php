<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialStoreRequest;
use App\Http\Requests\MaterialUpdateRequest;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $materials = Material::all();

        return view('material.index', compact('materials'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        return view('material.create');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function store(MaterialStoreRequest $request)
    {
        $material = Material::create($request->validated());

        $request->session()->flash('material.id', $material->id);

        return redirect()->route('material.index');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Material $material)
    {
        return view('material.show', compact('material'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Material $material)
    {
        return view('material.edit', compact('material'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function update(MaterialUpdateRequest $request, Material $material)
    {
        $material->update($request->validated());

        $request->session()->flash('material.id', $material->id);

        return redirect()->route('material.index');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Material $material)
    {
        $material->delete();

        return redirect()->route('material.index');
    }
}
