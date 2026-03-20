<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Danh_muc;
use Illuminate\Support\Str;

class Danh_mucController extends Controller
{
    public function index()
    {
        $categories = Danh_muc::all();
        return view('categories.index', compact('categories'));
    }
    public function create()
    {
        return view('categories.create');
    }
    public function store(Request $request)
    {
        $category = new Danh_muc();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->save();

        return redirect()->route('categories.index');
    }
    public function show($slug)
    {
        $category = Danh_muc::where('slug', $slug)->first();
        $products = $category->products;

        return view('categories.show', compact('category', 'products'));
    }
    public function edit($id)
    {
        $category = Danh_muc::find($id);
        return view('categories.edit', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $category = Danh_muc::find($id);
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->save();

        return redirect()->route('categories.index');
    }
    public function destroy($id)
    {
        $category = Danh_muc::find($id);
        $category->delete(); // soft delete

        return redirect()->route('categories.index');
    }
}