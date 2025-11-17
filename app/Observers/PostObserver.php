<?php

namespace App\Observers;

use App\Models\Post;
use Carbon\Carbon;

class PostObserver
{
    public function creating(Post $post)
    {
        //// If the post is published at creation, automatically set the publish date
        if ($post->is_published && !$post->publish_date) {
            $post->publish_date = Carbon::now();
        }
    }

    public function updating(Post $post)
    {
        //// If the user publishes the post later after it was unpublished
        if ($post->is_published && !$post->getOriginal('is_published')) {
            $post->publish_date = Carbon::now();
        }
    }
}
