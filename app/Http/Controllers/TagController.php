<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use function Pest\Laravel\post;

class  TagController extends Controller
{
    function index(){

        $data = Tag::all();
        return view('tag.index', ['Tags' => $data , "page_title" => "Tags"]);
    }



    function create(){
    $Post=  Tag::create([
        "title" => "CSS",
        
      ]);
      
    return redirect('/Tags');
    
    }

    function testManyToMany(){

    //     $post2 = Post::find(2);
    //     $post3 = Post::find(3);

    //     $post2->tags()->attach([5,6]);
    //     $post3->tags()->attach([6]);

    //  return response()->json(([
    //     "post2" => $post2->tags,

    //     "post3" => $post3->tags,

    //  ]));

    $tag = Tag::find(5);

    $tag->posts()->attach([3]);

    return response()-> json (([


        "tag" => $tag->title,
        

        "posts" => $tag->posts

    ]));

    }

}