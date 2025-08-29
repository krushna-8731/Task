<?php

namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listing()
    {
        $listing=User::all();
        return response()->json([
            'status' => '200',
            'message' => 'all User Get'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // Validation
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);
    $user = new User();
    $user->name     = $request->name;
    $user->email    = $request->email;
    $user->password = Hash::make($request->password);
    $user->save(); 
    return response()->json([
        'status'  => true,
        'message' => 'User created successfully!',
        'data'    => $user,
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function edit(string $id)
    {
       $id=User::find($id);
       return response()->json([
         'status' =>200,
         'message' =>'show user data',
         'data' =>$id
       ]);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $update = User::find($id);
    if (!$update) {
        return response()->json([
            'status'  => 404,
            'message' => 'User not found',
        ]);
    }
    $update->name= $request->name;
    $update->email = $request->email;
    if ($request->filled('password') && $request->filled('newpassword')) {
        if (Hash::check($request->password, $update->password)) {
            $update->password = Hash::make($request->newpassword);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => 'Old password is incorrect',
            ]);
        }
    }

    $update->save();

    return response()->json([
        'status'  => 200,
        'message' => 'User updated successfully',
        'data'    => $update,
    ]);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
      $delete = User::find($id);
   $delete->delete();
    return response()->json([
     'status'=>200,
      'message' =>'record delete'
    ]);
    }
}
