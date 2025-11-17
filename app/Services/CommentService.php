<?php

namespace App\Services;

use App\Models\Comment;

class CommentService
{
    public function create(array $data)
    {
        $data['user_id'] = auth()->id(); // يربط التعليق بالمستخدم
        return Comment::create($data);
    }

    public function delete(Comment $comment)
    {
        return $comment->delete();
    }

    public function approve(Comment $comment)
    {
        $comment->is_approved = true;
        $comment->save();

        return $comment;
    }

}
