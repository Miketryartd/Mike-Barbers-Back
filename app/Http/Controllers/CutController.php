<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexCutRequest;
use App\Http\Requests\StoreCutRequest;
use App\Http\Resources\CutResource;
use App\Models\Cut;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexCutRequest $request): AnonymousResourceCollection
    {
        //
        $data = $request->validated();
        $cut = Cut::query()
        ->filtered_search($data)
        ->paginate(15)
        ->withQueryString();
        return CutResource::collection($cut);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCutRequest $request): CutResource
    {
        //
        $data = $request->validated();
       $cut = $request->user()->cuts()->create($data);
        return new CutResource($cut);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cut $cut): CutResource
    {
        //
        return new CutResource($cut);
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
