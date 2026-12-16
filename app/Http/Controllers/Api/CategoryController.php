<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(['role', 'category'])->get();
        return CategoryResource::collection($categories)->additional(['meta' => 'Categories mostrades correctament']);
    }


    //Cercam per id i per name
    public function findById($id)
    {
        $category = Category::findOrFail($id); // Cerca per id
        return (new CategoryResource($category))->additional(['meta' => 'Category trobada per ID']);
    }
    public function findByName($name)
    {
        $category = Category::where('name', $name)->firstOrFail(); // Cerca per name
        return (new CategoryResource($category))->additional(['meta' => 'Category trobada per name']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
}
