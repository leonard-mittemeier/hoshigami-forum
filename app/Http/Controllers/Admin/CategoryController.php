<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->orderBy('order')->get();
        return view('admin.categories.index', compact('categories'));
    }
    
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }
    
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'integer',
            'icon' => 'nullable|string'
        ]);
        
        $category->update($request->all());
        
        return redirect()->route('admin.categories.index')->with('success', 'Категория обновлена');
    }
    
    public function destroy(Category $category)
    {
        // Проверяем, есть ли у категории дочерние
        if ($category->children()->count() > 0) {
            return back()->with('error', 'Сначала удалите подкатегории');
        }
        
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Категория удалена');
    }
    
    public function move(Request $request, Category $category)
    {
        $category->update(['order' => $request->order]);
        return back()->with('success', 'Порядок изменен');
    }
}
