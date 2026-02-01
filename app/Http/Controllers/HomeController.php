<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Doctor;
use App\Models\Hospital;
use Auth, DB, Hash, Redirect, Session;
use App\Models\PatientBooking;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->type == 'Admin') {
            return redirect()->route('admin.home');
        } else if (auth()->user()->type == 'Hospital') {
            return redirect()->route('hospital.home');
        } else if (auth()->user()->type == 'Agent') {
            return redirect()->route('agent.home');
        } else if (auth()->user()->type == 'User') {
            return redirect()->route('user.home');
        } else {
            return redirect()->route('home');
        }
        return view('home');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function adminHome()
    {
        $data = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
                ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
                ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
                ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name','appointment_datetime')
                // ->where(function ($query) {                    
                //     $query->where('patient_bookings.agent_id', Auth::user()->agent_id);
                // })
                ->where('hospitals.is_deleted', 0)
                ->where('patient_bookings.is_deleted', 0)
                ->orderby('patient_bookings.appointment_datetime', 'desc')
                ->get();

          

            // OPD (only patients with OPD and no PACKAGE)
            $hospitalList = Hospital::select(
                    'hospitals.id',
                    'hospitals.name',
                    DB::raw('COUNT(DISTINCT pb.id) AS total_opd')
                )
                ->join('patient_bookings as pb', function ($join) {
                    $join->on('pb.hospital_id', '=', 'hospitals.id')
                         ->where('pb.is_deleted', 0);
                })
                // must have an OPD bill
                ->join('tbl_billing as opd', function ($join) {
                    $join->on('opd.patient_id', '=', 'pb.id')
                         ->where('opd.type', 'OPD')
                         ->where('opd.is_cancel', 0);
                })
                // and must NOT have a PACKAGE bill
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                      ->from('tbl_billing as pkg')
                      ->whereColumn('pkg.patient_id', 'pb.id')
                      ->where('pkg.type', 'PACKAGE')
                      ->where('pkg.is_cancel', 0);
                })
                ->where('hospitals.is_deleted', 0)
                ->groupBy('hospitals.id', 'hospitals.name')
                ->get();


            // IPD (PACKAGE)
            $ipdList = Hospital::select(
                    'hospitals.id',
                    'hospitals.name',
                    DB::raw('COUNT(DISTINCT pb.id) AS total_ipd')
                )
                ->join('patient_bookings as pb', function ($join) {
                    $join->on('pb.hospital_id', '=', 'hospitals.id')
                         ->where('pb.is_deleted', 0);
                })
                ->join('tbl_billing as pkg', function ($join) {
                    $join->on('pkg.patient_id', '=', 'pb.id')
                         ->where('pkg.type', 'PACKAGE')
                         ->where('pkg.is_cancel', 0);
                })
                ->where('hospitals.is_deleted', 0)
                ->groupBy('hospitals.id', 'hospitals.name')
                ->get(); 

            $hospitalList = Hospital::select(
                            'hospitals.id',
                            'hospitals.name',
                            DB::raw("COUNT(DISTINCT CASE WHEN pb.stage_status = 'OPD' THEN pb.id END) as total_opd"),
                            DB::raw("COUNT(DISTINCT CASE WHEN pb.stage_status = 'IPD' THEN pb.id END) as total_ipd"),
                            DB::raw("COUNT(DISTINCT CASE WHEN pb.stage_status = 'Discharge' THEN pb.id END) as total_discharge"),
                            DB::raw("COUNT(DISTINCT CASE WHEN pb.stage_status = 'Final' THEN pb.id END) as total_final")
                        )
                        ->leftJoin('patient_bookings as pb', function ($join) {
                            $join->on('pb.hospital_id', '=', 'hospitals.id')
                                 ->where('pb.is_deleted', 0);
                        })
                        ->where('hospitals.is_deleted', 0)
                        ->groupBy('hospitals.id', 'hospitals.name')
                        ->get();

                    // Summary Totals for top-level dashboard cards (Optional but recommended)
                    $totals = PatientBooking::where('is_deleted', 0)
                        ->selectRaw("
                            COUNT(CASE WHEN stage_status = 'OPD' THEN 1 END) as opd,
                            COUNT(CASE WHEN stage_status = 'IPD' THEN 1 END) as ipd,
                            COUNT(CASE WHEN stage_status = 'Discharge' THEN 1 END) as discharge,
                            COUNT(CASE WHEN stage_status = 'Final' THEN 1 END) as final
                        ")
                        ->first();
 
                
            return view('dashboards.admin_dashboard', compact('data','hospitalList', 'ipdList','totals'));
    }

    public function hospitalDetail($id,$vtype=null)
    {
        $data = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
                ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
                ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
                ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name','appointment_datetime')
                // ->where(function ($query) {                    
                //     $query->where('patient_bookings.agent_id', Auth::user()->agent_id);
                // })
                ->where('hospitals.is_deleted', 0)
                ->where('patient_bookings.stage_status', $vtype)
                ->where('patient_bookings.is_deleted', 0)
                ->where('patient_bookings.hospital_id', $id)
                ->orderby('patient_bookings.appointment_datetime', 'desc')
                ->get(); 
                
        return view('dashboards.hospital_wise_patient', compact('data'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function agentHome()
    {
        $data = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
                ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
                ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
                ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name','appointment_datetime')
                ->where(function ($query) {                    
                    $query->where('patient_bookings.agent_id', Auth::user()->agent_id);
                })
                ->where('hospitals.is_deleted', 0)
                ->where('patient_bookings.is_deleted', 0)
                ->orderby('patient_bookings.appointment_datetime', 'desc')
                ->get();
        return view('dashboards.admin_dashboard', compact('data'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function hospitalHome()
    {
        $data = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
                ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
                ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
                ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name','appointment_datetime')
                ->where(function ($query) {                    
                    $query->where('patient_bookings.hospital_id', Auth::user()->hospital_id);
                })
                ->where('hospitals.is_deleted', 0)
                ->where('patient_bookings.is_deleted', 0)
                ->orderby('patient_bookings.appointment_datetime', 'desc')
                ->get();

        // OPD (only patients with OPD and no PACKAGE)
            $hospitalList = Hospital::select(
                    'hospitals.id',
                    'hospitals.name',
                    DB::raw('COUNT(DISTINCT pb.id) AS total_opd')
                )
                ->join('patient_bookings as pb', function ($join) {
                    $join->on('pb.hospital_id', '=', 'hospitals.id')
                         ->where('pb.is_deleted', 0);
                })
                // must have an OPD bill
                ->join('tbl_billing as opd', function ($join) {
                    $join->on('opd.patient_id', '=', 'pb.id')
                         ->where('opd.type', 'OPD')
                         ->where('opd.is_cancel', 0);
                })
                // and must NOT have a PACKAGE bill
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                      ->from('tbl_billing as pkg')
                      ->whereColumn('pkg.patient_id', 'pb.id')
                      ->where('pkg.type', 'PACKAGE')
                      ->where('pkg.is_cancel', 0);
                })
                ->where(function ($query) {                    
                    $query->where('pb.hospital_id', Auth::user()->hospital_id);
                })
                ->where('hospitals.is_deleted', 0)
                ->groupBy('hospitals.id', 'hospitals.name')
                ->get();


            // IPD (PACKAGE)
            $ipdList = Hospital::select(
                    'hospitals.id',
                    'hospitals.name',
                    DB::raw('COUNT(DISTINCT pb.id) AS total_ipd')
                )
                ->join('patient_bookings as pb', function ($join) {
                    $join->on('pb.hospital_id', '=', 'hospitals.id')
                         ->where('pb.is_deleted', 0);
                })
                ->join('tbl_billing as pkg', function ($join) {
                    $join->on('pkg.patient_id', '=', 'pb.id')
                         ->where('pkg.type', 'PACKAGE')
                         ->where('pkg.is_cancel', 0);
                })
                ->where(function ($query) {                    
                    $query->where('pb.hospital_id', Auth::user()->hospital_id);
                })
                ->where('hospitals.is_deleted', 0)
                ->groupBy('hospitals.id', 'hospitals.name')
                ->get(); 

        return view('dashboards.admin_dashboard', compact('data', 'hospitalList','ipdList'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function userHome()
    {
        $data = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
                ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
                ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
                ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name','appointment_datetime')
                ->where(function ($query) {                    
                    $query->where('patient_bookings.created_user_id', Auth::user()->created_user_id);
                })
                ->where('hospitals.is_deleted', 0)
                ->where('patient_bookings.is_deleted', 0)
                ->orderby('patient_bookings.appointment_datetime', 'desc')
                ->get();
        return view('dashboards.admin_dashboard', compact('data'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getChangePassword()
    {
        return view('commons.change_password');
    }

    public function postChangePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
            'actual_password' => $request->new_password,
        ]);

        return back()->with('status', 'Password changed successfully.');
    }

    public function getStatesByCountryID(Request $request)
    {
        $states = DB::table('states')->select('id', 'name')->where('country_id', $request->country_id)->where('is_deleted', 0)->orderBy('name', 'ASC')->get();

        return response()->json(['states' => $states]);
    }

    public function getPackagesByHospitalID(Request $request)
    {
        $packages = Package::select('id', 'name', 'rate')->where('hospital_id', $request->hospital_id)->where('is_deleted', 0)->orderBy('name', 'ASC')->get();

        return response()->json(['packages' => $packages]);
    }

    public function getDoctorsByHospitalID(Request $request)
    {
        $doctors = Doctor::select('id', 'name')->where('hospital_id', $request->id)->where('is_deleted', 0)->orderBy('name', 'ASC')->get();

        return response()->json($doctors);
    }

    public function getDoctorsByPackageID(Request $request)
    {
        $doctors = [];
        $package = Package::select('doctor_ids', 'rate')->where('id', $request->package_id)->first();
        if ($package && $package->doctor_ids) {
            $doctors = Doctor::select('id', 'name')->where('id', explode(',', $package->doctor_ids))->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
        }

        return response()->json(['package' => $package, 'doctors' => $doctors]);
    }



    /**
     * Write code on Method
     *
     * @return response()
     */
    public function logout()
    {
        if (Auth::user()->type == 'User') {
            Session::flush();
            Auth::logout();

            return redirect()->route('web.hospitals');
        } else {
            Session::flush();
            Auth::logout();

            return redirect()->route('login');
        }
    }
}
