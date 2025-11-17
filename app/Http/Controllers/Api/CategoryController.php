<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class CategoryController extends Controller
{
    use AuthorizesRequests;
    protected $service;

    /**
     * Inject CategoryService into the controller
     *
     * @param CategoryService $service
     */
    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Get all categories
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // استرجاع جميع التصنيفات
        $categories = $this->service->getAll();

        return $this->successResponse($categories, 'تم جلب التصنيفات بنجاح');
    }

    /**
     * Store a new category
     *
     * @param StoreCategoryRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCategoryRequest $request)
    {
        $this->authorize('create', Category::class);

        $category = $this->service->create($request->validated());

        return $this->successResponse($category, 'تم إنشاء التصنيف بنجاح', 201);
    }


    /**
     * Display a specific category with its books
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        // استرجاع التصنيف مع الكتب المرتبطة به
        $category = $this->service->getById($id);

        if (! $category)
            return $this->errorResponse('التصنيف غير موجود', 404);

        return $this->successResponse($category, 'تم جلب التصنيف بنجاح');
    }

    /**
     * Update a category
     *
     * @param UpdateCategoryRequest $request
     * @param Category $category
     * @return \Illuminate\Http\JsonResponse
     */
     public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);

        $updated = $this->service->update($category, $request->validated());

        return $this->successResponse($updated, 'تم تحديث التصنيف بنجاح');
    }


    /**
     * Soft delete a category
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $category = Category::find($id);

        if (! $category)
            return $this->errorResponse('التصنيف غير موجود', 404);

        $this->authorize('delete', $category);

        $this->service->softDelete($id);

        return $this->successResponse(null, 'تم حذف التصنيف Soft Delete بنجاح');
    }

    /**
     * Get only trashed (soft deleted) categories
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function trash()
    {
        // جلب التصنيفات المحذوفة فقط
        $trashed = $this->service->getTrashed();

        return $this->successResponse($trashed, 'تم جلب العناصر المحذوفة');
    }

    /**
     * Restore a soft-deleted category
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore($id)
    {
        $category = Category::withTrashed()->find($id);

        if (! $category)
            return $this->errorResponse('التصنيف غير موجود', 404);

        $this->authorize('restore', $category);

        $this->service->restore($id);

        return $this->successResponse(null, 'تم استعادة التصنيف بنجاح');
    }


    /**
     * Permanently delete a category from the database
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function forceDelete($id)
    {
        $category = Category::withTrashed()->find($id);

        if (! $category)
            return $this->errorResponse('التصنيف غير موجود', 404);

        $this->authorize('forceDelete', $category);

        $this->service->forceDelete($id);

        return $this->successResponse(null, 'تم حذف التصنيف نهائياً');
    }

}
