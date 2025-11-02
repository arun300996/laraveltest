<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\ItemFilterRequest;
use App\Http\Resources\ItemResource;
use App\Models\Category;
use Exception;

class ItemController extends BaseApiController
{
    public function index(ItemFilterRequest $request, Category $category)
    {
        try {
            // returns ['items' => LengthAwarePaginator, 'meta' => [...]]
            $result = \App\Models\Item::getFilteredForCategory($category->id, $request->validated());

            if ($result['items']->isEmpty()) {
                return $this->errorResponse('No items found for this category', 404);
            }

            return $this->successResponse([
                'items' => ItemResource::collection($result['items']),
                'meta' => $result['meta']
            ], 'Items fetched successfully');
        } catch (Exception $e) {
            return $this->errorResponse('Failed to fetch items', 500, $e->getMessage());
        }
    }
}
