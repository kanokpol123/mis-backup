<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

 /*
 * Model_project
 * to use data table
 * @Author 64160267 Kanokpol Promtha
 * @Create Date 02-12-2023
 */

class Model_project extends Model
{
    protected $primaryKey = 'project_id';
    public $timestamps = false;
    protected $table = 'project';
    protected $colum_user = [
        'project_id', 'project_name',
    ];
    protected $fillable = [
        'project_name',

    ];

    public function books()
    {
        return $this->hasMany(Model_book::class, 'project_project_id');
    }

}

