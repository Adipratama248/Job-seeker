<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Available_position extends Model
{

    protected $table = 'available_position';
    protected $primarykey = 'id';
    public $timestamps = false;   
    protected $fillable = [
        'position_name',
        'capacity',
        'description',
        'submission_start_date',
        'submission_end_date',
        'company_id',    
    ];

    public function comapny()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

            public function position_applied()
    {
        return $this->hasMany(Position_applied::class, 'available_position_id');
    }

}