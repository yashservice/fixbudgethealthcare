<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\DoctorStoreRequest;
use App\Http\Requests\DoctorUpdateRequest;

use Auth, DB, DataTables;

class DoctorController extends Controller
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
            $data = Doctor::leftJoin('hospitals', 'doctors.hospital_id', '=', 'hospitals.id')
                ->leftJoin('departments', 'doctors.department_id', '=', 'departments.id')
                ->leftJoin('designations', 'doctors.designation_id', '=', 'designations.id')
                ->select('doctors.*', 'hospitals.name as hospital_name', 'departments.name as department_name', 'designations.name as designation_name')
                ->where(function ($query) {
                    if (Auth::user()->type == 'Hospital') {
                        $query->where('doctors.hospital_id', Auth::user()->hospital_id);
                    }
                })
                ->where('hospitals.is_deleted', 0)
                ->where('doctors.is_deleted', 0)
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    if (Auth::user()->type == 'Admin') {
                        $edit_url = route('doctors.edit', $row->id);
                        $show_url = route('doctors.show', $row->id);
                        $delete_url = route('doctors.destroy', $row->id);
                        $_token = csrf_token();
                        $onClick = "return confirm('Are you sure you want to delete this record!')";
                        $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a> <a class="btn btn-primary btn-sm" href="' . $edit_url . '" title="Edit"><i class="fa fa-pencil-square-o"></i></a> <form action="' . $delete_url . '" method="POST" style="display: inline;"><input type="hidden" name="_token" value="' . $_token . '" autocomplete="off"> <input type="hidden" name="_method" value="DELETE"> <button type="submit" onclick="' . $onClick . '" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash"></i></button></form>';
                    } else {
                        $show_url = route('doctors.show', $row->id);
                        $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('doctors.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $hospitals = DB::table('hospitals')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
        $departments = DB::table('departments')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
        $designations = DB::table('designations')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
        return view('doctors.create', ['hospitals' => $hospitals, 'departments' => $departments, 'designations' => $designations]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DoctorStoreRequest $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        Doctor::create([...$request->validated(), 'created_user_id' => auth()->user()->id, 'created_user_ip' => $request->ip(), 'created_at' => date('Y-m-d H:i:s'), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor): View
    {
        $doctor = Doctor::leftJoin('hospitals', 'doctors.hospital_id', '=', 'hospitals.id')
            ->leftJoin('departments', 'doctors.department_id', '=', 'departments.id')
            ->leftJoin('designations', 'doctors.designation_id', '=', 'designations.id')
            ->select('doctors.*', 'hospitals.name as hospital_name', 'departments.name as department_name', 'designations.name as designation_name')
            ->where('doctors.id', $doctor->id)
            ->first();

        return view('doctors.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }
        if ($request->ajax()) {
            return response()->json($doctor);
        } else {
            $hospitals = DB::table('hospitals')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
            $departments = DB::table('departments')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
            $designations = DB::table('designations')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
            return view('doctors.edit', compact('doctor', 'hospitals', 'departments', 'designations'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DoctorUpdateRequest $request, Doctor $doctor): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $doctor->update([...$request->validated(), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $doctor->update(['deleted_user_id' => auth()->user()->id, 'deleted_user_ip' => $request->ip(), 'deleted_at' => date('Y-m-d H:i:s'), 'is_deleted' => 1]);

        return redirect()->route('doctors.index')
            ->with('success', 'Doctor deleted successfully');
    }

    // public function editDoctor($id)
    // {
    //     $doctor = Doctor::findOrFail($id);
    //     return response()->json($doctor);
    // }

    public function list(Request $request)
    {
        $query = Doctor::with(['hospital', 'department', 'designation']);

        if ($request->filled('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        $doctors = $query->get();

        return view('doctors.ajax_list', compact('doctors'));
    }


    public function modalUpdate(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'hospital_id'     => 'required|exists:hospitals,id',
            'department_id'   => 'required|exists:departments,id',
            'designation_id'  => 'required|exists:designations,id',
            'name'            => 'required|string|max:255',
            'mobile_number'   => 'required|string|max:20',
            'specialty'       => 'required|string|max:255',
        ]);

        $validated['updated_user_id'] = auth()->id();
        $validated['updated_user_ip'] = $request->ip();
        $validated['updated_at'] = now();

        $doctor->update($validated);

        return response()->json(['status' => 'success', 'message' => 'Doctor updated successfully']);
    }
}
