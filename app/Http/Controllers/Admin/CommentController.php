<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with('product')->latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Commentaire supprimé.');
    }

    // Valider / masquer un commentaire
    public function toggle(Comment $comment)
    {
        $comment->update(['valide' => ! $comment->valide]);
        return back()->with('success', 'Statut du commentaire mis à jour.');
    }
}
