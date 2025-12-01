<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HoleController extends Controller
{
    public function index()
    {
        $category = Category::where('status','active')->get();
        $postsSlide = Post::where('status','active')->latest()->paginate(12);
        $posts = Post::where('status','active')->paginate(24);

        return view('frontend.home.index', compact('category', 'postsSlide', 'posts'));
    }
    public function single($slug)
    {
        $category = Category::where('status','active')->get();
        $singleposts = Post::where('slug', $slug)->first();
        $posts = Post::where('category', $singleposts->category)->where('status','active')->latest()->paginate(12);
        return view('frontend.single.index', compact('category', 'singleposts', 'posts'));
    }


    public function category($slug)
    {
        $category = Category::where('status','active')->where('status','active')->get();
        $categoryview = Category::where('status','active')->where('slug', $slug)->first();
        $categoryName = $categoryview->name ?? null;


        $posts = Post::where('status','active')->when($categoryName, function ($q) use ($categoryName) {
            return $q->where('category', $categoryName);
        })->orWhere('category', $slug)->paginate(24);

        return view('frontend.category.index', compact('category', 'posts'));

    }

    public function search(Request $request)
    {
        $category = Category::get();
        $query = $request->input('q');

        $posts = Post::where('status','active')->where('title', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->paginate(24);

        return view('frontend.category.index', compact('posts', 'query','category'));
    }




}
