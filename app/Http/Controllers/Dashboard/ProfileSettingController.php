<?php

namespace App\Http\Controllers\Dashboard;


use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Intervention\Image\ImageManager; 
use Intervention\Image\Drivers\Gd\Driver; 



class ProfileSettingController extends Controller
{
    public function index(){
        return view('dashboard.profileSetting.index');
    }

    public function name(Request $request){
        $request->validate([
            'name' => 'required',
        ]);
        User::find(Auth::user()->id)->update([
            'name' => $request->name,
            'updated_at' => now(),
        ]);
        return redirect()->back()->with('success', 'Your name has been updated successfully!');
    }

    public function password(Request $request){
        // Validate input
        $request->validate([
            'oldpassword' => 'required',
            'password' => 'required|confirmed',
        ]);

        if (!Hash::check($request->oldpassword, Auth::user()->password)) {
            return back()->withErrors(['oldpassword' => 'Old password does not match.']);
        }
    
        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->back()->with('success', 'Your password has been updated successfully!');
    }


    public function image(Request $request){
        $request->validate([
            'image' => 'required',
        ]);

        $manager = new ImageManager(driver: new Driver()); 
        if($request->hasFile('image')){ 
            if(Auth::user()->image){ 
                $oldPath = base_path('public/asset/dashboard/image/profile/'.Auth::user()->image); 
                if(file_exists($oldPath)){ 
                    unlink($oldPath); 
                }
            }
            $newName = Auth::user()->id.'-'.now()->format('M d,Y').'-'.rand(0,9999) .'.'.$request->file('image')->getClientOriginalExtension(); 
            $image = $manager->read( $request->file('image')); 
            $image->toPng()->save(base_path('public/asset/dashboard/image/profile/'.$newName)); 
 
            User::find(auth()->user()->id)->update([ 
                'image' => $newName, 
                'update_at' => now(), 
            ]); 
        return back()->with('success', "image Update Successful"); 
        }
    }

    
}
