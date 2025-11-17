<?php

namespace App\Services;

use App\Jobs\SendPostPublishedEmail;
use App\Models\Post;

class PostService
{
    /**
     * Get all posts ordered by latest
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Post::latest()->paginate(10); 
    }


    /**
     * Create a new post
     *
     * @param array $data
     * @return Post
     */
    public function create(array $data)
    {
        $post = Post::create($data);

        // لو كان المقال منشور بالفعل
        if ($post->is_published) {
            SendPostPublishedEmail::dispatch($post);
        }

        return $post;
    }

    /**
     * Get a post by ID
     *
     * @param int $id
     * @return Post|null
     */
    public function getById($id)
    {
        return Post::find($id);
    }

    /**
     * Update a post
     *
     * @param Post $post
     * @param array $data
     * @return Post
     */
    public function update(Post $post, array $data)
    {
        $post->update($data);
        return $post;
    }

    /**
     * Delete a post
     *
     * @param Post $post
     * @return void
     */
    public function delete(Post $post)
    {
        $post->delete();
    }
}
