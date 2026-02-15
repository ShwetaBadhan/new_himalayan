<?php

namespace App\Http\Controllers;

use App\Models\AccountDetails;
use App\Models\InstallmentDetails;
use App\Models\Leads;
use Illuminate\View\View;
use App\Models\User;
use App\Models\TravelDetail;
use Illuminate\Support\Facades\DB;


use App\Models\Payment;

use Illuminate\Http\Request;

class AccountDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function AccountDetails($lead_id, $itinerary_id)
    {
        $leads = Leads::findOrFail($lead_id);
        $itinerary = TravelDetail::findOrFail($itinerary_id);


    // Month and Year separately
    $month = date('m'); // e.g. 07
    $year = date('y');  // e.g. 25

    $monthYear = $month . '-' . $year; // e.g. 07-25

    // Find last invoice of this format
    $lastInvoice = \App\Models\AccountDetails::where('invoice_no', 'LIKE', "$monthYear-%")
                        ->latest('id')
                        ->first();

    if ($lastInvoice && $lastInvoice->invoice_no) {
        $lastNumber = (int) substr($lastInvoice->invoice_no, -4); // extract last 4 digits
        $nextNumber = $lastNumber + 1;
    } else {
        $nextNumber = 1;
    }

    // Final format: 07-25-0001
    $newInvoiceNo = $monthYear . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);


        return view('admin.account.account_details',compact('leads','itinerary','newInvoiceNo'));
    }

      public function AccountDetailsStore(Request $request, $lead_id, $itinerary_id)
    {
        DB::beginTransaction();

        try {

            // ------------ VALIDATION ------------
            $request->validate([
                'invoice_no'           => 'required',
                'installment_title'    => 'required|array',
                'installment_date'     => 'required|array',
                'installment_amount'   => 'required|array',
                'signatory_name'       => 'nullable|string',
            ]);

            // ------------ CREATE ACCOUNT DETAILS ------------
            $account = AccountDetails::create([
                'lead_id'      => $lead_id,
                'itinerary_id' => $itinerary_id,
                'client_name'  => $request->client_name,
                'mobile'       => $request->mobile,
                'email'        => $request->email,
                'invoice_no'   => $request->invoice_no,
                'destination'  => $request->destination,
                'price'        => $request->price,
                'start_date'   => $request->start_date,
                'total_days'   => $request->total_days,
            ]);

            // ------------ CALCULATIONS ------------
            $baseAmount = $request->price ?? 0;
            $tcsAmount  = $baseAmount * 0.05;
            $subTotal   = $baseAmount + $tcsAmount;
            $totalPrice = round($subTotal);

            // ------------ SAVE INSTALLMENTS ------------
            foreach ($request->installment_title as $index => $title) {
                InstallmentDetails::create([
                    'account_detail_id' => $account->id,
                    'lead_id'           => $lead_id,
                    'itinerary_id'      => $itinerary_id,

                    'no_of_installments' => count($request->installment_title),
                    'installment'        => $title,
                    'status'             => 'unpaid',
                    'amount'             => $request->installment_amount[$index],
                    'payment_date'       => $request->installment_date[$index],
                    'notes'              => null,

                    'base_price'         => $baseAmount,
                    'tcs'                => $tcsAmount,
                    'sub_total'          => $subTotal,
                    'total_price'        => $totalPrice,
                ]);
            }

            // ------------ UPDATE LEAD STATUS TO INVOICED ------------
            $lead = Leads::findOrFail($lead_id);
            $lead->status = 'Invoiced';
            $lead->save();

            DB::commit();

            return redirect()
                ->route('invoice.view', $account->id)
                ->with('success', 'Invoice saved & Lead status updated to Invoiced.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


// public function InvoiceView(Request $request): View 
// {
//     $search = $request->input('search');

//     // Load lead + installments both
//     $query = AccountDetails::with(['lead', 'installments']);

//     if (!empty($search)) {
//         $query->whereHas('lead', function ($q) use ($search) {
//             $q->where('masked_id', 'like', '%' . $search . '%')
//               ->orWhere('client_name', 'like', '%' . $search . '%')
//               ->orWhere('mobile', 'like', '%' . $search . '%');
//         });
//     }

//     if (auth()->user()->role !== 'admin') {
//         $userId = auth()->id();
//         $query->whereHas('lead', function ($q) use ($userId) {
//             $q->whereHas('users', function ($q2) use ($userId) {
//                 $q2->where('user_id', $userId);
//             });
//         });
//     }

//     $leads = $query->latest()->paginate(10);

//     return view('admin.account.invoice_view', compact('leads', 'search'));
// }/


public function InvoiceView(Request $request): View 
{
    $userId = auth()->id(); 
    $userRole = auth()->user()->role;

    // 🔍 Search inputs
    $search = $request->input('search');
    $employeeName = $request->input('employee_name');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('last_date');

    // 🧾 Base query: Sirf un leads ko lo jinke AccountDetails (invoices) hain
    $leadsQuery = Leads::with(['accountDetails.installments', 'users'])
                        ->whereHas('accountDetails') // Sirf invoice wali leads
                        ->where('status', 'Invoiced'); // ✅ Invoiced leads

    // 🔍 Search Filter: Lead ID, Name, Mobile
    if (!empty($search)) {
        $leadsQuery->where(function ($q) use ($search) {
            $q->where('masked_id', 'like', '%' . $search . '%')
              ->orWhere('client_name', 'like', '%' . $search . '%')
              ->orWhere('mobile', 'like', '%' . $search . '%');
        });
    }

    // 👨‍💼 Employee Name Filter
    if (!empty($employeeName)) {
        $leadsQuery->whereHas('users', function ($q) use ($employeeName) {
            $q->where('name', 'like', '%' . $employeeName . '%');
        });
    }

    // 📅 Date Filter (created_at ke basis par)
    if (!empty($fromDate) && !empty($toDate)) {
        // Dono date di gayi hain → Range ke andar ke records
        $leadsQuery->whereBetween('created_at', [
            \Carbon\Carbon::parse($fromDate)->startOfDay(),
            \Carbon\Carbon::parse($toDate)->endOfDay(),
        ]);
    } elseif (!empty($fromDate)) {
        // Sirf from_date di gayi hai → Usi date ke records
        $leadsQuery->whereDate('created_at', $fromDate);
    } elseif (!empty($toDate)) {
        // Sirf last_date di gayi hai → Usi date ke records
        $leadsQuery->whereDate('created_at', $toDate);
    }

    // 👤 Role-wise filtering (Admin aur Account ko chhodkar)
    if (!in_array($userRole, ['admin', 'account'])) {
        $leadsQuery->whereHas('users', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        });
    }

    // 📄 Pagination with ordering
    $leads = $leadsQuery->orderBy('updated_at', 'desc')->paginate(10);

    // 👥 Dropdown ke liye users
    $users = User::whereIn('role', ['team_leader', 'employee'])->get();

    return view('admin.account.invoice_view', compact(
        'leads', 'users', 'search', 'employeeName', 'fromDate', 'toDate'
    ));
}




    /**
     * Display the specified resource.
     */
    public function show(AccountDetails $accountDetails)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccountDetails $accountDetails)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccountDetails $accountDetails)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccountDetails $accountDetails)
    {
        //
    }
}
