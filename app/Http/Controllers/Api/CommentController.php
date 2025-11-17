<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class CommentController extends Controller
{
    use AuthorizesRequests;
    protected $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    /**
     * إضافة تعليق (مسموح للجميع)
     */
    public function store(StoreCommentRequest $request, Post $post)
    {
        $data = $request->validated();
        $data['post_id'] = $post->id;   // مهم!
        
        $comment = $this->service->create($data);

        return $this->successResponse($comment, 'تم إضافة التعليق بنجاح', 201);
    }


    /**
     * حذف تعليق (user فقط إذا كان صاحب التعليق - admin يحذف أي تعليق)
     */
    public function destroy(Comment $comment)
    {
        $user = auth()->user();

        // إذا كان أدمن → لا تحتاج فحص
        if ($user->role !== 'admin') {
            // تحقق أن المستخدم لديه إذن delete-comment
            Gate::authorize('delete-comment', $comment);
        }

        $this->service->delete($comment);

        return $this->successResponse(null, 'تم حذف التعليق بنجاح');
    }

    public function approve(Comment $comment)
    {
        Gate::authorize('approve-comment'); // فقط الأدمن

        $comment = $this->service->approve($comment);

        return $this->successResponse($comment, 'تمت الموافقة على التعليق بنجاح');
    }

}
