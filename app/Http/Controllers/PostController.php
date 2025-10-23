<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use function Pest\Laravel\post;

class PostController extends Controller
{
    function index(){

        $data = Post::Paginate(6);
        return view('post.index', ['posts' => $data , "page_title" => "Blog"]);
    }

   function show($id){

        $data = Post::findOrFail($id);
        return view('post.show', ['post' => $data, "page_title" => "Blog"]);
       
   }

    function create(){
    // $Post=  Post::create([
    //     "title" => "my  new title",
    //     "body" => "zamalek",
    //     "author" => "gamal",
    //     "published" => true
    //   ]);
      
    Post::truncate();
    Post::factory(2000)->create();
    return redirect('/blog');
    
    }

    function delete(){

        Post::destroy(1);
        
    }
}
