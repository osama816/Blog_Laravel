<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorepostRequest;
use App\Http\Requests\UpdatepostRequest;
use App\Models\post;
use App\Services\PostsServices;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use AuthorizesRequests;

    protected $postsServices;

    public function __construct(PostsServices $postsServices)
    {
        $this->postsServices = $postsServices;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("posts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorepostRequest $request)
    {
        $data = $request->validated();
        
        $post = $this->postsServices->createPost($data, $request);

        return redirect()->route('home')->with('success', 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(post $post)
    {
        //$this->authorize('view',$post);

        $post = $this->postsServices->getPostWithComments($post);

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatepostRequest $request, post $post)
    {
        $data = $request->validated();

        $post = $this->postsServices->updatePost($post, $data, $request);

        return redirect()->route('posts.show', $post->id)->with('success', 'Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(post $post)
    {
        $this->authorize('delete', $post);
        
        $this->postsServices->deletePost($post);

        return redirect()->route('home')->with('success', 'Post deleted successfully');
    }
}
