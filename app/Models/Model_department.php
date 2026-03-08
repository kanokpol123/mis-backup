<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

 /*
 * Model_department
 * to use data table
 * @Author 64160267 Kanokpol Promtha
 * @Create Date 08-12-2023
 */

class Model_department extends Model
{
    protected $primaryKey = 'department_id';
    public $timestamps = false;
    protected $table = 'department';
    protected $colum_user = [
        'department_id', 'department_name',
    ];
    protected $fillable = [
        'department_name',

    ];

    public function books()
    {
        return $this->hasMany(Model_book::class, 'department_department_id');
    }

}

