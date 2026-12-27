<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    public function index(): JsonResponse
    {
        $bookings = Booking::with('service.category')->get();

        return response()->json(
            BookingResource::collection($bookings),
            200
        );
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $data = $request->validated();

        $service = Service::findOrFail($data['service_id']);

        $data['total'] = $service->base_price;
        $data['status'] = 'pendiente';

        $booking = Booking::create($data);

        $booking->load('service.category');

        return response()->json([
            'message' => 'Reservación creada correctamente.',
            'data' => new BookingResource($booking),
        ], 201);
    }

    public function show(Booking $booking): JsonResponse
    {
        $booking->load('service.category');

        return response()->json(
            new BookingResource($booking),
            200
        );
    }
}