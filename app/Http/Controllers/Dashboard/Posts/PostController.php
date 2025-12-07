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
        $categories = Category::all();
        return view('Dashboard.Pages.Posts.update-post', compact('categories', 'post'));
    }

    /**
     * Handle updating an existing post.
     */
    public function update(UpdatePostRequest $request){
        $this->updatePost($request);
        return redirect()->route('post.list');
    }

    /**
     * Delete a post.
     */
    public function destroy(Request $request){
        return $this->destroyPost($request);
    }

    /**
     * Display a single post page.
     */
    public function post(Post $post) {
        return view('Dashboard.Pages.Posts.Post-single', compact('post'));
    }
}
