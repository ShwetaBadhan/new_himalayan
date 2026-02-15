<?php

namespace App\Http\Controllers;
use App\Models\CreateItinerary;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\UserLocation;
use App\Models\TravelDetail;
use App\Models\HotelDetail;
use App\Models\Policy;
use App\Models\FlightDetail;
use App\Models\DayWiseDetail;
use App\Models\InclusionExclusion;
use App\Models\TermsCondition;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\TermsAndConditions;
use App\Models\AllPolicy;
use App\Models\InclusionAndExclusion;
use App\Models\Payment;
use App\Models\Leads;
use App\Models\Str;
use Illuminate\Http\Request;

class CreateItineraryController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function InclusionExclusionCreate()
     {
       return view ('admin.termpolicyinclusion.inclusion_exclusion_create');
    }

     public function TermsConditionCreate()
     {
       return view ('admin.termpolicyinclusion.terms_condition_create');
    }

    public function AllPolicy()
     {
       return view ('admin.termpolicyinclusion.allpolicy_create');
    }

     public function InclusionExclusionStore(Request $request)
     {
       $request->validate([
        'inclusion_exclusion' => 'required',
       ]);

       InclusionAndExclusion::create([
        'inclusion_exclusion' => $request->inclusion_exclusion,
       ]);

       return redirect()->route('inclusionexclusion.create')->with('success', 'Inclusion and Exclusion created successfully.');
    }


    public function TermsConditionStore(Request $request)
    {
      $request->validate([
       'terms_conditions' => 'required',
      ]);

      TermsAndConditions::create([
       'terms_and_conditions' => $request->terms_conditions,
      ]);
      return redirect()->route('termscondition.create')->with('success', 'Terms and Conditions created successfully.');
   }


   public function AllPolicyStore(Request $request)
   {
     $request->validate([

      'cancellation_policy' => 'required',
      'payment_policy' => 'required',
     ]);

     AllPolicy::create([

      'cancellation_policy' => $request->cancellation_policy,
      'payment_policy' => $request->payment_policy,
     ]);
     return redirect()->route('all.policy')->with('success', 'Terms and Conditions created successfully.');
  }



    public function CreateItinerary($lead_id)

    {
        $leads = Leads::findOrFail($lead_id);
        $inclusionsexclusions = InclusionAndExclusion::orderBy('id', 'asc')->get();
        $termsconditions = TermsAndConditions::orderBy('id', 'asc')->get();
        $policies = AllPolicy::orderBy('id', 'asc')->get();
        return view ('admin.itinerary.create_itinerary',compact('inclusionsexclusions','termsconditions','policies','leads'));
    }


      public function ViewItinerary(Request $request, $lead_id)
            {
                $search = $request->input('search'); // search input le rahe hain

                if ($search) {
                    // multiple cities ko array me convert kar rahe (comma se split)
                    $cities = array_map('trim', explode(',', $search));

                    $itineraries = TravelDetail::whereHas('hotelDetails', function ($query) use ($cities) {
                        $query->where(function ($q) use ($cities) {
                            foreach ($cities as $city) {
                                $q->orWhere('city_name', 'LIKE', '%' . $city . '%');
                            }
                        });
                    })
                    ->with(['lead', 'hotelDetails'])
                    ->get();

                } else {
                    // agar search blank hai to sabhi itineraries dikhaye
                    $itineraries = TravelDetail::with(['lead', 'hotelDetails'])->get();
                }

                return view('admin.itinerary.itinerary_view', compact('itineraries', 'lead_id'));
   }


        public function ViewAllItinerary(Request $request)
            {
                $search = $request->input('search');

                if ($search) {
                    $cities = array_map('trim', explode(',', $search)); // multiple cities ka array bana rahe

                    $itineraries = TravelDetail::whereHas('hotelDetails', function ($query) use ($cities) {
                        $query->where(function ($q) use ($cities) {
                            foreach ($cities as $city) {
                                $q->orWhere('city_name', 'LIKE', '%' . $city . '%');
                            }
                        });
                    })->with('hotelDetails')->get();

                } else {
                    $itineraries = TravelDetail::with('hotelDetails')->get();
                }

                return view('admin.itinerary.view_all_itineries', compact('itineraries'));
            }



        public function ShowAllItinerary($itinerary_id)
        {
            $itineraries = TravelDetail::with([
                'hotelDetails', 
                'flightDetails', 
                'dayWiseDetails', 
                'inclusionExclusion', 
                'termsCondition', 
                'policy', 
                'payment'
            ])->findOrFail($itinerary_id);

            return view('admin.itinerary.show_all_itineries', compact('itineraries'));
        }





    public function StoreItinerary(Request $request)
{
      $leads = null;

      DB::transaction(function () use ($request , &$leads)  {
        // Travel Detail
     $travel = TravelDetail::create($request->travel_details);

      $leads = $travel->lead_id;

       // Hotel Details
        foreach ($request->hotel_details as $hotel) {
            $travel->hotelDetails()->create($hotel);
        }

        // Flight Details OR Screenshot
        if ($request->hasFile('flight_screenshot')) {

            // File instance lo
            $file = $request->file('flight_screenshot');

            // Unique file name banao
            $filename = time() . '_' . $file->getClientOriginalName();

            // File ko public/images folder me move karo
            $file->move(public_path('images'), $filename);

            // Database me path save karo
            $travel->flightDetails()->create([
                'flight_screenshot' => 'images/' . $filename
            ]);
        }
         else {
            foreach ($request->flight_details as $flight) {
                $travel->flightDetails()->create($flight);
            }
        }
        // Day-wise Details //
        foreach ($request->day_wise_details as $day) {
            $travel->dayWiseDetails()->create($day);
        }

        // Inclusions & Exclusions
            $inclusions = $request->inclusions_exclusions['inclusion'] ?? [];
            $exclusions = $request->inclusions_exclusions['exclusion'] ?? [];

            // Get dynamic added descriptions
            $descriptions = $request->input('additional_description'); // textarea values
            $types = $request->input('additional_description_type');  // array of checkboxes

            if ($descriptions && $types) {
                foreach ($descriptions as $index => $desc) {
                    $typeArray = $types[$index] ?? []; 

                    if (in_array('inclusion', $typeArray)) {
                        $inclusions[] = $desc;
                    }
                    if (in_array('exclusion', $typeArray)) {
                        $exclusions[] = $desc;
                    }
                }
            }

            // Save all to DB
            $max = max(count($inclusions), count($exclusions));

            for ($i = 0; $i < $max; $i++) {
                $travel->inclusionExclusion()->create([
                    'inclusion' => $inclusions[$i] ?? null,
                    'exclusion' => $exclusions[$i] ?? null,
                ]);
            }



        // Terms
        $travel->termsCondition()->create([
            'terms_conditions' => $request->terms_conditions['terms_conditions']
        ]);

        // Policy
        $travel->policy()->create([
            'cancellation_policy' => $request->policy['cancellation_policy'],
            'payment_policy' => $request->policy['payment_policy']
        ]);


           foreach ($request->payment_details as $payment) {
            $travel->payment()->create($payment);
        }

    });
       return redirect()->route('leads.view', $leads)->with('success', 'Itinerary saved!');
     }
    /**
     * Display the specified resource.
     */

    /**
     * Show the form for editing the specified resource.
     */
    public function ItineraryEdit($id)
    {
        $itinerary = TravelDetail::with([
        'hotelDetails',
        'flightDetails',
        'dayWiseDetails',
        'inclusionExclusion',
        'termsCondition',
        'policy',
        'payment'

        ])->findOrFail($id);

        return view('admin.itinerary.edit_itinerary', compact('itinerary'));
    }


    public function update(Request $request, $id)
      {

        $leads = null;
        DB::transaction(function () use ($request, $id, &$leads) {
        $travel = TravelDetail::findOrFail($id);
        $leads = $travel->lead_id;

        // Travel Update
        $travel->update($request->travel_details);

        // Delete Old Hotel/Flight/DayWise/InclusionExclusion
        $travel->hotelDetails()->delete();
        $travel->flightDetails()->delete();
        $travel->dayWiseDetails()->delete();
        $travel->termsCondition()->delete();
        $travel->inclusionExclusion()->delete();
        $travel->policy()->delete();
        $travel->payment()->delete();

        // Re-insert Hotel Details
        foreach ($request->hotel_details as $hotel) {
            $travel->hotelDetails()->create($hotel);
        }

        // Flight
        if ($request->hasFile('flight_screenshot')) {
            $file = $request->file('flight_screenshot');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);

            $travel->flightDetails()->create([
                'flight_screenshot' => 'images/' . $filename
            ]);
        } else {
            foreach ($request->flight_details as $flight) {
                $travel->flightDetails()->create($flight);
            }
        }

        // Day-wise Details
        foreach ($request->day_wise_details as $day) {
         $travel->dayWiseDetails()->create($day);
        }


        // Inclusion/Exclusion 

       $submittedItems = $request->input('inclusions_exclusions', []);

      // Step 1: Old Table Entries Update (Checkbox logic)
         foreach ($submittedItems as $item) {
         $text = $item['text'] ?? null;
         $type = $item['type'] ?? null;

      // अगर ना inclusion checked है, ना exclusion — skip karo (delete already ho gaya hai)
       if (!$type || !$text) {
        continue;
      }

       $travel->inclusionExclusion()->create([
        'inclusion' => $type === 'inclusion' ? $text : null,
        'exclusion' => $type === 'exclusion' ? $text : null,
       ]);
       }

       // Step 2: Additional textarea entries (new rows)
            $additionalDescriptions = $request->input('additional_description', []);
            $additionalTypes = $request->input('additional_description_type', []);

            foreach ($additionalDescriptions as $index => $desc) {
                $types = $additionalTypes[$index] ?? [];

                if (!$desc) {
                    continue; // text blank hai to skip
                }

                if (in_array('inclusion', $types)) {
                    $travel->inclusionExclusion()->create([
                        'inclusion' => $desc,
                        'exclusion' => null,
                    ]);
                }

                if (in_array('exclusion', $types)) {
                    $travel->inclusionExclusion()->create([
                        'inclusion' => null,
                        'exclusion' => $desc,
                    ]);
                }
            }





        // Terms & Policy
        $travel->termsCondition()->create([
            'terms_conditions' => $request->terms_conditions['terms_conditions']
        ]);

        $travel->policy()->create([
            'cancellation_policy' => $request->policy['cancellation_policy'],
            'payment_policy' => $request->policy['payment_policy']
        ]);

        foreach ($request->payment_details as $payment) {
                    $travel->payment()->create($payment);
                }
    });
    return redirect()->route('leads.view', $leads)->with('success', 'Itinerary updated successfully!');
    }

    public function delete($id)
    {    $leads = null;
        DB::transaction(function () use ($id , &$leads) {
            $travel = TravelDetail::findOrFail($id);
            $leads = $travel->lead_id;

            // Related records delete karo
            $travel->hotelDetails()->delete();
            $travel->flightDetails()->delete();
            $travel->dayWiseDetails()->delete();
            $travel->inclusionExclusion()->delete();
            $travel->termsCondition()->delete();
            $travel->policy()->delete();
            $travel->payment()->delete();

            // Main travel record delete karo
            $travel->delete();
        });

    return redirect()->route('leads.view', $leads)->with('success', 'Itinerary deleted successfully!');

    }

    public function ShowItinerary($lead_id, $itinerary_id)
    {
        $itineraries = TravelDetail::with(['hotelDetails', 'flightDetails', 'dayWiseDetails', 'inclusionExclusion', 'termsCondition', 'policy', 'payment'])->where('lead_id', $lead_id)
        ->findOrFail($itinerary_id);

        return view('admin.itinerary.show_itinerary', compact('itineraries', 'lead_id'));
         
    }

    public function EditWithCreateNewItinerary($id, $lead_id)
    {
        $itinerary = TravelDetail::with([
        'hotelDetails',
        'flightDetails',
        'dayWiseDetails',
        'inclusionExclusion',
        'termsCondition',
        'policy',
        'payment'

        ])->findOrFail($id);

        return view('admin.itinerary.edit_with_new_itinerary', compact('itinerary', 'lead_id'));
    }


     public function UpdateWithCreateNewItinerary(Request $request, $id , $lead_id)
{


    DB::transaction(function () use ($request, $id, $lead_id) {

        // 1️⃣ Load old itinerary
        $oldTravel = TravelDetail::with([
            'hotelDetails',
            'flightDetails',
            'dayWiseDetails',
            'inclusionExclusion',
            'termsCondition',
            'policy',
            'payment'
        ])->findOrFail($id);

        // 2️⃣ Create NEW TravelDetail with SAME lead_id
        $newTravel = new TravelDetail($request->travel_details);
        $newTravel->lead_id = $lead_id; // Forcefully set correct lead_id
        $newTravel->save();


        // 3️⃣ Insert Hotel Details
        foreach ($request->hotel_details as $hotel) {
            $newTravel->hotelDetails()->create($hotel);
        }

        // 4️⃣ Insert Flight Details
        if ($request->hasFile('flight_screenshot')) {
            $file = $request->file('flight_screenshot');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);

            $newTravel->flightDetails()->create([
                'flight_screenshot' => 'images/' . $filename
            ]);
        } else {
            foreach ($request->flight_details as $flight) {
                $newTravel->flightDetails()->create($flight);
            }
        }

        // 5️⃣ Insert Day-wise Details
        foreach ($request->day_wise_details as $day) {
         $newTravel->dayWiseDetails()->create($day);
        }
        



        // Inclusion/Exclusion 

        $newTravel->inclusionExclusion()->delete();

       $submittedItems = $request->input('inclusions_exclusions', []);

      // Step 1: Old Table Entries Update (Checkbox logic)
         foreach ($submittedItems as $item) {
         $text = $item['text'] ?? null;
         $type = $item['type'] ?? null;

      // अगर ना inclusion checked है, ना exclusion — skip karo (delete already ho gaya hai)
       if (!$type || !$text) {
        continue;
      }

       $newTravel->inclusionExclusion()->create([
        'inclusion' => $type === 'inclusion' ? $text : null,
        'exclusion' => $type === 'exclusion' ? $text : null,
       ]);
       }

       // Step 2: Additional textarea entries (new rows)
            $additionalDescriptions = $request->input('additional_description', []);
            $additionalTypes = $request->input('additional_description_type', []);

            foreach ($additionalDescriptions as $index => $desc) {
                $types = $additionalTypes[$index] ?? [];

                if (!$desc) {
                    continue; // text blank hai to skip
                }

                if (in_array('inclusion', $types)) {
                    $newTravel->inclusionExclusion()->create([
                        'inclusion' => $desc,
                        'exclusion' => null,
                    ]);
                }

                if (in_array('exclusion', $types)) {
                    $newTravel->inclusionExclusion()->create([
                        'inclusion' => null,
                        'exclusion' => $desc,
                    ]);
                }
            }


               // 7️⃣ Insert Terms & Conditions
              $newTravel->termsCondition()->create([
              'terms_conditions' => $request->terms_conditions['terms_conditions']
             ]);

            // 8️⃣ Insert Policy
            $newTravel->policy()->create([
            'cancellation_policy' => $request->policy['cancellation_policy'],
            'payment_policy' => $request->policy['payment_policy']
            ]);

            // 9️⃣ Insert Payment Details
            foreach ($request->payment_details as $payment) {
            $newTravel->payment()->create($payment);
            }
           });


        return redirect()->route('leads.view', $lead_id)->with('success', 'New Itinerary created successfully!');
         }

         }
