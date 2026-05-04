<?php

namespace App\Http\Controllers\Dashboard\Posts;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Dashboard\Posts\Post;
use App\Traits\Dashboard\Posts\TagsTrait;
use App\Models\Dashboard\Categories\Category;
use App\Traits\Dashboard\Posts\CreatePostTrait;
use App\Traits\Dashboard\Posts\UpdatePostTrait;
use App\Http\Requests\Dashboard\Posts\CreatePostRequest;
use App\Http\Requests\Dashboard\Posts\UpdatePostRequest;
use App\Traits\Dashboard\Posts\DestroyPostTrait;
use App\Traits\Dashboard\Posts\ViewPostTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    use CreatePostTrait, TagsTrait, UpdatePostTrait, DestroyPostTrait, ViewPostTrait;

    /**
     * Display posts list or return AJAX table content.
     */
    public function index(Request $request){
        $posts = $this->posts($request);
        return $request->ajax()
            ? [
                'body'  => view('Dashboard.components.Pages.post-table', compact('posts'))->render(),
                'count' => $posts->total()
            ]
            : view("Dashboard.Pages.Posts.post-list", compact('posts'));
    }

    /**
     * Show the form to create a new post.
     */
    public function add(){
        $categories = Category::all();
        return view('Dashboard.Pages.Posts.create-post', compact('categories'));
    }

    /**
     * Handle storing a newly created post.
     */
    public function create(CreatePostRequest $request){
        $this->createPost($request);
        return redirect()->route('post.list');
    }

    /**
     * Show the edit form for an existing post.
     */
    public function edit(Post $post){
        // Check if the admin is allowed to perform actions on this post using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('post.actions', $post)){
           abort(403); 
        }
        $categories = Category::all();
        return view('Dashboard.Pages.Posts.update-post', compact('categories', 'post'));
    }

    /**
     * Handle updating an existing post.
     */
    public function update(UpdatePostRequest $request){
        // Check if the admin is allowed to perform actions on this post using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('post.actions', $request)){
           return abort(403); 
        }
        $this->updatePost($request);
        return redirect()->route('post.list');
    }

    /**
     * Delete a post.
     */
    public function destroy(Request $request){
        // Check if the admin is allowed to perform actions on this post using Gate
        if(! Gate::forUser(Auth::guard('admin')->user())->allows('post.actions', $request)){
            // Return a JSON response indicating permission denied
            return response()->json([
                'type'    => 'error',
                'title'   => 'Permission Denied',
                'message' => 'You do not have permission to delete this post.'
            ]); 
        }
        return $this->destroyPost($request);
    }

    /**
     * Display a single post page.
     */
    public function post(Post $post) {
        $records = $this->postRecords($post);
        return view('Dashboard.Pages.Posts.Post-single', $records);
    }
}
