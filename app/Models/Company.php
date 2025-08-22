<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Company extends Model
{

    protected $table = 'company';
    protected $primarykey = 'id';
    public $timestamps = false;   
    protected $fillable = [
        'name',
        'address',
        'phone',
        'description',
        'user_id',    
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

        public function available_posotion()
    {
        return $this->hasMany(Available_position::class, 'company_id');
    }

}