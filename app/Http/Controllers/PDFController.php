<?php

namespace App\Http\Controllers;
use App\Models\TravelDetail;
use PDF;

use Illuminate\Http\Request;

class PDFController extends Controller
{
    /**
     * Display a listing of the resource.
     */
       public function preview($id)
        {
            $itinerary = TravelDetail::with([
                'flightDetails', 'hotelDetails','dayWiseDetails', 'inclusionExclusion',
                'policy', 'termsCondition'
            ])->findOrFail($id);

            $user = auth()->user(); // ✅ Logged in user ka data

            $pdf = PDF::loadView('admin.itinerary.itinerary_pdf', compact('itinerary', 'user'));
            return $pdf->stream('itinerary.pdf');
        }



     public function downloadpdf($id)

        {
            $itinerary = TravelDetail::with([
                'country', 'state', 'city','flightDetails', 'hotelDetails','dayWiseDetails', 'inclusionExclusion',
                'policy', 'termsCondition'
                ])->findOrFail($id);

            $pdf = PDF::loadView('admin.itinerary.itinerary_pdf', compact('itinerary'));
            return $pdf->download('itinerary.pdf');
        }







    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
