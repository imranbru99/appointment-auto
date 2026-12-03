<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentAutoCrew extends Model
{
    protected $table = 'b0735_crew';

    protected $fillable = ['role_title', 'hours_week', 'skill_name', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = [];
}
