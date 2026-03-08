<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Model_project;

/*
* manage_project_controller
* mmanage project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
class manage_project_controller extends Controller
{
/*
* show_project_name
* show project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function show_project_name()
{
    $projects = Model_project::all();
    return view('Admin_department.v_manage_project_name', compact('projects'));
}
/*
* manage_project_name
* manage project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function manage_project_name(Request $request)
{
    // Retrieve all project records
    $projects = Model_project::all();

    // Pass the project data to the view
    return view('project.index', compact('projects'));
}

/*
* add_project
* add project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function add_project(Request $request)
{
    $this->validate($request, [
        'project_name' => 'required',
    ]);

    // new project
    $project = new Model_project;

    // Check if the project exists
    if (!$project) {
        return redirect()->route('manage_project_name')->with('error', 'Project not found');
    }

     // Check if the projectname already exists
    $existingProject = Model_project::where('project_name', $request->input('project_name'))->first();
    if ($existingProject) {
        // Redirect back with an error message
         return redirect()->route('manage_project_name')->with('update_error', 'ชื่อโครงการนี้มีอยู่ในระบบแล้ว');
    }

    // Update the project_name
    $project->project_name = $request->input('project_name');
    $project->save();

    return redirect()->route('manage_project_name')->with('add', 'เพิ่มชื่อโครงการสำเร็จ');
}


/*
* delete_project_name
* delete project
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function delete_project_name($id)
{
    // Find the project by ID
    $project = Model_project::find($id);

    if (!$project) {
        // Project not found
        return response()->json(['message' => 'Project not found'], 404);
    }

    // Check if there are related records (books)
    if ($project->books()->count() > 0) {
        // User has related records (books)
        return redirect()->route('manage_project_name')->with('delete_error', 'ไม่สามารถลบชื่อโครงการที่มีหนังสือที่เกี่ยวข้องได้');
    }

    // Delete the project
    $project->delete();

    return redirect()->route('manage_project_name')->with('suc_del', 'sucessfully');
}
/*
* update_project
* update project name
* @Author 64160267 kanokpol promtha
* @Create Date 03-12-2023
*/
public function update_project(Request $request, $id)
{
    $this->validate($request, [
        'project_name' => 'required',
    ]);

    // Find the project by ID
    $project = Model_project::find($id);

    // Check if the project exists
    if (!$project) {
        return redirect()->route('manage_project_name')->with('error', 'Project not found');
    }

        // Check for duplicate projectname
        $existingProject = Model_project::where('project_name', $request->input('project_name'))
            ->where('project_id', '<>', $id)
            ->first();
        if ($existingProject) {
            return redirect()->route('manage_project_name')->with('update_error', 'ชื่อโครงการนี้มีอยู่ในระบบแล้ว');
        }

    // Update the project_name
    $project->project_name = $request->input('project_name');
    $project->save();

    return redirect()->route('manage_project_name')->with('upd', 'ชื่อโครงการได้รับการแก้ไข');
}

}
