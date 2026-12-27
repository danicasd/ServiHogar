<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Resources\ServiceResource;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::with('category')->get();

        return response()->json(
            ServiceResource::collection($services),
            200
        );
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());

        $service->load('category');

        return response()->json([
            'message' => 'Servicio creado correctamente.',
            'data' => new ServiceResource($service),
        ], 201);
    }

    public function show(Service $service): JsonResponse
    {
        $service->load('category');

        return response()->json(
            new ServiceResource($service),
            200
        );
    }
}