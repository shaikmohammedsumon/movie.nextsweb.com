<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('dashboard.post.index', compact('posts'));
    }

    public function create()
    {
        $posts = Post::latest()->paginate(10);
        $categorys = Category::where('status', 'active')->latest()->get();
        return view('dashboard.post.create', compact('posts', 'categorys'));
    }


    public function save(Request $request)
    {
        $request->validate([
            'image' => 'required',
            'title' => 'required',
            'category' => 'required',
            'description' => 'required',

        ]);
        $manager = new ImageManager(driver: new Driver());
        if ($request->hasFile('image')) {
            $newName = Auth::user()->id . '-' . now()->format('M d,Y') . '-' . rand(0, 9999) . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $manager->read($request->file('image'));
            $image->toPng()->save(base_path('public/asset/dashboard/image/post/' . $newName));

            $slug = Str::slug($request->title . '-' . mt_rand(10000000000, 99999999999));
            Post::create([
                'image' => $newName,
                'title' => $request->title,
                'category' => $request->category,
                'description' => $request->description,
                'slug' => $slug,
                'downloadOneTitle' => $request->downloadOneTitle,
                'downloadTwoTitle' => $request->downloadTwoTitle,
                'downloadThreeTitle' => $request->downloadThreeTitle,
                'downloadFourTitle' => $request->downloadFourTitle,
                'downloadFiveTitle' => $request->downloadFiveTitle,
                'downloadSixTitle' => $request->downloadSixTitle,
                'downloadSevenTitle' => $request->downloadSevenTitle,
                'downloadEightTitle' => $request->downloadEightTitle,
                'downloadNineTitle' => $request->downloadNineTitle,
                'downloadTenTitle' => $request->downloadTenTitle,
                'downloadOne' => $request->downloadOne,
                'downloadTwo' => $request->downloadTwo,
                'downloadThree' => $request->downloadThree,
                'downloadFour' => $request->downloadFour,
                'downloadFive' => $request->downloadFive,
                'downloadSix' => $request->downloadSix,
                'downloadSeven' => $request->downloadSeven,
                'downloadEight' => $request->downloadEight,
                'downloadNine' => $request->downloadNine,
                'downloadTen' => $request->downloadTen,
                'created_at' => now(),
            ]);
            return back()->with('success', "Post create Successful");
        } else {
            return 'image null';
        }


    }


    public function edit($slug)
    {
        $edits = Post::where('slug', $slug)->first();
        $posts = Post::latest()->get();
        $categorys = Category::where('status', 'active')->latest()->get();
        return view('dashboard.post.create', compact('posts', 'categorys', 'edits'));
    }

    public function update(Request $request, $slug)
    {

        $slugs = Str::slug($request->title . '-' . mt_rand(10000000000, 99999999999));
        $edits = Post::where('slug', $slug)->first();
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'description' => 'required',
        ]);

        $manager = new ImageManager(driver: new Driver());
        if ($request->hasFile('image')) {
            if ($edits->image) {
                $oldPath = base_path('public/asset/dashboard/image/post/' . $edits->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $newName = Auth::user()->id . '-' . now()->format('M d,Y') . '-' . rand(0, 9999) . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $manager->read($request->file('image'));
            $image->toPng()->save(base_path('public/asset/dashboard/image/post/' . $newName));

            Post::find($edits->id)->update([
                'image' => $newName,
                'title' => $request->title,
                'category' => $request->category,
                'description' => $request->description,
                'slug' => $slugs,
                'downloadOneTitle' => $request->downloadOneTitle,
                'downloadTwoTitle' => $request->downloadTwoTitle,
                'downloadThreeTitle' => $request->downloadThreeTitle,
                'downloadFourTitle' => $request->downloadFourTitle,
                'downloadFiveTitle' => $request->downloadFiveTitle,
                'downloadSixTitle' => $request->downloadSixTitle,
                'downloadSevenTitle' => $request->downloadSevenTitle,
                'downloadEightTitle' => $request->downloadEightTitle,
                'downloadNineTitle' => $request->downloadNineTitle,
                'downloadTenTitle' => $request->downloadTenTitle,
                'downloadOne' => $request->downloadOne,
                'downloadTwo' => $request->downloadTwo,
                'downloadThree' => $request->downloadThree,
                'downloadFour' => $request->downloadFour,
                'downloadFive' => $request->downloadFive,
                'downloadSix' => $request->downloadSix,
                'downloadSeven' => $request->downloadSeven,
                'downloadEight' => $request->downloadEight,
                'downloadNine' => $request->downloadNine,
                'downloadTen' => $request->downloadTen,
                'updated_at' => now(),
            ]);
            return back()->with('success', "Post Update Successful");
        } else {
            Post::find($edits->id)->update([
                'title' => $request->title,
                'category' => $request->category,
                'description' => $request->description,
                'slug' => $slugs,
                'downloadOneTitle' => $request->downloadOneTitle,
                'downloadTwoTitle' => $request->downloadTwoTitle,
                'downloadThreeTitle' => $request->downloadThreeTitle,
                'downloadFourTitle' => $request->downloadFourTitle,
                'downloadFiveTitle' => $request->downloadFiveTitle,
                'downloadSixTitle' => $request->downloadSixTitle,
                'downloadSevenTitle' => $request->downloadSevenTitle,
                'downloadEightTitle' => $request->downloadEightTitle,
                'downloadNineTitle' => $request->downloadNineTitle,
                'downloadTenTitle' => $request->downloadTenTitle,
                'downloadOne' => $request->downloadOne,
                'downloadTwo' => $request->downloadTwo,
                'downloadThree' => $request->downloadThree,
                'downloadFour' => $request->downloadFour,
                'downloadFive' => $request->downloadFive,
                'downloadSix' => $request->downloadSix,
                'downloadSeven' => $request->downloadSeven,
                'downloadEight' => $request->downloadEight,
                'downloadNine' => $request->downloadNine,
                'downloadTen' => $request->downloadTen,
                'updated_at' => now(),
            ]);
            return back()->with('success', "Post Update Successful");
        }

    }

    public function delete($slug)
    {
        $post = Post::where('slug', $slug)->first();
        if ($post->image) {
            $oldPath = base_path('public/asset/dashboard/image/post/' . $post->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }


        $post->delete();
        return back()->with('success', "Post Delete Successful");

    }

    public function status($slug)
    {
        $post = Post::where('slug', $slug)->first();

        if ($post->status == 'active') {
            Post::find( $post->id)->update([
                'status' => 'deactive',
                'updated_at' => now(),
            ]);
        return redirect()->back()->with('success', 'User status updated successfully!');

        }else{
            Post::find($post->id)->update([
                'status' => 'active',
                'updated_at' => now(),
            ]);
            return redirect()->back()->with('success', 'User status updated successfully!');
        }
    }


}
