<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{

    protected $fillable = [
        'pdf_status'
    ];
    
    public function user(){

        return $this->belongsTo(User::class);

    }

}
