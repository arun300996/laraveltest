<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Exception;

class CategoryController extends BaseApiController
{
    public function index()
    {
        try {
            $categories = Category::withCount('items')->get();
            return $this->successResponse(CategoryResource::collection($categories), 'Categories fetched successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to fetch categories', 500, $e->getMessage());
        }
    }
}
