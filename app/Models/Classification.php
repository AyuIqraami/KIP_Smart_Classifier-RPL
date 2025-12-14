<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classification extends Model
{
    protected $fillable = [
        'submission_id',
        'prediksi_status',
        'probabilitas_diterima',
        'probabilitas_ditolak',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

}
