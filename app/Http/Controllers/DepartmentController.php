<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\DepartmentStoreRequest;
use App\Http\Requests\DepartmentUpdateRequest;

use Auth, DB, DataTables;

class DepartmentController extends Controller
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
            $data = Department::where('is_deleted', 0)->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $edit_url = route('departments.edit', $row->id);
                    $show_url = route('departments.show', $row->id);
                    $delete_url = route('departments.destroy', $row->id);
                    $_token = csrf_token();
                    $onClick = "return confirm('Are you sure you want to delete this record!')";
                    $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a> <a class="btn btn-primary btn-sm" href="' . $edit_url . '" title="Edit"><i class="fa fa-pencil-square-o"></i></a> <form action="' . $delete_url . '" method="POST" style="display: inline;"><input type="hidden" name="_token" value="' . $_token . '" autocomplete="off"> <input type="hidden" name="_method" value="DELETE"> <button type="submit" onclick="' . $onClick . '" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash"></i></button></form>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('departments.index');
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
        return view('departments.create', ['states' => $states]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DepartmentStoreRequest $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        Department::create([...$request->validated(), 'created_user_id' => auth()->user()->id, 'created_user_ip' => $request->ip(), 'created_at' => date('Y-m-d H:i:s'), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        return view('departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $states = DB::table('states')->select('name')->where(['country_id' => 356, 'is_deleted' => 0])->orderBy('name', 'asc')->get();
        return view('departments.edit', compact('department', 'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DepartmentUpdateRequest $request, Department $department): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $department->update([...$request->validated(), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $department->update(['deleted_user_id' => auth()->user()->id, 'deleted_user_ip' => $request->ip(), 'deleted_at' => date('Y-m-d H:i:s'), 'is_deleted' => 1]);

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully');
    }
}
