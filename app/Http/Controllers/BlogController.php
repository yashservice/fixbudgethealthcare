<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use App\Http\Requests\BlogStoreRequest;
use App\Http\Requests\BlogUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Auth, DataTables;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if (Auth::user()->type != 'Admin') abort(403);

        if ($request->ajax()) {
            $data = Blog::where('is_deleted', 0)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', fn($row) => $row->is_active ? 'Active' : 'Inactive')
                ->addColumn('action', function ($row) {
                    $edit_url   = route('blogs.edit', $row->id);
                    $show_url   = route('blogs.show', $row->id);
                    $delete_url = route('blogs.destroy', $row->id);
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
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('blogs.index');
    }

    public function create(): View
    {
        if (Auth::user()->type != 'Admin') abort(403);
        return view('blogs.create');
    }

    public function store(BlogStoreRequest $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') abort(403);

        $data = $request->validated();

        if ($request->hasFile('feature_image')) {
            $image    = $request->file('feature_image');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/blogs'), $filename);
            $data['feature_image'] = 'uploads/blogs/'.$filename;
        }

        $data += [
            'created_user_id' => auth()->user()->id,
            'created_user_ip' => $request->ip(),
            'updated_user_id' => auth()->user()->id,
            'updated_user_ip' => $request->ip(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ];

        Blog::create($data);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    public function show(Blog $blog): View
    {
        if (Auth::user()->type != 'Admin') abort(403);
        return view('blogs.show', compact('blog'));
    }

    public function edit(Blog $blog): View
    {
        if (Auth::user()->type != 'Admin') abort(403);
        return view('blogs.edit', compact('blog'));
    }

    public function update(BlogUpdateRequest $request, Blog $blog): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') abort(403);

        $data = $request->validated();

        if ($request->hasFile('feature_image')) {
            $image    = $request->file('feature_image');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/blogs'), $filename);
            $data['feature_image'] = 'uploads/blogs/'.$filename;
        }

        $data += [
            'updated_user_id' => auth()->user()->id,
            'updated_user_ip' => $request->ip(),
            'updated_at'      => now(),
        ];

        $blog->update($data);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog, Request $request): RedirectResponse
    {
        if (Auth::user()->type != 'Admin') abort(403);

        $blog->update([
            'deleted_user_id' => auth()->user()->id,
            'deleted_user_ip' => $request->ip(),
            'deleted_at'      => now(),
            'is_deleted'      => 1,
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }
}
