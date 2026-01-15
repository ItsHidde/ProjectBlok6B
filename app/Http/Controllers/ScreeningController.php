<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScreeningStoreRequest;
use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $screenings = Screening::all();
        return view('screenings.index', compact('screenings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $movies = Movie::all();
        $halls = Hall::all();
        $cinemas = Cinema::with('halls')->get();
        return view('screenings.create', compact('movies', 'halls', 'cinemas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScreeningStoreRequest $request)
    {
        Screening::create($request->validated());
        return redirect()->route('screenings.index')->with('success', 'Screening created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Screening $screening)
    {
        return view('screenings.show', compact('screening'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Screening $screening)
    {
        return view('screenings.edit', compact('screening'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScreeningStoreRequest $request, Screening $screening)
    {
        $screening->update($request->validated());
        return redirect()->route('screenings.index')->with('success', 'Screening updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Screening $screening)
    {
        $screening->delete();
        return redirect()->route('screenings.index')->with('success', 'Screening deleted successfully.');
    }
}
