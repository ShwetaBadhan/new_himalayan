<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use App\Models\InstallmentDetails;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\LeadsAssign;
use App\Models\TravelDetail;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\LeadStatusUpdate;
use App\Models\AccountDetails;
use Illuminate\Support\Facades\Session;
use App\Imports\LeadsImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LeadsTemplateExport;
use App\Exports\LeadsExport;

class LeadsController extends Controller
{

   public function ShowWorkingPeople()
    {
        $users = User::whereIn('role', ['team_leader', 'employee'])->get();
        return view('admin.leads.show_working_people',compact('users'));
       
   }

     public function UserTarget(Request $request, $id)
    {
     $user = User::findOrFail($id);
     $user->target = $request->target;
     $user->save();

    return back()->with('success', 'New target set successfully!');
}


    public function UsersEdit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.leads.edit_user', compact('user'));
    }

   public function UsersUpdate(Request $request, $id) 
{
    $user = User::findOrFail($id);

    // Password ko optional banao
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'phone' => 'required|string|max:15',
        'password' => 'nullable|string|min:8', // ✅ change here
        'role' => 'required|in:team_leader,employee,account,operations',
    ]);

    // Basic fields
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->role = $request->role;

    // ✅ Agar naya password diya gaya hai tabhi update karo
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return redirect()->route('show.working.people')->with('success', 'User updated successfully');
}


   public function DeleteWorkingPeople($id)
   {
    $user = User::findOrFail($id);

    if (in_array($user->role, ['team_leader', 'employee'])) {
       $user->delete();
       return redirect()->back()->with('success', 'User deleted successfully.');
    }
    return redirect()->back()->with('error', 'You cannot delete this user.');
}

  public function CreateLeads(Request $request)
{
    $userId = auth()->id();
    $userRole = auth()->user()->role;

    // 🧾 Inputs le lo
    $search = $request->input('search');
    $employeeName = $request->input('employee_name');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('last_date');

    // 🧩 Base Query
    $query = Leads::with('users', 'statusUpdates')
                ->where('status', 'New')
                ->latest();

    // 🔍 Search filter (Lead ID, Client Name, Mobile)
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('masked_id', 'like', '%' . $search . '%')
              ->orWhere('client_name', 'like', '%' . $search . '%')
              ->orWhere('mobile', 'like', '%' . $search . '%');
        });
    }

    // 👨‍💼 Employee/Team Leader name filter
    if (!empty($employeeName)) {
        $query->whereHas('users', function ($q) use ($employeeName) {
            $q->where('name', 'like', '%' . $employeeName . '%');
        });
    }

    // 📅 Date Filter (created_at ke basis par)
    if (!empty($fromDate) && !empty($toDate)) {
        // Dono date di gayi → range ke records
        $query->whereBetween('created_at', [
            \Carbon\Carbon::parse($fromDate)->startOfDay(),
            \Carbon\Carbon::parse($toDate)->endOfDay(),
        ]);
    } elseif (!empty($fromDate)) {
        // Sirf from_date di gayi → usi din ke records
        $query->whereDate('created_at', $fromDate);
    } elseif (!empty($toDate)) {
        // Sirf to_date di gayi → usi din ke records
        $query->whereDate('created_at', $toDate);
    }

    // 👤 Role-based filter (Admin ke alawa)
    if ($userRole !== 'admin') {
        $query->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    // 📄 Pagination
    $leads = $query->paginate(20);

    // 🧑‍💼 Dropdown list (Team Leaders + Employees)
    $users = User::whereIn('role', ['team_leader', 'employee'])->get();

    return view('admin.leads.create_leads', compact(
        'leads', 'users', 'search', 'employeeName', 'fromDate', 'toDate'
    ));
}



   /**
     * Show the form for creating a new resource.
     */
    public function LeadStore(Request $request)
{
    $request->validate([
        'client_name'  => 'required|string|max:255',
        'client_type'  => 'nullable|string|max:255',
        'mobile'       => 'required|string|max:15',
        'email' => 'nullable|email',
        'destination'  => 'required|string|max:255',
        'travel_month' => 'nullable|string|max:50',
        'from_date'    => 'nullable|date',
        'last_date'    => 'nullable|date|after_or_equal:from_date',
        'adult'        => 'nullable|integer|min:0',
        'child'        => 'nullable|integer|min:0',
        'infant'       => 'nullable|integer|min:0',
        'lead_source'  => 'nullable|string|max:255',
        'priority'     => 'nullable|string|max:50',
        'service'      => 'nullable|string|max:255',
        'remarks'      => 'nullable|string',
        
    ]);

        $lead = Leads::create([
        'client_type'  => $request->client_type,
        'mobile'       => $request->mobile,
        'email'        => $request->email,
        'client_name'  => $request->client_name,
        'destination'  => $request->destination,
        'travel_month' => $request->travel_month,
        'from_date'    => date('Y-m-d', strtotime($request->from_date)),
        'last_date'    => date('Y-m-d', strtotime($request->last_date)),
        'adult'        => $request->adult,
        'child'        => $request->child,
        'infant'       => $request->infant,
        'lead_source'  => $request->lead_source,
        'priority'     => $request->priority,
        'service'      => $request->service,
        'remarks'      => $request->remarks,
       
        
    ]);

 //   Step 2: Ab masked_id generate karke save karo
    do {
        $maskedId = mt_rand(100000, 999999); // 6-digit number
    } while (Leads::where('masked_id', $maskedId)->exists());

    $lead->masked_id = $maskedId;
    $lead->save();


    $lead->users()->attach($request->user_ids);
    return redirect()->back()->with('success', 'Your lead has been successfully Added!');

}


      public function ImportLeads(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls'
        ]);

        Excel::import(new LeadsImport, $request->file('file'));

        return back()->with('success', 'Leads imported successfully!');
    }

    public function LeadsExport()
    {
        return Excel::download(new LeadsTemplateExport, 'leads_template.xlsx');
    }

public function moveLead(Request $request, $id)
{
    $lead = Leads::findOrFail($id);
    $action = $request->input('action');

      // Status update logic
       if ($action == 'active') {
        $lead->status = 'Active';
        } elseif ($action == 'not_connected') {
            $lead->status = 'Not Connected';
        } elseif ($action == 'cancelled') {
             $lead->status = 'Cancelled';
        } 
        elseif ($action == 'invoiced') {
             $lead->status = 'Invoiced';
        }
        else {
         return back()->with('error', 'Invalid action.');
        }

        $lead->save();

        return redirect()->back()->with('success', 'Lead status updated successfully!');
        }



public function showActiveLeads(Request $request)
{
    $userId = auth()->id();
    $userRole = auth()->user()->role;

    $search = $request->input('search');
    $employeeName = $request->input('employee_name');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('last_date');

    // --- Base query → sirf Active Leads
    $query = Leads::with('users')->where('status', 'Active');

    // --- Search filter
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('masked_id', 'like', "%{$search}%")
              ->orWhere('client_name', 'like', "%{$search}%")
              ->orWhere('mobile', 'like', "%{$search}%");
        });
    }

    // --- Employee name filter
    if (!empty($employeeName)) {
        $query->whereHas('users', function ($q) use ($employeeName) {
            $q->where('name', 'like', "%{$employeeName}%");
        });
    }

    // --- Date filter
    if (!empty($fromDate) && !empty($toDate)) {
        $query->whereBetween('created_at', [
            \Carbon\Carbon::parse($fromDate)->startOfDay(),
            \Carbon\Carbon::parse($toDate)->endOfDay(),
        ]);
    } elseif (!empty($fromDate)) {
        $query->whereDate('created_at', $fromDate);
    } elseif (!empty($toDate)) {
        $query->whereDate('created_at', $toDate);
    }

    // --- Team Leader / Employee Filtering
    if ($userRole !== 'admin') {
        // Team Leader ko sirf uski assigned leads hi dikhni chahiye
        $query->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    $leads = $query->orderBy('updated_at', 'desc')->paginate(20);

    // ======================================================
    // 🔥 MOST IMPORTANT PART
    // TeamLeaderLeads() jaisa hi logic
    // ======================================================

            if ($userRole == 'admin') {

                $users = User::whereIn('role', ['team_leader', 'employee'])->get();

            } elseif ($userRole == 'team_leader') {

                $teamEmployees = User::where('team_leader_id', $userId)->get();
                $allTeamLeaders = User::where('role', 'team_leader')->get();
                $users = $allTeamLeaders->merge($teamEmployees);

            } else {
                // Employee login → Users list not required
                $users = collect();
            }


    return view('admin.leads.active_leads', compact(
        'leads',
        'users',
        'search',
        'employeeName',
        'fromDate',
        'toDate'
    ));
}





public function showNotConnectedLeads(Request $request)
{
    $userId = auth()->id();
    $userRole = auth()->user()->role;

    // Inputs
    $search = $request->input('search');
    $employeeName = $request->input('employee_name');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('last_date');

    // Base query
    $query = Leads::with('users')->where('status', 'Not Connected');

    // Search Filter
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('masked_id', 'like', "%{$search}%")
              ->orWhere('client_name', 'like', "%{$search}%")
              ->orWhere('mobile', 'like', "%{$search}%");
        });
    }

    // Employee / Team Leader Filter
    if (!empty($employeeName)) {
        $query->whereHas('users', function ($q) use ($employeeName) {
            $q->where('name', 'like', "%{$employeeName}%");
        });
    }

    // Date Filter
    if (!empty($fromDate) && !empty($toDate)) {

        $query->whereBetween('created_at', [
            \Carbon\Carbon::parse($fromDate)->startOfDay(),
            \Carbon\Carbon::parse($toDate)->endOfDay(),
        ]);

    } elseif (!empty($fromDate)) {

        $query->whereDate('created_at', $fromDate);

    } elseif (!empty($toDate)) {

        $query->whereDate('created_at', $toDate);
    }

    // Role-based filtering
    if ($userRole !== 'admin') {
        // Team leader ko sirf uski lead dikhegi
        $query->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    // Pagination
    $leads = $query->orderBy('updated_at', 'desc')->paginate(20);

    // ------------------------------------------------
    // ⭐ USERS DROPDOWN (TeamleaderLeads जैसा hi)
    // ------------------------------------------------

    if ($userRole == 'admin') {

        // Admin → sab dekh sakta hai
        $users = User::whereIn('role', ['team_leader', 'employee'])->get();

    } elseif ($userRole == 'team_leader') {

        // 1️⃣ Team Leader ke employees (sirf uski team)
        $teamEmployees = User::where('team_leader_id', $userId)->get();

        // 2️⃣ Saare team leaders (assign karne ke liye)
        $allTeamLeaders = User::where('role', 'team_leader')->get();

        // 3️⃣ Final merge
        $users = $allTeamLeaders->merge($teamEmployees);
    }
    else {
                // Employee login → Users list not required
                $users = collect();
            }

    return view('admin.leads.not_connected_leads', compact(
        'leads',
        'users',
        'search',
        'employeeName',
        'fromDate',
        'toDate'
    ));
}




       public function showCancelledLeads(Request $request) 
{
    $userId = auth()->id();
    $userRole = auth()->user()->role;

    // Inputs
    $search = $request->input('search');
    $employeeName = $request->input('employee_name');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('last_date');

    // -------------------------------------------
    // Step 1: Base Query (Cancelled Leads)
    // -------------------------------------------
    $query = Leads::with('users')->where('status', 'Cancelled');

    // -------------------------------------------
    // Step 2: Team Leader → sirf uski assigned leads hi dekh sake
    // -------------------------------------------
    if ($userRole == 'team_leader') {
        $query->whereHas('users', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        });
    }

    // -------------------------------------------
    // Step 3: Search Filter
    // -------------------------------------------
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('masked_id', 'like', "%{$search}%")
              ->orWhere('client_name', 'like', "%{$search}%")
              ->orWhere('mobile', 'like', "%{$search}%");
        });
    }

    // -------------------------------------------
    // Step 4: Employee Name Filter
    // -------------------------------------------
    if (!empty($employeeName)) {
        $query->whereHas('users', function ($q) use ($employeeName) {
            $q->where('name', 'like', "%{$employeeName}%");
        });
    }

    // -------------------------------------------
    // Step 5: Date Filter
    // -------------------------------------------
    if (!empty($fromDate) && !empty($toDate)) {
        $query->whereBetween('created_at', [
            \Carbon\Carbon::parse($fromDate)->startOfDay(),
            \Carbon\Carbon::parse($toDate)->endOfDay(),
        ]);
    } elseif (!empty($fromDate)) {
        $query->whereDate('created_at', $fromDate);
    } elseif (!empty($toDate)) {
        $query->whereDate('created_at', $toDate);
    }

    // -------------------------------------------
    // Step 6: Pagination
    // -------------------------------------------
    $leads = $query->orderBy('updated_at', 'desc')->paginate(20);

    // -------------------------------------------
    // ⭐⭐ Step 7: Users List (Same as TeamleaderLeads)
    // -------------------------------------------
    if ($userRole == 'admin') {

        // Admin → sabhi users
        $users = User::all();

    } elseif ($userRole == 'team_leader') {

        // 1️⃣ Team Leader ke employees (sirf uski team)
        $teamEmployees = User::where('team_leader_id', $userId)->get();

        // 2️⃣ Saare Team Leaders
        $allTeamLeaders = User::where('role', 'team_leader')->get();

        // 3️⃣ Merge (TeamleaderLeads jaisa)
        $users = $allTeamLeaders->merge($teamEmployees);
    } else {
                // Employee login → Users list not required
                $users = collect();
            }

    return view('admin.leads.cancelled_leads', compact(
        'leads', 'users', 'search', 'employeeName', 'fromDate', 'toDate'
    ));
}




  public function ConfirmedLeads()
  {
    $userId = auth()->id(); // Logged-in user ka ID
    $userRole = auth()->user()->role; // Role le rahe hain

    // Agar role 'admin' ya 'account' dono me se koi bhi hai
    if (in_array($userRole, ['admin', 'account'])) {
        // Saare confirmed leads dikhao
        $leads = Leads::where('status', 'Confirmed')
                      ->orderBy('updated_at', 'desc')
                      ->paginate(20);
    } else {
        // Baaki users ke liye sirf unke assigned leads
        $leads = Leads::where('status', 'Confirmed')
                      ->whereHas('users', function ($query) use ($userId) {
                          $query->where('user_id', $userId);
                      })
                      ->orderBy('updated_at', 'desc')
                      ->paginate(20);
    }

    $users = User::all();

    return view('admin.leads.confirmed_leads', compact('leads', 'users'));
}





public function assignLead(Request $request, $lead_id)
{
    $request->validate([
        'user_ids' => 'required|array',
        'user_ids.*' => 'exists:users,id',
    ]);


    $lead = Leads::findOrFail($lead_id);

    $lead->users()->attach($request->user_ids);

    return redirect()->back()->with('success', 'Lead assigned successfully!');
}


    public function LeadsEdit($id)
    {
        $lead = Leads::findOrFail($id);
        return view('admin.leads.edit_leads', compact('lead'));
    }


    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, $id)
{
    $lead = Leads::findOrFail($id);

    $request->validate([
        'client_name'   => 'required|string|max:255',
        'mobile'        => 'required|digits:10',
        'email'         => 'nullable|email',
        'client_type'   => 'nullable|string',
        'travel_month'  => 'nullable|string',
        'from_date'     => 'nullable|date',
        'last_date'     => 'nullable|date',
        'adult'         => 'nullable|integer|min:1',
        'child'         => 'nullable|integer|min:0',
        'infant'        => 'nullable|integer|min:0',
        'lead_source'   => 'nullable|string',
        'priority'      => 'nullable|string',
        'service'       => 'nullable|string',
        'remarks'       => 'nullable|string',
        'destination'   => 'required|string',
    ]);

    $lead->client_type  = $request->client_type;
    $lead->mobile       = $request->mobile;
    $lead->email        = $request->email;
    $lead->client_name  = $request->client_name;
    $lead->destination  = $request->destination;
    $lead->travel_month = $request->travel_month;
    $lead->from_date    = $request->from_date;
    $lead->last_date    = $request->last_date;
    $lead->adult        = $request->adult;
    $lead->child        = $request->child;
    $lead->infant       = $request->infant;
    $lead->lead_source  = $request->lead_source;
    $lead->priority     = $request->priority;
    $lead->service      = $request->service;
    $lead->remarks      = $request->remarks;

    $lead->save();

    return redirect()->back()->with('success', 'Your lead has been successfully updated!');
}




    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        Leads::findOrFail($id)->delete();
        return redirect()->route('create.leads')->with('success', 'Lead deleted successfully!');
    }




           public function showAssignForm(Request $request)
            {
                $employees = User::where('role', 'employee')->get();
                $teamLeaders = User::where('role', 'team_leader')->get();

                $assignedEmployees = User::where('role', 'employee')
                    ->whereNotNull('team_leader_id')
                    ->with('teamLeader')
                    ->get();

          return view('admin.assign_employee.employee_assign', compact('employees','teamLeaders','assignedEmployees'
          ));
           
        }      


            public function assignEmployee(Request $request)
            {
                $request->validate([
                'employee_id' => 'required|exists:users,id',
                'team_leader_id' => 'required|exists:users,id',
                ]);

                $employee = User::find($request->employee_id);
                $employee->team_leader_id = $request->team_leader_id;
                $employee->save();

                return redirect()->route('employee.assign.form', ['employee_id' => $request->employee_id]);
            }

            public function deleteAssignment($id)
            {
                $employee = User::findOrFail($id);

                // Team leader se unassign karna
                $employee->team_leader_id = null;
                $employee->save();

                return redirect()->back()->with('success', 'Employee unassigned successfully.');
            }


            public function Leadview($id)
            {
                $leads = Leads::findOrFail($id);

                // Related Itineraries
                $itineraries = TravelDetail::with([
                    'hotelDetails',
                    'flightDetails',
                    'dayWiseDetails',
                    'inclusionExclusion',
                    'termsCondition',
                    'policy',
                    'payment'
                ])->where('lead_id', $id)->get();

                // Related status updates
                $statuses = LeadStatusUpdate::with('user')
                    ->where('lead_id', $id)
                    ->orderBy('created_at', 'desc')
                    ->get();

             // 🧾 Related Invoice (Account Details)
            $invoice = null;

            if (in_array(auth()->user()->role, ['admin', 'account'])) {
                $invoice = AccountDetails::with('installments')
                    ->where('lead_id', $id)
                    ->latest()
                    ->first();
            }

            return view('admin.leads.leads_view', compact('leads', 'itineraries', 'statuses', 'invoice'));
        }


            public function Leaditineraryview($id, $itinerary_id)
            {
                // Lead ki detail fetch karo//
                $leads = Leads::findOrFail($id);

            // Usi lead_id se related itineraries fetch karo (relations ke saath)//
                $itineraries = TravelDetail::with([
                    'hotelDetails',
                    'flightDetails',
                    'dayWiseDetails',
                    'inclusionExclusion',
                    'termsCondition',
                    'policy',
                    'payment'
                ])->where('lead_id', $id)->where('id', $itinerary_id)->get();

                // View me dono pass karo//
                return view('admin.leads.leads_itinerary_view', compact('leads', 'itineraries'));
            }

            public function StatusStore(Request $request, Leads $lead)
            {
                $request->validate([
                    'status' => 'required|string|max:1000',
                ]);

                LeadStatusUpdate::create([
                    'lead_id' => $lead->id,
                    'user_id' => auth()->id(),
                    'status' => $request->status,
                ]);

                return back()->with('success','Status updated successfully!');
            }


            public function InstallmentStatus(Request $request, $id)
            {
                $installment = InstallmentDetails::findOrFail($id);

                // Dropdown se status update karna
                $installment->status = $request->input('status');
                $installment->save();

                // ✅ Agar status 'paid' hua
                if ($installment->status === 'paid') {
                    $lead = Leads::find($installment->lead_id);

                    if ($lead && $lead->status !== 'Confirmed') {
                        $lead->status = 'Confirmed';
                        $lead->save();
                    }    }

                // Baaki case me wahi page par raho
                return back()->with('success', 'Installment status updated successfully.');
            }




          public function exportByStatus(Request $request, $status)
{
            // 🔹 Filters le lo
            $filters = [
                'search' => $request->input('search'),
                'employee_name' => $request->input('employee_name'),
                'from_date' => $request->input('from_date'),
                'to_date' => $request->input('to_date'),
            ];

            $fileName = 'leads_' . strtolower($status) . '.xlsx';

            // 🔹 Excel export with filters
            return Excel::download(new LeadsExport($status, $filters), $fileName);
        }



}
