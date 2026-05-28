<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Recipe::with('category');
        
        // Busca
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('ingredients', 'like', "%{$search}%");
            });
        }
        
        $recipes = $query->latest()->paginate(9);
        
        return view('home', compact('recipes'));
    }
    
    public function show($id)
    {
        $recipe = Recipe::with('category', 'user')->findOrFail($id);
        return view('recipes.show', compact('recipe'));
    }
    
    // Seus outros métodos (create, store, edit, update, destroy)
}