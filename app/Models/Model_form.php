<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

 /*
 * Model_form
 * to use data table
 * @Author 64160267 Kanokpol Promtha
 * @Create Date 18-12-2023
 */

class Model_form extends Model
{
    protected $primaryKey = 'form_id';
    public $timestamps = false;
    protected $table = 'form';
    protected $colum_form = [
        'form_id',
        'form_prefix',
        'form_zero_code',
        'form_suffix',
        'form_pattern',
        'form_type',
        'form_year',
        'form_year_start',
    ];
}

