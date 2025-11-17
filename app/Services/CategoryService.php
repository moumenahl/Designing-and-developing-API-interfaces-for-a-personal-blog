<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function getAll()
    {
        return Category::all();
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function getById($id)
    {
        return Category::with('posts')->find($id);
    }

    public function update(Category $category, array $data)
    {
        $category->update($data);
        return $category;
    }

    public function softDelete($id)
    {
        $category = Category::find($id);

        if (! $category) return null;

        $category->delete();
        return $category;
    }

    public function getTrashed()
    {
        return Category::onlyTrashed()->get();
    }

    public function restore($id)
    {
        $category = Category::withTrashed()->find($id);

        if (! $category) return null;

        $category->restore();
        return $category;
    }

    public function forceDelete($id)
    {
        $category = Category::withTrashed()->find($id);

        if (! $category) return null;

        $category->forceDelete();
        return $category;
    }
}
