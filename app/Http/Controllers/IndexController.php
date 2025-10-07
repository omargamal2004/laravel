<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    function index(){
        return view('index', ['page_title' => 'Home Page']);
    }

    function About(){
        return view('About', ['page_title' => 'About Page']);
    }

    function Contact(){
        return view('Contact', ['page_title' => 'Contact Page']);
    }
}
