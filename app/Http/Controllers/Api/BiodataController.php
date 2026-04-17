<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Biodata;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $biodatas = Biodata::all();
        return response()->json([
            'success' => true,
            'data' => $biodatas
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'institution' => 'required',
            'course' => 'required',
            'address' => 'required',
            'experience' => 'required',
            'hobby' => 'required',
            'skills' => 'required',
        ]);

        $biodata = Biodata::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $biodata,
            'message' => 'Biodata created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $biodata = Biodata::find($id);

        if (!$biodata) {
            return response()->json([
                'success' => false,
                'message' => 'Biodata not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $biodata
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $biodata = Biodata::find($id);

        if (!$biodata) {
            return response()->json([
                'success' => false,
                'message' => 'Biodata not found'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required',
            'age' => 'sometimes|required|integer',
            'institution' => 'sometimes|required',
            'course' => 'sometimes|required',
            'address' => 'sometimes|required',
            'experience' => 'sometimes|required',
            'hobby' => 'sometimes|required',
            'skills' => 'sometimes|required',
        ]);

        $biodata->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $biodata,
            'message' => 'Biodata updated successfully'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $biodata = Biodata::find($id);

        if (!$biodata) {
            return response()->json([
                'success' => false,
                'message' => 'Biodata not found'
            ], 404);
        }

        $biodata->delete();

        return response()->json([
            'success' => true,
            'message' => 'Biodata deleted successfully'
        ], 200);
    }
}
