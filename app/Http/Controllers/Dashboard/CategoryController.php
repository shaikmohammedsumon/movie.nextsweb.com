<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Category;
use Hamcrest\Core\Set;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('dashboard.category.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::latest()->get();
        return view('dashboard.category.create', compact('categories'));

    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $slug = Str::slug($request->name . '-' . mt_rand(10000000000, 99999999999));

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'created_at' => now(),
        ]);
        return back()->with('success', 'Category create successfully');
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)->first();
        if ($category->status == "deactive") {
            Category::find($category->id)->update([
                "status" => "active",
                'updated_at' => now(),
            ]);
            return back()->with('success', 'Category active successfully');
        } else {
            Category::find($category->id)->update([
                "status" => "deactive",
                'updated_at' => now(),
            ]);
            return back()->with('success', 'Category deactive successfully');
        }
    }

    public function edit($slug)
    {
        $categoriesEdit = Category::where('slug', $slug)->first();
        $categories = Category::latest()->get();
        return view('dashboard.category.create', compact('categoriesEdit', 'categories'));
    }

    public function update(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->first();
         $slug = Str::slug($request->name . '-' . mt_rand(10000000000, 99999999999));
        Category::find($category->id)->update([
            "name" => $request->name,
            "slug"=> $slug,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Category deactive successfully');
    }

    public function destroy($slug)
    {
        $category = Category::where('slug', $slug)->first();
        Category::find($category->id)->delete();
        return back()->with('success', 'Category delete successfully');
    }
}
