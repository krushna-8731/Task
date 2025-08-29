<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function userlisting(Request $request){
        if ($request->ajax()) {

            $data = User::all();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn  = '<a href="" data-id="'.$row->id.'" data-name="'.$row->name.'" data-email="'.$row->email.'" class="edit btn btn-primary btn-sm editbtn">Edit</a> ';
                        $btn .= '<a href="" data-id="'.$row->id.'" class="delete btn btn-danger btn-sm deletebtn">Delete</a>';
                        return $btn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('welcome');
    }
    public function create(Request $request){
        $name=$request->name;
        $email=$request->email;
        $password=$request->password;
        $user = new User();
        $user->name=$name;
        $user->email =$email;
        $user->password=Hash::make($password);
        $user->save();
        return response()->json([
         'status'=>200,
         'message'=>'User Create'
        ]);

    }
public function update(Request $request)
{
    $user = User::find($request->id);

    if (!$user) {
        return response()->json(['status' => 404, 'message' => 'User not found']);
    }
    $user->name  = $request->name;
    $user->email = $request->email;
    if ($request->filled('password') && $request->filled('newpassword')) {
        if (Hash::check($request->password, $user->password)) {
            $user->password = Hash::make($request->newpassword);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'Old password is incorrect'
            ]);
        }
    }

    $user->save();

    return response()->json([
        'status' => 200,
        'message' => 'User updated successfully'
    ]);
}

public function delete(Request $request){
    $id=User::find($request->id);
    $id->delete();
    return response()->json([
     'status'=>200,
      'message' =>'record delete'
    ]);
}



}
