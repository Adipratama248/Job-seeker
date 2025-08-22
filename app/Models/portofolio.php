<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Portofolio extends Model
{

    protected $table = 'portofolio';
    protected $primarykey = 'id';
    public $timestamps = false;   
    protected $fillable = [
        'skill',
        'description',
        'file',
        'society_id',
    ];

    public function society()
    {
        return $this->belongsTo(Society::class, 'society_id');
    }

}