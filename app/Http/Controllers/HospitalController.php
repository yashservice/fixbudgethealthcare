<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\HospitalStoreRequest;
use App\Http\Requests\HospitalUpdateRequest;

use Auth, DB, DataTables;

class HospitalController extends Controller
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
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        if ($request->ajax()) {

            $data = Hospital::where('is_deleted', 0)->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $edit_url = route('hospitals.edit', $row->id);
                    $show_url = route('hospitals.show', $row->id);
                    $delete_url = route('hospitals.destroy', $row->id);
                    $_token = csrf_token();
                    $onClick = "return confirm('Are you sure you want to delete this record!')";
                    $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a> <a class="btn btn-primary btn-sm" href="' . $edit_url . '" title="Edit"><i class="fa fa-pencil-square-o"></i></a> <form action="' . $delete_url . '" method="POST" style="display: inline;"><input type="hidden" name="_token" value="' . $_token . '" autocomplete="off"> <input type="hidden" name="_method" value="DELETE"> <button type="submit" onclick="' . $onClick . '" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash"></i></button></form>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('hospitals.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $states = DB::table('states')->select('name')->where(['country_id' => 356, 'is_deleted' => 0])->orderBy('name', 'asc')->get();
        return view('hospitals.create', ['states' => $states]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HospitalStoreRequest $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $logo = null;
        if ($request->hasFile('hospital_logo')) {
            $logo = time() . '.' . $request->hospital_logo->extension();
            $request->hospital_logo->move(public_path('hospital_logo'), $logo);
        }

        $hospital = Hospital::create([...$request->validated(), 'logo' => $logo, 'created_user_id' => auth()->user()->id, 'created_user_ip' => $request->ip(), 'created_at' => date('Y-m-d H:i:s'), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(),'type' => $request->type, 'updated_at' => date('Y-m-d H:i:s')]);

        User::create([...$request->validated(), 'password' => bcrypt($request->password), 'hospital_id' => $hospital->id, 'type' => 'Hospital', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('hospitals.index')->with('success', 'Hospital created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hospital $hospital): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $departments = DB::table('departments')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();
        $designations = DB::table('designations')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'asc')->get();

        $doctors = DB::table('doctors')->select('id', 'name')->where('is_deleted', 0)->where('hospital_id', $hospital->id)->orderBy('name', 'asc')->get();

        return view('hospitals.show', ['hospital' => $hospital, 'departments' => $departments, 'designations' => $designations, 'doctors' => $doctors]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hospital $hospital): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $states = DB::table('states')->select('name')->where(['country_id' => 356, 'is_deleted' => 0])->orderBy('name', 'asc')->get();
        return view('hospitals.edit', compact('hospital', 'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HospitalUpdateRequest $request, Hospital $hospital): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $logo = $hospital->logo;
        if ($request->hasFile('hospital_logo')) {
            $logo = time() . '.' . $request->hospital_logo->extension();
            $request->hospital_logo->move(public_path('hospital_logo'), $logo);
        }

        $hospital->update([...$request->validated(), 'logo' => $logo,'type' => $request->type, 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        User::where(['hospital_id' => $hospital->id, 'type' => 'Hospital'])
            ->update(['email' => $request->email, 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('hospitals.index')->with('success', 'Hospital updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hospital $hospital, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $hospital->update(['deleted_user_id' => auth()->user()->id, 'deleted_user_ip' => $request->ip(), 'deleted_at' => date('Y-m-d H:i:s'), 'is_deleted' => 1]);

        User::where(['agent_id' => $hospital->id, 'type' => 'Hospital'])
            ->update(['email' => $hospital->email . "_" . date('YmdHis'), 'updated_at' => date('Y-m-d H:i:s'), 'is_deleted' => 1]);

        return redirect()->route('hospitals.index')->with('success', 'Hospital deleted successfully');
    }
}
