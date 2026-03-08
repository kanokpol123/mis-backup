<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;


/*
* manage_setting_controller
* manage_forms
* @Author 64160267 kanokpol promtha
* @Create Date 20-10-2023
*/

use Illuminate\Http\Request;
use App\Models\Model_form;

class manage_setting_controller extends Controller
{
    public function show_setting()
    {
        $forms = Model_form::all();
        return view('Admin_department.v_manage_setting', compact('forms'));
    }

    public function manage_setting(Request $request)
    {
        // Retrieve all form records
        $forms = Model_form::all();

        // Pass the form data to the view
        return view('form.index', compact('forms'));
    }

    public function add_form(Request $request)
    {
         // Create a new form record
         $form = new Model_form;
         $form->form_prefix = $request->input('prefix');
         $form->form_zero_code = $request->input('zero_code');
         $form->form_suffix = $request->input('suffix');
         $form->form_pattern = $request->input('pattern');
         $form->form_type = $request->input('type');
         $form->form_year = $request->input('type_year');
         $form->form_year_start = $request->input('year_start');

         // Save the form record
         $form->save();

    return redirect()->route('manage_setting')->with('insert_success', 'เพิ่มรูปแบบหนังสือสำเร็จ');
    }

    public function delete_form($id)
    {
        // Find the form by ID
        $form = Model_form::find($id);

        if (!$form) {
            // Form not found
            return response()->json(['message' => 'Form not found'], 404);
        }

        // Delete the form
        $form->delete();

        return redirect()->route('manage_setting');
    }

    public function update_form(Request $request, $id)
{
    // Validate incoming data
    $request->validate([
        'prefix' ,
        'zero_code' ,
        'suffix' ,
        'pattern',
        'type',
        'year',
        'year_start'
    ]);

    // Find the form by ID
    $form = Model_form::find($id);

    if (!$form) {
        // Handle the case where the form is not found, e.g., show an error page or redirect
        return redirect()->route('manage_setting')->with('error', 'Form not found');
    }       // Validate other fields as needed

    // Update other fields
    $form->form_prefix = $request->input('prefix');
    $form->form_zero_code = $request->input('zero_code');
    $form->form_suffix = $request->input('suffix');
    $form->form_pattern = $request->input('pattern');
    $form->form_type = $request->input('type');
    $form->form_year = $request->input('type_year');
    $form->form_year_start = $request->input('year_start');

    $form->save();

    return redirect()->route('manage_setting')->with('edit_success', 'แก้ไขรูปแบบหนังสือเรียบร้อย');
}

    public function set_select_form(Request $request)
{
    $newSelectedFormId = $request->input('form_id');
    $existingSelectedFormId = $request->session()->get('selected_form_id');

    // Log for debugging
    Log::info('Received form_id:', ['new' => $newSelectedFormId, 'existing' => $existingSelectedFormId]);

    // Check if the new value is different from the existing value
    if ($newSelectedFormId != $existingSelectedFormId) {
        // Store the new value in the session
        $request->session()->put('selected_form_id', $newSelectedFormId);
    }

    // Retrieve the form information from the request
    $form_id = $request->input('form_id');
    $form_prefix = $request->input('prefix');
    $form_zero_code = $request->input('zero_code');
    $form_suffix = $request->input('suffix');
    $form_pattern = $request->input('pattern');
    $form_type = $request->input('type');
    $form_year = $request->input('type_year');
    $form_year_start = $request->input('year_start');

    // Perform any necessary logic with the form information
    // For now, just return a response with the form information
    return response()->json([
        'form_id' => $form_id,
        'form_prefix' => $form_prefix,
        'form_zero_code' => $form_zero_code,
        'form_suffix' => $form_suffix,
        'form_pattern' => $form_pattern,
        'form_type' => $form_type,
        'form_year' => $form_year,
        'form_year_start' => $form_year_start,
        'success' => true
    ]);
}

}
