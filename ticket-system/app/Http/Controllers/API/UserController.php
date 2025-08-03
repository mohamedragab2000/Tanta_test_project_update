<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users =  User::all() ;
        return response()->json($users) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUser $request)
    {
        $data = $request->validated() ;
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);

        return response()->json([
            'message'=>'User added suceffuly',
            'user' => $user
        ] ,201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($user)
    {
        $selectedUser= User::find($user) ;
        if (!$selectedUser)
            return response()->json(
                ['message'=>'user not founed in database try again !!'],
                404
                ) ;
          return response()->json($selectedUser);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $user)
    {
                $selectedUser = User::find($user);

        if (!$selectedUser) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $selectedUser->update($data);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $selectedUser
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($user)
    {
        $deletedUser = User::find($user) ;
         if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $deletedUser->delete();

        return response()->json([
            'message' =>"user deleted successfully "
        ],201);

    }
    public function getAllUserProject(){
         $projects = Auth::user()->projects;
        return response()->json($projects);
    }
   public function profile (){
         $user = Auth::user()->load('projects');

        return response()->json([
            'user' => $user,
           
        ]);
    }
}
