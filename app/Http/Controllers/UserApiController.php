<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserApiController extends Controller
{
    public function showUser($id = null)
    {
        if (empty($id)) {
            $users = User::all();
            return response()->json(['users' => $users], 200);
        } else {
            $user = User::find($id);
            if (!$user) {
                return response()->json(['message' => 'User not found'], 404);
            }
            return response()->json(['user' => $user], 200);
        }
    }

    public function addUser(Request $request)
    {
        $data = $request->all();

        $rules = [
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required',
        ];

        $customMessages = [
            'name.required'     => 'Name is required',
            'email.required'    => 'Email is required',
            'email.email'       => 'Email must be a valid email',
            'password.required' => 'Password is required',
        ];

        $validator = Validator::make($data, $rules, $customMessages);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = new User();
        $user->name     = $data['name'];
        $user->email    = $data['email'];
        $user->password = bcrypt($data['password']);
        $user->save();

        return response()->json(['message' => 'User Added'], 201);
    }
    public function addUserMulti(Request $request)
    {
        $data = $request->all();

        $rules = [
            'users.*.name'     => 'required',
            'users.*.email'    => 'required|email|unique:users',
            'users.*.password' => 'required',
        ];

        $customMessages = [
            'users.*.name.required'     => 'Name is required',
            'users.*.email.required'    => 'Email is required',
            'users.*.email.email'       => 'Email must be a valid email',
            'users.*.password.required' => 'Password is required',
        ];

        $validator = Validator::make($data, $rules, $customMessages);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        foreach ($data['users'] as $adduser) {
            $user = new User();
            $user->name     = $adduser['name'];
            $user->email    = $adduser['email'];
            $user->password = bcrypt($adduser['password']);
            $user->save();
        }
        return response()->json(['message' => 'User Added'], 201);
    }

    public function updateuser(Request $request, $id)
    {
        if ($request->isMethod(('put'))) {
            $data = $request->all();

            $rules = [
                'name'     => 'required',
                'password' => 'required',
            ];

            $customMessages = [
                'name.required'     => 'Name is required',
                'password.required' => 'Password is required',
            ];

            $validator = Validator::make($data, $rules, $customMessages);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $user = User::findOrFail($id);
            $user->name     = $data['name'];
            $user->password = bcrypt($data['password']);
            $user->save();

            return response()->json(['message' => 'User Updaed'], 202);
        }
    }
    public function updateuserpatch(Request $request, $id)
    {
        if ($request->isMethod(('patch'))) {
            $data = $request->all();

            $rules = [
                'name'     => 'required',
            ];

            $customMessages = [
                'name.required'     => 'Name is required',
            ];

            $validator = Validator::make($data, $rules, $customMessages);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $user = User::findOrFail($id);
            $user->name     = $data['name'];
            $user->save();

            return response()->json(['message' => 'User Updaed'], 202);
        }
    }
    public function deleteUser($id = null)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User Delete Success'], 200);
    }
    public function deleteUserjson(Request $request)
    {
        if ($request->isMethod('delete')) {
            $data = $request->all();

            if (!isset($data['id'])) {
                return response()->json(['message' => 'ID is required'], 400);
            }

            $deleted = User::where('id', $data['id'])->delete();

            if ($deleted) {
                return response()->json(['message' => 'User Delete Success'], 200);
            } else {
                return response()->json(['message' => 'User Not Found'], 404);
            }
        }

        return response()->json(['message' => 'Invalid request method'], 405);
    }
    public function deleteUsers($ids = null)
    {
        $ids = explode(',', $ids);
        User::whereIn('id', $ids)->delete();

        return response()->json(['message' => 'Users Delete Success'], 200);
    }
    public function deleteUsersjson(Request $request)
    {
        $header = $request->header('Authorization');
        if ($header == '') {
            $message = 'Authorization is required';
            return response()->json(['message' => $message]);
        } else {
            if ($header == 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiYWRtaW4iOnRydWUsImlhdCI6MTUxNjIzOTAyMn0.KMUFsIDTnFmyG3nMiGM6H9FNFUROf3wh7SmqJp-QV30') {
                if (!$request->isMethod('delete')) {
                    return response()->json(['message' => 'Invalid request method'], 405);
                }

                $data = $request->all();

                if (!isset($data['ids']) || !is_array($data['ids'])) {
                    return response()->json(['message' => 'ids field is required and should be an array'], 400);
                }

                $ids = $data['ids'];

                $deletedCount = User::whereIn('id', $ids)->delete();

                if ($deletedCount > 0) {
                    return response()->json(['message' => "Deleted $deletedCount users successfully"], 200);
                } else {
                    return response()->json(['message' => 'No users found to delete'], 404);
                }
            } else {
                $message = 'Authorization dose not Match';
                return response()->json(['message' => $message], 422);
            }
        }
    }
}
