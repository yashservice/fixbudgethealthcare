<?php
namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\AdStoreRequest;
use App\Http\Requests\AdUpdateRequest;
use Auth, DataTables;

class AdController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        if ($request->ajax()) {
            $data = Ad::where('is_deleted', 0)->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('photo', function ($row) {
                    if ($row->photo) {
                        return '<img src="' . asset($row->photo) . '" width="80">';
                    }
                    return '-';
                })
                ->addColumn('status', function ($row) {
                    return $row->is_active ? 'Active' : 'Inactive';
                })
                ->addColumn('action', function ($row) {
                    $edit_url   = route('ads.edit', $row->id);
                    $show_url   = route('ads.show', $row->id);
                    $delete_url = route('ads.destroy', $row->id);
                    $_token     = csrf_token();
                    $onClick    = "return confirm('Are you sure you want to delete this record!')";
                    $btn  = '<a class="btn btn-info btn-sm" href="'.$show_url.'" title="View"><i class="fa fa-eye"></i></a> ';
                    $btn .= '<a class="btn btn-primary btn-sm" href="'.$edit_url.'" title="Edit"><i class="fa fa-pencil-square-o"></i></a> ';
                    $btn .= '<form action="'.$delete_url.'" method="POST" style="display:inline;">';
                    $btn .= '<input type="hidden" name="_token" value="'.$_token.'">';
                    $btn .= '<input type="hidden" name="_method" value="DELETE">';
                    $btn .= '<button type="submit" onclick="'.$onClick.'" class="btn btn-danger btn-sm" title="Delete"><i class="fa fa-trash"></i></button>';
                    $btn .= '</form>';
                    return $btn;
                })
                ->rawColumns(['photo', 'action'])
                ->make(true);
        }

        return view('ads.index');
    }

    public function create(): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        return view('ads.create');
    }

    public function store(AdStoreRequest $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $image    = $request->file('photo');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/ads'), $filename);
            $data['photo'] = 'uploads/ads/'.$filename;
        }

        $data += [
            'created_user_id' => auth()->user()->id,
            'created_user_ip' => $request->ip(),
            'updated_user_id' => auth()->user()->id,
            'updated_user_ip' => $request->ip(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ];

        Ad::create($data);

        return redirect()->route('ads.index')->with('success', 'Ad created successfully.');
    }

    public function show(Ad $ad): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        return view('ads.show', compact('ad'));
    }

    public function edit(Ad $ad): View
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        return view('ads.edit', compact('ad'));
    }

    public function update(AdUpdateRequest $request, Ad $ad): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $image    = $request->file('photo');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/ads'), $filename);
            $data['photo'] = 'uploads/ads/'.$filename;
        }

        $data += [
            'updated_user_id' => auth()->user()->id,
            'updated_user_ip' => $request->ip(),
            'updated_at'      => now(),
        ];

        $ad->update($data);

        return redirect()->route('ads.index')->with('success', 'Ad updated successfully.');
    }

    public function destroy(Ad $ad, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') {
            abort(403);
        }

        $ad->update([
            'deleted_user_id' => auth()->user()->id,
            'deleted_user_ip' => $request->ip(),
            'deleted_at'      => now(),
            'is_deleted'      => 1,
        ]);

        return redirect()->route('ads.index')->with('success', 'Ad deleted successfully.');
    }
}
