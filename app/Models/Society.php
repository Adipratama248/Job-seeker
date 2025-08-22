<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Society extends Model
{

    protected $table = 'society';
    protected $primarykey = 'id';
    public $timestamps = false;   
    protected $fillable = [
        'name',
        'address',
        'phone',
        'date_of_birth',
        'gender',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function portofolio()
    {
        return $this->hasMany(Portofolio::class, 'society_id');
    }
    public function position_applied()
    {
        return $this->hasMany(Position_applied::class, 'society_id');
    }

}