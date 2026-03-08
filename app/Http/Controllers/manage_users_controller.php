<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;


/*
* manage_users_controller
* manage_users
* @Author 64160267 kanokpol promtha
* @Create Date 20-10-2023
*/

use Illuminate\Http\Request;
use App\Models\Model_user;

class manage_users_controller extends Controller
{
    public function show_manage()
    {
        $users = Model_user::all();
        return view('IT_department.v_manage_user', compact('users'));
    }

    public function manage_user(Request $request)
    {
        // Retrieve all user records
        $users = Model_user::all();

        // Pass the user data to the view
        return view('user.index', compact('users'));
    }

    public function delete_user($id)
    {
        // Find the user by ID
        $user = Model_user::find($id);

        if (!$user) {
            // User not found
            return response()->json(['message' => 'User not found'], 404);
        }

        // Check if there are related records (books)
        if ($user->books()->count() > 0) {
            // User has related records (books)
            return redirect()->route('manage_user')->with('delete_error', 'ไม่สามารถลบผู้ใช้ที่มีหนังสือที่เกี่ยวข้องได้');
        }

        // Delete the user
        $user->delete();

        return redirect()->route('manage_user');
    }

    public function update_user(Request $request, $id)
    {
        // Validate incoming data
        $request->validate([
            'first_name',
            'last_name',
            'phone',
            'email',
            'user_name',
            'type',
            'user_pass'
        ]);

        // Find the user by ID
        $user = Model_user::find($id);

        if (!$user) {
            // Handle the case where the user is not found, e.g., show an error page or redirect
            return redirect()->route('manage_user')->with('error', 'User not found');
        }

        // Check for duplicate username
        $existingUser = Model_user::where('user_username', $request->input('user_name'))
            ->where('user_id', '<>', $id)
            ->first();
        if ($existingUser) {
            return redirect()->route('manage_user')->with('update_error', 'ชื่อผู้ใช้งานนี้มีอยู่ในระบบแล้ว');
        }

        // Update user fields
        $user->user_firstname = $request->input('first_name');
        $user->user_lastname = $request->input('last_name');
        $user->user_phone = $request->input('phone');
        $user->user_email = $request->input('email');
        $user->user_username = $request->input('user_name');
        $user->user_type = $request->input('type');
        $user->user_password = $request->input('user_pass');
        $user->save();

        return redirect()->route('manage_user')->with('edit_success', 'แก้ไขข้อมูลผู้ใช้งานเรียบร้อย');
    }


    public function set_select_user(Request $request)
{
    $newSelectedUserId = $request->input('user_id');
    $existingSelectedUserId = $request->session()->get('selected_user_id');

    // Log for debugging
    Log::info('Received user_id:', ['new' => $newSelectedUserId, 'existing' => $existingSelectedUserId]);

    // Check if the new value is different from the existing value
    if ($newSelectedUserId != $existingSelectedUserId) {
        // Store the new value in the session
        $request->session()->put('selected_user_id', $newSelectedUserId);
    }

    // Retrieve the user information from the request
    $user_id = $request->input('user_id');
    $user_firstname = $request->input('user_firstname');
    $user_lastname = $request->input('user_lastname');
    $user_phone = $request->input('user_phone');
    $user_email = $request->input('user_email');
    $user_username = $request->input('user_username');
    $user_type = $request->input('user_type');
    $user_password = $request->input('user_password');

    // Perform any necessary logic with the user information
    // For now, just return a response with the user information
    return response()->json([
        'user_id' => $user_id,
        'user_firstname' => $user_firstname,
        'user_lastname' => $user_lastname,
        'user_phone' => $user_phone,
        'user_email' => $user_email,
        'user_username' => $user_username,
        'user_type' => $user_type,
        'password' => $user_password,
        'success' => true
    ]);
}


    public function disable_user($user_id){
    // Log the user ID
    info('User ID: ' . $user_id);

    // Find the user by ID
    $user = Model_user::find($user_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    // Update the user status or perform any other necessary logic
    $user->update(['user_status' => 0]);

    return response()->json(['message' => 'User disabled successfully']);
    }

    public function enable_user($user_id){
    // Log the user ID
    info('User ID: ' . $user_id);

    // Find the user by ID
    $user = Model_user::find($user_id);

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    // Update the user status or perform any other necessary logic
    $user->update(['user_status' => 1]);

    return response()->json(['message' => 'User enable successfully']);
    }
}
