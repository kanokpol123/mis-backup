<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
/*
* manage_department_controller
* manage department controller
* @Author 64160267 kanokpol promtha
* @Create Date 08-12-2023
*/

use Illuminate\Http\Request;
use App\Models\Model_department;

class manage_department_controller extends Controller
{
    public function show_department_name()
    {
        $departments = Model_department::all();
        return view('Admin_department.v_manage_department_name', compact('departments'));
    }
    /*
    * manage_department_name
    * manage department
    * @Author 64160267 kanokpol promtha
    * @Create Date 08-12-2023
    */
    public function manage_department_name(Request $request)
    {
        // Retrieve all department records
        $departments = Model_department::all();

        // Pass the department data to the view
        return view('department.index', compact('departments'));
    }

    /*
    * add_department
    * add department
    * @Author 64160267 kanokpol promtha
    * @Create Date 08-12-2023
    */
    public function add_department(Request $request)
    {
        $this->validate($request, [
            'department_name' => 'required',
        ]);

        // new department
        $department = new Model_department;

        // Check if the department exists
        if (!$department) {
            return redirect()->route('manage_department_name')->with('error', 'Department not found');
        }

             // Check if the departmentname already exists
    $existingDepartment = Model_department::where('department_name', $request->input('department_name'))->first();
    if ($existingDepartment) {
        // Redirect back with an error message
         return redirect()->route('manage_department_name')->with('update_error', 'ชื่อโครงการนี้มีอยู่ในระบบแล้ว');
    }

        // Update the department_name
        $department->department_name = $request->input('department_name');
        $department->save();

        return redirect()->route('manage_department_name')->with('add', 'เพิ่มชื่อแผนกสำเร็จ');
    }


    /*
    * delete_department_name
    * delete department
    * @Author 64160267 kanokpol promtha
    * @Create Date 08-12-2023
    */
    public function delete_department_name($id)
    {
        // Find the user by ID
        $department = Model_department::find($id);

        if (!$department) {
            // User not found
            return response()->json(['message' => 'User not found'], 404);
        }

        // Check if there are related records (books)
        if ($department->books()->count() > 0) {
            // User has related records (books)
            return redirect()->route('manage_department_name')->with('delete_error', 'ไม่สามารถลบชื่อแผนกที่มีหนังสือที่เกี่ยวข้องได้');
        }

        // Delete the user
        $department->delete();

        return redirect()->route('manage_department_name')->with('suc_del', 'sucessfully');
    }
    /*
    * update_department
    * update department name
    * @Author 64160267 kanokpol promtha
    * @Create Date 08-12-2023
    */
    public function update_department(Request $request, $id)
    {
        $this->validate($request, [
            'department_name' => 'required',
        ]);

        // Find the department by ID
        $department = Model_department::find($id);

        // Check if the department exists
        if (!$department) {
            return redirect()->route('manage_department_name')->with('error', 'Department not found');
        }

                // Check for duplicate departmentname
                $existingDepartment = Model_department::where('department_name', $request->input('department_name'))
                ->where('department_id', '<>', $id)
                ->first();
            if ($existingDepartment) {
                return redirect()->route('manage_department_name')->with('update_error', 'ชื่อโครงการนี้มีอยู่ในระบบแล้ว');
            }

        // Update the department_name
        $department->department_name = $request->input('department_name');
        $department->save();

        return redirect()->route('manage_department_name')->with('upd', 'ชื่อแผนกได้รับการแก้ไข');
    }

    }
