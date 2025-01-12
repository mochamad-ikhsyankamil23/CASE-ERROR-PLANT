<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $plants = Plant::all();
        return view('index', compact('plants'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'type' => 'required',
            'kode_plant' => 'required',
        ]);

        Plant::create([
            'kode_plant' => $request->kode_plant,
            'name' => $request->name,
            'type' => $request->type,
            'additional' => $request->additional ?? "-",
        ]);

        return redirect()->route('plants.index')->with('add', 'Success add new plant!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function show(Plant $plant)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $plant = Plant::where('id', $id)->first();
        return view('edit', compact('plant'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'type' => 'required',
            'additional' => 'required',
            'growth' => 'required'
        ]);

        $plant = Plant::find($id);
        $growth = $plant['growth'] ?? [];
        $newGrowth = [
            "tanggal" => date("d-m-Y"),
            "growth" => $request->growth
        ];
        array_push($growth, $newGrowth);

        Plant::where('id', $id)->update([
            'name' => $request->name,
            'type' => $request->type,
            'additional' => $request->additional,
            'growth' => $growth,
        ]);

        return redirect()->route('plants.index')->with('update', 'Success update a plant!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Plant::where('id', $id)->delete();
        return redirect()->back()->with('delete', 'Plant success deleted!');
    }
}
