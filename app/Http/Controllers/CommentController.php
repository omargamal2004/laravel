<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    function index()
    {
        $data = Comment::paginate(5);
        return view('comment.index', ['Comments' => $data, "page_title" => "Blog"]);
    }

    function show($id)
    {
        $data = Comment::findOrFail($id);
        return view('comment.show', ['Comment' => $data, "page_title" => "Blog"]);
    }

    function create()
    {
        Comment::truncate();
        Comment::factory(200)->create();
        return redirect('/Comments');
    }
}
