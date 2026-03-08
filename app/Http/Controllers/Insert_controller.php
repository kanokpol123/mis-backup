<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Model_user;
use Illuminate\Support\Facades\Hash;
/*
 * Insert_controller.php
 * link database for add users with v_insert_user.blade.php
 * @Edit 64160266 Kakuson Sriphirom
 * @Create Date 10-10-2023
 */
class Insert_controller extends Controller
{

    /*
    * Insert_controller.php
    * link database for add users with v_insert_user.blade.php
    * @Edit 64160266 Kakuson Sriphirom
    * @Create Date 10-10-2023
    */
    public function show_insert_form()
    {
        $users = Model_user::all();
        return view('IT_department.v_insert_user', compact('users'));
    }

    /*
    * Insert_controller.php
    * link database for add users with v_insert_user.blade.php
    * @Edit 64160266 Kakuson Sriphirom
    * @Create Date 10-10-2023
    */
    public function add_user(Request $request)
    {
        // Check if the username already exists
        $existingUser = Model_user::where('user_username', $request->input('user_name'))->first();
        if ($existingUser) {
            // Redirect back with an error message
            return redirect()->back()->with('insert_error', 'ชื่อผู้ใช้ซ้ำในระบบ');
        }

        // Create a new user record
        $user = new Model_user;
        $user->user_firstname = $request->input('first_name');
        $user->user_lastname = $request->input('last_name');
        $user->user_phone = $request->input('phone');
        $user->user_email = $request->input('email');
        $user->user_username = $request->input('user_name');
        $user->user_type = $request->input('type');

        // Hash the password before saving it to the database
        //$user->user_password = Hash::make($request->input('user_pass'));
        $user->user_password = $request->input('user_pass');
        $user->user_status = 1; // set a default status

        // Save the user record
        $user->save();

        // Redirect to a success page or return a response
        return redirect()->route('manage_user')->with('insert_success', 'เพิ่มข้อมูลผู้ใช้งานเรียบร้อย');
    }

}
