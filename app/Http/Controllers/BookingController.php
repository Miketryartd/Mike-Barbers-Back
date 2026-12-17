<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Cut;
use App\Status;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexBookingRequest $request): AnonymousResourceCollection
    {
        //
        $data = $request->validated();
        $bookings = Booking::query()
        ->filtered_search($data)
        ->paginate(15)
        ->withQueryString();
        return BookingResource::collection($bookings);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request): BookingResource
    {
        //
        $data = $request->validated();
        $book = DB::transaction(function() use ($data, $request){
          $cut = Cut::where('id', $data['cut_id'])->get();
          if ($data['status'] === Status::Paid){
            $cut['sale']->increment(1);
          }
          return $request->user()->booking()->create($data);
        });
        return new BookingResource($book);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
