<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::all();

        return response()->json(
            CategoryResource::collection($categories),
            200
        );
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $category = Category::create($request->validated());

            return response()->json([
                'message' => 'Categoría creada correctamente.',
                'data' => new CategoryResource($category),
            ], 201);

        } catch (UniqueConstraintViolationException $e) {
            return response()->json([
                'message' => 'Ya existe una categoría con ese nombre.',
            ], 409);
        }
    }

    public function show(Category $category): JsonResponse
    {
        return response()->json(
            new CategoryResource($category),
            200
        );
    }
}