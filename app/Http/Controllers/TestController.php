<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use DB;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $csv_files = ['Book1111.csv'];
        foreach ($csv_files as $csv_file) {
            // Path to your CSV file
            $file = public_path($csv_file);

            // Open the file in read mode
            if (($handle = fopen($file, "r")) !== FALSE) {
                // Loop through each row
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if ($data[4] != 'FIXED AMOUNT') {
                        //echo '<pre>';
                        // $data is an array of values from the row
                        //print_r($data);
                        $department = $data[1];
                        $name = $data[2];
                        $description = $data[3];
                        $rate = $data[4];
                        $commission_type = 'Flat Rate';
                        $commission_value = 0;

                        $department = DB::table('departments')->where('name', $department)->first();
                        if ($department) {
                            $package = DB::table('packages')->select('id')->where('department_id', $department->id)->where('name', $name)->where('description', $description)->first();
                            if (is_null($package)) {
                                DB::table('packages')->insert(['department_id' => $department->id, 'name' => $name, 'description' => $description, 'rate' => $rate, 'commission_type' => $commission_type, 'commission_value' => $commission_value]);
                            } else {
                                DB::table('packages')->where('id', $package->id)
                                    ->update(['rate' => $rate, 'commission_type' => $commission_type, 'commission_value' => $commission_value]);
                            }
                        } else {
                            //echo '<pre>';
                            // $data is an array of values from the row
                            //print_r($data);
                        }
                    }
                }
                fclose($handle);
            } else {
                echo "Unable to open the file.";
            }
        }
    }
}
