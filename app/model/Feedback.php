<?php

namespace app\model;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'message',
        'done'
    ];


}
