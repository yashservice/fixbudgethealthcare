<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Doctor;
use Auth, DB, Hash, Redirect, Route, Session;

class WebsiteController extends Controller
{
    public function index(Request $request)
    {
        $today = date('Y-m-d');

        // Blog Query (only active, valid publish date)
        $blog_list = DB::table('blogs')
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            // ->whereDate('publish_date', '>=', $today)
            ->orderBy('publish_date', 'DESC')
            ->limit(3) // show 3 recent
            ->get();

        // Ad Query (your previous code)
        $ad_list = DB::table('ads')
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('expire_date', '>=', $today)
            ->orderBy('start_date', 'ASC')
            ->get();

        return view('web.index', compact('blog_list', 'ad_list'));

        return view('web.index', compact('ad_list'));
    }

    public function getHospitalList(Request $request)
    {
        if (Auth::check()) {
            $hospitals = DB::table('hospitals')->where('type', 'hospital')->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
            return view('web.hospitals', compact('hospitals'));
        } else {
            session(['routeUri' => Route::current()->uri()]);
            return redirect()->route('user.login');
        }
    }

    public function bloglist(Request $request)
    {
        $blog_list = DB::table('blogs')
            ->where('is_active', 1)
            ->where('is_deleted', 0) 
            ->orderBy('publish_date', 'DESC') 
            ->get();
        return view('web.bloglist', compact('blog_list'));         
    }

    public function blogDetail($slug)
    {
        $blog = DB::table('blogs')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            ->first();

        if (!$blog) {
            abort(404);
        }

        // Related blogs (same category optional)
        $relatedBlogs = DB::table('blogs')
            ->where('id', '!=', $blog->id)
            ->where('is_active', 1)
            ->where('is_deleted', 0)
            ->orderBy('publish_date', 'desc')
            ->limit(3)
            ->get();

        // Next & Previous
        $previousBlog = DB::table('blogs')
            ->where('id', '<', $blog->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextBlog = DB::table('blogs')
            ->where('id', '>', $blog->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('web.blogdetail', compact(
            'blog',
            'relatedBlogs',
            'previousBlog',
            'nextBlog'
        ));
    }



    public function getDiagnostiList(Request $request)
    {
        if (Auth::check()) {
            $hospitals = DB::table('hospitals')->where('type', 'diagnostic')->where('is_deleted', 0)->orderBy('name', 'ASC')->get();
            return view('web.diagnostic', compact('hospitals'));
        } else {
            session(['routeUri' => Route::current()->uri()]);
            return redirect()->route('user.login');
        }
    }

    public function getHospitalDoctorList(Request $request)
    {
        $hospital = DB::table('hospitals')->where('id', $request->hospital_id)->first();
        $doctors = Doctor::where('hospital_id', $request->hospital_id)
            ->leftJoin('departments', 'doctors.department_id', '=', 'departments.id')
            ->leftJoin('designations', 'doctors.designation_id', '=', 'designations.id')
            ->select('doctors.*', 'departments.name as department_name', 'designations.name as designation_name')
            ->where('doctors.is_deleted', 0)->orderBy('doctors.name', 'ASC')->get();
        return view('web.hospital_doctors', compact('hospital', 'doctors'));
    }

    public function getHospitalDoctorAppointment(Request $request)
    {
        session(['doctor_id' => $request->doctor_id]);
        $doctor = Doctor::where('id', $request->doctor_id)->first();
        $hospital = DB::table('hospitals')->where('id', $doctor->hospital_id)->first();
        $countries = DB::table('countries')->select('id', 'name')->where('id', '!=', 356)->orderBy('name', 'ASC')->get();
        return view('web.booking_appointment', compact('hospital', 'doctor', 'countries'));
    }

    public function selectPackage(Request $request)
    {
        if (Auth::check()) {
            $package = Package::where('id', $request->package_id)->first();
            if ($package) {
                $hospital = DB::table('hospitals')->where('id', $package->hospital_id)->first();
                $doctor = Doctor::where('id', session('doctor_id'))->first();
                $countries = DB::table('countries')->select('id', 'name')->where('id', '!=', 356)->orderBy('name', 'ASC')->get();
                return view('web.booking_appointment', compact('hospital', 'package', 'doctor', 'countries'));
            } else {
                return redirect()->route('web.hospitals');
            }
        } else {
            session(['package_id' => $request->package_id]);
            return redirect()->route('user.login');
        }
    }

    public function getDepartmentWisePackages($department_id)
    {
        if (Auth::check()) {
            $department =  DB::table('departments')->where('id', $department_id)->where('is_deleted', 0)->first();
            if ($department) {
                $packages = Package::select('id', 'name', 'description', 'rate')->where('department_id', $department_id)->where('is_deleted', 0)->orderBy('name', 'ASC')->get();

                return view('web.department_wise_packages', compact('department', 'packages'));
            } else {
                abort(404);
            }
        } else {
            session(['routeUri' => Route::current()->uri()]);
            return redirect()->route('user.login');
        }
    }
}
