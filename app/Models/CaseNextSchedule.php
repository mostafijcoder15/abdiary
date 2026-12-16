<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseNextSchedule extends Model
{
    use HasFactory;

    protected $table = 'case_next_schedules';

    public $primaryKey = 'id';

    public $timestamps = true;
    protected $guarded = [];

    public function status_name(){
        return $this->belongsTo(StatusSetting::class,'status','id');
    }
}
