<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/*
 * Model_user.php
 * sent value from database sent to Insert_controller.php
 * @Author 64160266 Kakuson Sriphirom
 * @Create Date 10-10-2023
 */

 /*
 * Model_user
 * to use data table
 * @Edit 64160267 Kanokpol Promtha
 * @Create Date 20-10-2023
 */

class Model_user extends Model
{
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $table = 'user';

    protected $fillable = [
        'user_username', 'user_password', 'user_type', 'user_status', 'user_email', 'user_phone', 'user_firstname', 'user_lastname','department_department_id',
    ];

    public function books()
    {
        return $this->hasMany(Model_book::class, 'creator_user_id');
    }

}

