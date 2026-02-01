<?php

namespace App\Http\Controllers;

use App\Models\PatientBooking;
use App\Models\PatientBilling;
use App\Models\PatientReceipt;
use App\Models\Package;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\PatientBookingStoreRequest;
use App\Http\Requests\PatientBookingUpdateRequest;

use Auth, DB, DataTables;
use Carbon\Carbon;

class PatientBookingController extends Controller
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
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
                ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
                ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
                ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name')
                ->where(function ($query) {
                    if (Auth::user()->type == 'Hospital') {
                        $query->where('patient_bookings.hospital_id', Auth::user()->hospital_id);
                    } elseif (Auth::user()->type == 'Agent') {
                        $query->where('patient_bookings.agent_id', Auth::user()->agent_id);
                    } elseif (Auth::user()->type == 'User') {
                        $query->where('patient_bookings.created_user_id', Auth::user()->id);
                    }
                })
                ->where('hospitals.is_deleted', 0)
                ->where('patient_bookings.is_deleted', 0)
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    if (Auth::user()->type == 'Admin') {
                        $edit_url = route('patient-bookings.edit', $row->id);
                        $show_url = route('patient-bookings.show', $row->id);
                        $delete_url = route('patient-bookings.destroy', $row->id);
                        $_token = csrf_token();
                        $onClick = "return confirm('Are you sure you want to delete this record!')";
                        $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a> <a class="btn btn-primary btn-sm" href="' . $edit_url . '" title="Edit"><i class="fa fa-pencil-square-o"></i></a> <a class="btn btn-success btn-sm trigger_change_status" data-old_status="' . $row->status . '" data-serial_number="' . $row->serial_number . '" data-id="' . $row->id . '" href="javascript:void(0)" title="Change Status"><i class="fa fa-exchange"></i></a> <form action="' . $delete_url . '" method="POST" style="display: inline;"><input type="hidden" name="_token" value="' . $_token . '" autocomplete="off"> <input type="hidden" name="_method" value="DELETE"> <button type="submit" onclick="' . $onClick . '" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash"></i></button></form>';
                    } else {
                        $show_url = route('patient-bookings.show', $row->id);
                        $onClick = "return confirm('Are you sure you want to delete this record!')";
                        $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $active_menu = 'PatientBookings';
        return view('patient_bookings.index', compact('active_menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        if (Auth::user()->type != 'Agent') {
            abort(403);
        }

        $active_menu = 'PatientBookings';
        $hospitals = DB::table('hospitals')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
        $countries = DB::table('countries')->select('id', 'name')->where('id', '!=', 356)->orderBy('name', 'ASC')->get();
        return view('patient_bookings.create', compact('active_menu', 'hospitals', 'countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PatientBookingStoreRequest $request): RedirectResponse
    {
        if (!in_array(Auth::user()->type, ['Agent', 'User'])) {
            abort(403);
        }

        $patient_booking = PatientBooking::create([...$request->validated(), 'appointment_datetime' => date('Y-m-d H:i A'), 'agent_id' => auth()->user()->agent_id, 'created_user_id' => auth()->user()->id, 'created_user_ip' => $request->ip(), 'created_at' => date('Y-m-d H:i:s'), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);
        $patient_booking->serial_number = 'PA1' . str_pad($patient_booking->id, 7, '0', STR_PAD_LEFT);
        $patient_booking->save();

        // ✅ Insert into patient_billing
        PatientBilling::create([
            'patient_id' => $patient_booking->id,
            'cdate'      => Carbon::now()->format('Y-m-d'),
            'package_id' => 0,
            'type'       => 'OPD',
            'amount'     => $patient_booking->appointment_fees ?? 0,
            'is_cancel'  => 0,
            'created_at' => Carbon::now(),
        ]);

        return redirect()->route('patient-bookings.index')->with('success', 'Patient booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PatientBooking $patient_booking): View
    {
        $active_menu = 'PatientBookings';
        $patient_booking = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
            ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
            ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
            ->leftJoin('states', 'patient_bookings.state_id', '=', 'states.id')
            ->leftJoin('countries', 'patient_bookings.country_id', '=', 'countries.id')
            ->select('patient_bookings.*', 'hospitals.name as hospital_name', 'doctors.name as doctor_name', 'agents.name as agent_name', 'countries.name as country_name', 'states.name as state_name')
            ->where('patient_bookings.id', $patient_booking->id)
            ->first();

        $patient_booking_logs = DB::table('patient_booking_logs')
            ->leftJoin('users', 'patient_booking_logs.created_user_id', '=', 'users.id')
            ->select('patient_booking_logs.*', 'users.name as user_name', 'users.type as user_type')
            ->where('patient_booking_logs.patient_booking_id', $patient_booking->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('patient_bookings.show', compact('active_menu', 'patient_booking', 'patient_booking_logs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PatientBooking $patient_booking): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $active_menu = 'PatientBookings';
        $hospitals = DB::table('hospitals')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
        return view('patient_bookings.edit', compact('active_menu', 'patient_booking', 'hospitals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PatientBookingUpdateRequest $request, PatientBooking $patient_booking): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $patient_booking->update([...$request->validated(), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('patient-bookings.index')->with('success', 'Patient booking updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PatientBooking $patient_booking, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $patient_booking->update(['deleted_user_id' => auth()->user()->id, 'deleted_user_ip' => $request->ip(), 'deleted_at' => date('Y-m-d H:i:s'), 'is_deleted' => 1]);

        return redirect()->route('patient-bookings.index')->with('success', 'Patient booking deleted successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function addPatientBookingLog(PatientBooking $patient_booking, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        if ($request->new_status) {
            DB::table('patient_bookings')->where('id', $request->patient_booking_id)
                ->update(['status' => $request->new_status, 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);
        }

        DB::table('patient_booking_logs')->insert(['patient_booking_id' => $request->patient_booking_id, 'new_status' => $request->new_status, 'remarks' => $request->remarks, 'created_user_id' => auth()->user()->id, 'created_user_ip' => $request->ip(), 'created_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('patient-bookings.index')->with('success', 'Patient booking updated successfully');
    }


    public function patientDetail($id)
    {
        $patient = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
            ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
            ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
            ->select(
                'patient_bookings.*',
                'hospitals.name as hospital_name',
                'doctors.name as doctor_name',
                'agents.name as agent_name'
            )
            ->where('patient_bookings.id', $id)
            ->where('patient_bookings.is_deleted', 0)
            ->firstOrFail();

        $packages = Package::where('is_deleted', 0)
                    ->orderBy('name')
                    ->get(['id', 'name', 'rate', 'description']);

        // Get all billing records for this patient
        $billing_list = DB::table('tbl_billing')
            ->select('tbl_billing.*', 'packages.name as package_name','packages.description')
            ->leftJoin('packages', 'packages.id','=','tbl_billing.package_id')
            ->where('tbl_billing.patient_id', $id)
            ->where('tbl_billing.type', 'package')
            ->orderBy('tbl_billing.created_at', 'desc')
            ->get();

        // Calculate total fees (only not canceled)
        $total_fees = DB::table('tbl_billing')
            ->where('patient_id', $id)
            ->where('is_cancel', 0)
            ->sum('amount');

        $total_receipt = DB::table('tbl_receipt')
            ->where('patient_id', $id) 
            ->sum('amount');

        $receipts = DB::table('tbl_receipt')
            ->where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient.patient_detail', compact('patient','packages','billing_list','total_fees','receipts','total_receipt'));
    }

    public function addPackage(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patient_bookings,id',
            'package_id' => 'required|integer',
            'amount'     => 'required|numeric',
        ]);

        \App\Models\PatientBilling::create([
            'patient_id' => $request->patient_id,
            'cdate'      => now()->format('Y-m-d'),
            'package_id' => $request->package_id,
            'type'       => 'PACKAGE',
            'amount'     => $request->amount,
            'is_cancel'  => 0,
            'created_at' => now(),
        ]);

        PatientBooking::where('id', $request->patient_id)
            ->update([
                'stage_status' => 'IPD',   // STRING, EXACT ENUM VALUE
                'updated_at'   => date('Y-m-d H:i:s')
            ]); 

        return redirect()->back()->with('success', 'Package assigned successfully.');
    }

    public function discharge(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patient_bookings,id',
        ]);

        PatientBooking::where('id', $request->patient_id)
            ->where('stage_status', 'IPD') // prevent invalid change
            ->update([
                'stage_status' => 'Discharge'
            ]);

        return back()->with('success', 'Patient discharged successfully.');
    }

    public function final(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patient_bookings,id',
        ]);

        $booking = PatientBooking::findOrFail($request->patient_id);

        // ✅ Allow FINAL only from Discharge
        if ($booking->stage_status !== 'Discharge') {
            return back()->with('error', 'Patient is not eligible for Final.');
        }

        // ✅ Ensure no pending balance
        // if (($booking->total_fees - $booking->total_receipt) != 0) {
        //     return back()->with('error', 'Pending amount exists.');
        // }
 
        PatientBooking::where('id', $request->patient_id) 
            ->update([
                'stage_status' => 'Final'
            ]);

        return back()->with('success', 'Patient finalized successfully.');
    }

    public function cancelPackage($id)
    {
        $billing = DB::table('tbl_billing')->where('id', $id)->first();

        if ($billing) {
            DB::table('tbl_billing')
                ->where('id', $id)
                ->update(['is_cancel' => 1, 'updated_at' => now()]);

            return redirect()->back()->with('success', 'Package cancelled successfully.');
        }

        return redirect()->back()->with('error', 'Package not found.');
    }

    public function printFinalBill($id)
    {
        //$patient = PatientBooking::findOrFail($id);

        $patient = PatientBooking::leftJoin('hospitals', 'patient_bookings.hospital_id', '=', 'hospitals.id')
            ->leftJoin('doctors', 'patient_bookings.doctor_id', '=', 'doctors.id')
            ->leftJoin('agents', 'patient_bookings.agent_id', '=', 'agents.id')
            ->select(
                'patient_bookings.*',
                'hospitals.name as hospital_name',
                'doctors.name as doctor_name',
                'agents.name as agent_name'
            )
            ->where('patient_bookings.id', $id)
            ->where('patient_bookings.is_deleted', 0)
            ->firstOrFail();

        // if ($patient->stage_status !== 'Final') {
        //     abort(403, 'Bill can be printed only after Final.');
        // }

        $billing_list = PatientBilling::where('tbl_billing.patient_id', $id)
            ->where('tbl_billing.is_cancel', 0)
            ->where('tbl_billing.type', 'package')
            ->join('packages', 'packages.id', '=', 'tbl_billing.package_id')
            ->select(
                'tbl_billing.*',
                'packages.name as package_name',
                'packages.description as package_description'
            )
            ->get();


        $receipts = PatientReceipt::where('patient_id', $id)->get();

        $total_fees = $billing_list->sum('amount');
        $total_receipt = $receipts->sum('amount');
        $balance = $total_fees - $total_receipt;

        return view('patient.print.final_bill', compact(
            'patient',
            'billing_list',
            'receipts',
            'total_fees',
            'total_receipt',
            'balance'
        ));
    }


    public function addReceipt(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patient_bookings,id',
            'mode' => 'required|in:cash,upi,card,tpa',
            'type' => 'required|in:advance,billing,other',
            'amount' => 'required|numeric|min:0',
        ]);

        DB::table('tbl_receipt')->insert([
            'patient_id' => $request->patient_id,
            'mode' => $request->mode,
            'type' => $request->type,
            'remark' => $request->remark,
            'amount' => $request->amount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Receipt added successfully!');
    }

}
