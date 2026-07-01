<?php

namespace App\Http\Controllers;

use App\Http\Resources\blogResource;
use Illuminate\Http\Request;
use app\Models\Blog;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs= blog::all();

        return response()->json([
        'success'=> true,
        'data'=> blogResource::collection($blogs)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        blog::create($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        blog::with('user')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        blog::findOrFail($id)->update($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        blog::delete($id);
    }
}
