<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use Illuminate\Http\Request;


class ComputerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $computer = Computer::all();
        return response()->json([
            'data' => $computer,
            'message' => 'Computer fetched successfully'
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'model' => 'required|string',
            'brand' => 'required|string',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'image' => 'nullable'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images'), $imageName);

            $data['image'] = url('images/' . $imageName);
        }
        $computer = Computer::create($data);
        return response()->json([$computer],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $computer = Computer::find($id);
        return response()->json($computer,200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $computer = Computer::find($id);
        $data = $request->validate([
            'model' => 'required|string',
            'brand' => 'required|string',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'image' => 'nullable'
        ]);

        $dataUpdate = [
            'model' => $data['model'],
            'brand' => $data['brand'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'image' => $data['image'] ?? null,
        ];
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images'), $imageName);

            $data['image'] = url('images/' . $imageName);
        }

        $computer -> update ($dataUpdate);
        return response()->json([
            'data' => $computer,
            'message' => 'Computer updated successfully'
        ],200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Computer::find($id)->delete();
        return response()->json([
            'message' => 'Computer deleted successfully'
        ], 200);
    }
}
