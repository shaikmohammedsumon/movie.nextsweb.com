<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HRAdministratorController extends Controller
{
    public function index()
    {
          $users = User::where('id', '!=', Auth::id())->latest()->get();
        return view('dashboard.hradministrator.index', compact('users'));
    }

    public function delete($id)
    {
        User::find($id)->delete();
        return redirect()->back()->with('success', 'This user delete successfully!');
    }

    public function role(Request $request, $id)
    {
        User::findOrFail($id)->update([
            'role' => $request->role,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'User role updated successfully!');
    }


    public function status( $id){

        $user = User::findOrFail($id);
        if ($user->status === 'active') {
            $user->update([
                'status' => 'deactive',
                'updated_at' => now(),
            ]);
        } else {
            $user->update([
                'status' => 'active',
                'updated_at' => now(),
            ]);
        }
        return redirect()->back()->with('success', 'User status updated successfully!');
    }
}
