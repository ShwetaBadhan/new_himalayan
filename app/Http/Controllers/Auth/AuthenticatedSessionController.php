<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LeadsAssign;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User;
use App\Models\LeadStatusUpdate;
use Illuminate\Support\Facades\Session;
use App\Models\UserAttendance;
use App\Models\AccountDetails;
use App\Models\InstallmentDetails;
use App\Models\Leads;
use Illuminate\Support\Facades\Http; 


class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }


    public function AdminDashboard(): View
    {
     return view('admin.admin_dashboard.index');
    }

    public function TeamleaderDashboard(): View
    {
     $user = Auth::user(); 
     return view('admin.teamleader.teamleader_dashboard',compact('user'));
    }

    public function EmployeeDashboard(): View
    {
     $user = Auth::user(); 
     return view('admin.employee.employee_dashboard',compact('user'));
    }


    public function AccountDashboard(): View
    {
     return view('admin.account.account_dashboard');
    }


    public function OperationsDashboard(): View
    {
     return view('admin.operations.operations_dashboard');
    }
       
    public function TeamleaderLeads(Request $request)
{
    $userId = auth()->id();   // logged in team leader id
    $userRole = auth()->user()->role;

    $search = $request->input('search');
    $employeeName = $request->input('employee_name');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('last_date');

    // --- Team Leader ko sirf assigned leads + New status
    $query = auth()->user()->leads()
              ->where('status', 'New')
              ->with('users');

    // Search Filter
    if (!empty($search)) {
        $query->where(function ($q) use ($search) {
            $q->where('masked_id', 'like', "%{$search}%")
              ->orWhere('client_name', 'like', "%{$search}%")
              ->orWhere('mobile', 'like', "%{$search}%");
        });
    }

    // Employee Name filter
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

    $leads = $query->orderBy('updated_at', 'desc')->paginate(20);

    // -------------------------------
    // ⭐ IMPORTANT PART  
    // -------------------------------

    if ($userRole == 'admin') {

        // Admin → sab users dekh sakta hai
        $users = User::all();

    } elseif ($userRole == 'team_leader') {

        // Team Leader →

        // 1️⃣ Apne Employees (sirf apni team)
        $teamEmployees = User::where('team_leader_id', $userId)->get();

        // 2️⃣ Saare Team Leaders (assign karne ke liye)
        $allTeamLeaders = User::where('role', 'team_leader')->get();

        // 3️⃣ Merge dono ko ek variable me
        $users = $allTeamLeaders->merge($teamEmployees);
    }

    return view('admin.teamleader.leads_index', compact('leads','users','search','employeeName','fromDate','toDate'
    ));
}






      public function EmployeeLeads(Request $request): View
        {
            $search = $request->input('search');

            $query = auth()->user()->leads()->where('status', 'New')->latest();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('masked_id', 'like', '%' . $search . '%')
                    ->orWhere('client_name', 'like', '%' . $search . '%')
                    ->orWhere('mobile', 'like', '%' . $search . '%');
                });
            }

            $leads = $query->paginate(10);

            return view('admin.employee.leads_index', compact('leads', 'search'));
        }



          public function AccountLeads(Request $request): View
        {
            $search = $request->input('search');

            $query = auth()->user()->leads()->where('status', 'New')->latest();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('masked_id', 'like', '%' . $search . '%')
                    ->orWhere('client_name', 'like', '%' . $search . '%')
                    ->orWhere('mobile', 'like', '%' . $search . '%');
                });
            }

            $leads = $query->paginate(10);

            return view('admin.account.accountant_leads', compact('leads', 'search'));
        }



          public function OperationsLeads(Request $request): View
        {
            $search = $request->input('search');

            $query = auth()->user()->leads()->where('status', 'New')->latest();

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('masked_id', 'like', '%' . $search . '%')
                    ->orWhere('client_name', 'like', '%' . $search . '%')
                    ->orWhere('mobile', 'like', '%' . $search . '%');
                });
            }

            $leads = $query->paginate(10);

            return view('admin.operations.operations_index', compact('leads', 'search'));
        }

    /**
     * Handle an incoming authentication request.
     */
        public function store(LoginRequest $request): RedirectResponse
        {
            // Authenticate the user (Jetstream/Fortify style)
            $request->authenticate();
            $request->session()->regenerate();

            $user = $request->user();

            // Validate optional location inputs
            $request->validate([
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
                'country' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'address' => 'nullable|string|max:2000',
            ]);

            $lat = $request->input('latitude');
            $lng = $request->input('longitude');
            $country = $request->input('country');
            $state = $request->input('state');
            $city = $request->input('city');
            $address = $request->input('address');

            // If client-side reverse geocode failed or empty, try server-side (optional)
            if (($lat && $lng) && empty($address)) {
                try {
                    $googleKey = config('services.google_maps.key');
                    if ($googleKey) {
                        $resp = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
                            'latlng' => $lat . ',' . $lng,
                            'key' => $googleKey,
                        ]);
                        if ($resp->ok()) {
                            $data = $resp->json();
                            if (!empty($data['results'])) {
                                $res = $data['results'][0];
                                $address = $res['formatted_address'] ?? $address;
                                $components = $res['address_components'] ?? [];
                                foreach ($components as $comp) {
                                    if (in_array('locality', $comp['types'] ?? [])) $city = $city ?: $comp['long_name'];
                                    if (in_array('administrative_area_level_1', $comp['types'] ?? [])) $state = $state ?: $comp['long_name'];
                                    if (in_array('country', $comp['types'] ?? [])) $country = $country ?: $comp['long_name'];
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // ignore - not fatal (we'll save what we have)
                }
            }

    // IP address from request (server-side)
    $ip = $request->ip();

    // Create attendance record
    $user->attendances()->create([
        'user_id' => $user->id,
        'name' => $user->name ?? null,
        'date' => now('Asia/Kolkata')->toDateString(),
        'login_time' => now('Asia/Kolkata'),
        'latitude' => $lat,
        'longitude' => $lng,
        'country' => $country,
        'state' => $state,
        'city' => $city,
        'address' => $address,
        'ip_address' => $ip,
    ]);

    // Redirect based on role
    switch ($user->role) {
        case 'admin':
            return redirect('admin/dashboard');
        case 'team_leader':
            return redirect('teamleader/dashboard');
        case 'employee':
            return redirect('employee/dashboard');
        case 'account':
            return redirect('account/dashboard');
        case 'operations':
            return redirect('operations/dashboard');
        default:
            abort(403, 'Unauthorized role.');
    }
}


    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            $attendance = $user->attendances()->latest()->first();

            if ($attendance && is_null($attendance->logout_time)) {
                $attendance->update([
                    'logout_time' => now('Asia/Kolkata'),
                ]);
            }
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
