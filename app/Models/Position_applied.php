<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Position_applied extends Model
{

    protected $table = 'position_applied';
    protected $primarykey = 'id';
    public $timestamps = false;   
    protected $fillable = [
        'description',
        'available_position_id',
        'society_id',
        'apply_date',
        'status',    
    ];

    public function society()
    {
        return $this->belongsTo(Society::class, 'society_id');
    }
    public function available_position()
    {
        return $this->belongsTo(Available_position::class, 'available_position_id');
    }

}