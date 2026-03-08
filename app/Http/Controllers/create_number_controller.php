<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Model_project;
use App\Models\Model_department;

/*
* create_number_controller
* mmanage project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
class create_number_controller extends Controller
{
/*
* show_book
* show project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function show_book()
{
    $projects = Model_project::all();
    $departments = Model_department::all();
    return view('Admin_department.Project_manager.v_create_number', compact('projects', 'departments'));
}
/*
* manage_book
* manage project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function manage_book(Request $request)
{
    // Retrieve all project records
    $projects = Model_project::all();
    $departments = Model_department::all();
    // Pass the project data to the view
    return view('project.index', compact('projects', 'departments'));
}
/*
* manage_book
* reuse manage project for admin
* @Author 64160266 kakuson sriphirom
* @Create Date 03-12-2023
*/
public function show_book_admin()
{
    $projects = Model_project::all();
    $departments = Model_department::all();
    return view('Admin_department.v_create_number_admin', compact('projects', 'departments'));
}
/*
* manage_book
* reuse manage project for admin
* @Author 64160266 kakuson sriphirom
* @Create Date 03-12-2023
*/
public function manage_book_admin(Request $request)
{
    // Retrieve all project records
    $projects = Model_project::all();
    $departments = Model_department::all();
    // Pass the project data to the view
    return view('project.index', compact('projects', 'departments'));
}
}

