<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Model_project;
use App\Models\Model_user;
use App\Models\Model_department;
use App\Models\Model_file_information;
class Model_book extends Model
{
    protected $table = 'book'; // specify the correct table name
    public $timestamps = false; // disable timestamps

    protected $primaryKey = 'book_id';

    protected $fillable = [
        'book_full_name_run_number',
        'book_name',
        'book_run_number',
        'book_run_number_type',
        'book_old_number',
        'book_from',
        'book_sent_to',
        'book_remark',
        'book_number_date',
        'book_verify',
        'project_project_id',
        'department_department_id',
        'creator_user_id',
        'file_file_id',
    ];

    public function project()
    {
        return $this->belongsTo(Model_project::class, 'project_project_id');
    }

    public function department()
    {
        return $this->belongsTo(Model_department::class, 'department_department_id');
    }

    public function creator()
    {
        return $this->belongsTo(Model_user::class, 'creator_user_id');
    }

    public function file()
    {
        return $this->belongsTo(Model_file_information::class, 'file_file_id');
    }
}
