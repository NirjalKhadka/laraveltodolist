<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class todos extends Model
{
    //models connect with tables
   
    protected $table='todos';
    protected $primary_key='id';
}
