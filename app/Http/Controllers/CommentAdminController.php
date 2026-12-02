<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentAdminController extends Controller
{
     private function checkAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'You are not allowed to access this page.');
        }
    }


    // Display all comments
    public function index()
    {
        $this->checkAdmin();
    
        $comments = Comment::with(['user', 'post'])
            ->latest()
            ->get();

        return view('admin.comments.index', compact('comments'));
    }

    // Approve a comment
    public function approve(Comment $comment)
    {

        $this->checkAdmin();

        $comment->update([
            'is_approved' => true
        ]);

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comment approved successfully!');
    }

    // Delete a comment
    public function destroy(Comment $comment)
    {
        $this->checkAdmin();

        $comment->delete();

        return redirect()
            ->route('admin.comments.index')
            ->with('success', 'Comment deleted successfully!');
    }
    
}
