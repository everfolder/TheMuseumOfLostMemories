<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function welcome() {
        return view('pages.welcome');
    }
    public function registration() {
        return view('pages.registration');
    }
    public function auth() {
        return view('pages.auth');
    }
    public function artifacts() {
        return view('pages.arts.artifacts');
    }
    public function artifacts_create() {
        return view('pages.arts.artifactCreate');
    }
    public function admin_index() {
        return view('admin.admin');
    }
}
