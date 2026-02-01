<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\PackageStoreRequest;
use App\Http\Requests\PackageUpdateRequest;

use Auth, DB, DataTables;

class PackageController extends Controller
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
            $data = Package::leftJoin('departments', 'packages.department_id', '=', 'departments.id')
                ->select('packages.*', 'departments.name as department_name')
                ->where('departments.is_deleted', 0)
                ->where('packages.is_deleted', 0)
                ->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    if (Auth::user()->type == 'Admin') {
                        $edit_url = route('packages.edit', $row->id);
                        $show_url = route('packages.show', $row->id);
                        $delete_url = route('packages.destroy', $row->id);
                        $_token = csrf_token();
                        $onClick = "return confirm('Are you sure you want to delete this record!')";
                        $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a> <a class="btn btn-primary btn-sm" href="' . $edit_url . '" title="Edit"><i class="fa fa-pencil-square-o"></i></a> <form action="' . $delete_url . '" method="POST" style="display: inline;"><input type="hidden" name="_token" value="' . $_token . '" autocomplete="off"> <input type="hidden" name="_method" value="DELETE"> <button type="submit" onclick="' . $onClick . '" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash"></i></button></form>';
                    } else {
                        $show_url = route('packages.show', $row->id);
                        $onClick = "return confirm('Are you sure you want to delete this record!')";
                        $btn = '<a class="btn btn-info btn-sm" href="' . $show_url . '" title="View"><i class="fa fa-eye"></i></a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $active_menu = 'Packages';
        return view('packages.index', compact('active_menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $active_menu = 'Packages';
        $departments = DB::table('departments')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
        return view('packages.create', compact('active_menu', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PackageStoreRequest $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        Package::create([...$request->validated(), 'created_user_id' => auth()->user()->id, 'created_user_ip' => $request->ip(), 'created_at' => date('Y-m-d H:i:s'), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('packages.index')->with('success', 'Package created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Package $package): View
    {
        $active_menu = 'Packages';
        $package = Package::leftJoin('departments', 'packages.department_id', '=', 'departments.id')
            ->select('packages.*', 'departments.name as department_name')
            ->where('packages.id', $package->id)
            ->first();

        return view('packages.show', compact('active_menu', 'package'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Package $package): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $active_menu = 'Packages';
        $departments = DB::table('departments')->select('id', 'name')->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
        return view('packages.edit', compact('active_menu', 'package', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PackageUpdateRequest $request, Package $package): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $package->update([...$request->validated(), 'updated_user_id' => auth()->user()->id, 'updated_user_ip' => $request->ip(), 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->route('packages.index')->with('success', 'Package updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $package->update(['deleted_user_id' => auth()->user()->id, 'deleted_user_ip' => $request->ip(), 'deleted_at' => date('Y-m-d H:i:s'), 'is_deleted' => 1]);

        return redirect()->route('packages.index')->with('success', 'Package deleted successfully');
    }
}
