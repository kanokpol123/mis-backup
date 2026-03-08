<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Model_user;
use Illuminate\Support\Facades\Hash;

/*
* controller_login.php
* controller
* @Edit 64160266 Kakuson Sriphirom
* @Create Date 10-10-2023
*/
class Login_controller extends Controller
{
    /*
    * show_login_form
    * show login
    * @Edit 64160266 Kakuson Sriphirom
    * @Create Date 10-10-2023
    */
    public function show_login_form()
    {
        return view('v_login');
    }

    /*
    * login
    * check login
    * @Edit 64160266 Kakuson Sriphirom
    * @Create Date 10-10-2023
    */
    public function login(Request $request)
    {
        // Retrieve the user by their username
        $user = Model_user::where('user_username', $request->input('user_username'))->first();

        // Check if the user exists
        if (!$user || $request->input('user_password') !== $user->user_password) {
            // Redirect with an error message for invalid username or password
            return redirect()->route('login')->with('pass', 'กรุณาป้อนชื่อผู้ใช้และรหัสผ่านให้ถูกต้อง');
        }

        // // Check if the provided password matches using Hash::check
        // if (!Hash::check($request->input('user_password'), $user->user_password)) {
        //     // Redirect with an error message for invalid password
        //     return redirect()->route('login')->with('pass', 'Invalid password');
        // }

        /*
    * login
    * add check login by type
    * @Edit 64160266 Kakuson Sriphirom
    * @Create Date 11-14-2023
    * sent $user->user_firstname to create_number of type 4
    * Date 01-3-2023
    */
        // Check if the user's status is 0
        if ($user->user_status === 0) {
            // Redirect with an error message for inactive account
            return redirect()->route('login')->with('status', 'Your account is not active. Please contact IT support.');
        } else {
            session(['selected_user_firstname' => $user->user_firstname]);
            session(['selected_user_id' => $user->user_id]);
            if ($user->user_type === 2) {
                // Redirect to manage_user route with success message for it
                return redirect()->route('manage_user')->with('suc_it', 'ฝ่ายไอที เข้าสู่ระบบสำเร็จ');
            } else if ($user->user_type === 1){
                 // Redirect to create_number route with success message for admin
                return redirect()->route('unverified_book')->with('success', 'ฝ่ายธุรการ เข้าสู่ระบบสำเร็จ');
            }else if ($user->user_type === 3){
                 // Redirect to create_number route with success message for manager
                 return redirect()->route('show_book')->with([
                    'success' => 'ผู้จัดการโครงการ เข้าสู่ระบบสำเร็จ'
                ]);
            }else if ($user->user_type === 4){
                // Redirect to all_book route with success message for Director
                return redirect()->route('all_out_book_director')->with('success', 'ผู้อำนวยการโครงการ เข้าสู่ระบบสำเร็จ');
            }
        }
    }
}
