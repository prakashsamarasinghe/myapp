<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function index(Request $request)
    {
        $query = User::query();

        // SEARCH (optional but recommended)
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        // PAGINATION (this fixes links() error)
        $users = $query->paginate(10);

        return view('admin.users', compact('users'));
    }

    public function edit($id) {
        $users = User::find($id);
        return view('/admin/users_edit', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;

        // ONLY update password if filled
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/admin/users')->with('success', 'User updated successfully');
    }
}
