<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index(){
        $data = Post::latest()->get();
        return response()->json([

            "data" => $data
        ], 200);
    }

    public function show($id) {
        $data = Post::findOrFail($id);
        return response()->json([
            "data" => $data
        ], 200);
    }

    public function store(Request $request) {
        $validate = Validator::make($request->all(), [
            'title' => ['required'],
            'description' => ['required']
        ]);

        if($validate->fails()){
            return response()->json([
                'message' => $validate->errors()
            ], 400);
        }

        Post::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'success'
        ], 200);

    }

    public function update(Request $request, $id) {
        $data = Post::findOrFail($id);

        $validate = Validator::make($request->all(), [
            'title' => ['required'],
            'description' => ['required']
        ]);

        if($validate->fails()){
            return response()->json([
                'message' => $validate->errors()
            ], 400);
        }

        $data->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            "message" => "success"
        ],  200);
    }

    public function destroy($id) {
        $data = Post::findOrFail($id);
        $data->delete();

        return response()->json([
            "message" => "success"
        ], 204);
    }
}
