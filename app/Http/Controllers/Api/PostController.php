<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class PostController extends Controller
{
    use AuthorizesRequests;
    protected $service;

    /**
     * Inject PostService
     */
    public function __construct(PostService $service)
    {
        $this->service = $service;
    }

    /**
     * Display all posts (public access)
     */
    public function index()
    {
        // Policy: viewAny → allowed for all users
        $this->authorize('viewAny', Post::class);

        $posts = $this->service->getAll();
        return $this->successResponse($posts, 'تم جلب المقالات بنجاح');
    }

    /**
     * Store a new post (admin only)
     */
    public function store(StorePostRequest $request)
    {
        // Policy: only admin can create
        $this->authorize('create', Post::class);

        $post = $this->service->create($request->validated());
        return $this->successResponse($post, 'تم إنشاء المقال بنجاح', 201);
    }

    /**
     * Display a single post (public access)
     */
    public function show(Post $post)
    {
        // Policy: view → everyone allowed
        $this->authorize('view', $post);

        return $this->successResponse($post, 'تم جلب المقال بنجاح');
    }

    /**
     * Update a post (admin only)
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        // Policy: only admin can update
        $this->authorize('update', $post);

        $post = $this->service->update($post, $request->validated());
        return $this->successResponse($post, 'تم تحديث المقال بنجاح');
    }

    /**
     * Delete a post (admin only)
     */
    public function destroy(Post $post)
    {
        // Policy: only admin can delete
        $this->authorize('delete', $post);

        $this->service->delete($post);
        return $this->successResponse(null, 'تم حذف المقال بنجاح');
    }
}
