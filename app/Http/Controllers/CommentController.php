<?php

namespace App\Http\Controllers;

use App\Models\comment;
use App\Services\CommentServices;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CommentController extends Controller
{
    use AuthorizesRequests;

    protected $commentServices;

    public function __construct(CommentServices $commentServices)
    {
        $this->commentServices = $commentServices;
    }
    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
            'post_id' => 'required|exists:posts,id',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        $data = [
            'body' => $request->body,
            'post_id' => $request->post_id,
            'parent_id' => $request->parent_id
        ];

        $comment = $this->commentServices->createComment($data);

        return redirect()->back()->with('success', 'Comment added successfully!');
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(comment $comment)
    {
        $this->authorize('delete', $comment);
        
        $this->commentServices->deleteComment($comment);

        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}
