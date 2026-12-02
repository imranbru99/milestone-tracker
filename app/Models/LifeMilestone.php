<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LifeMilestone extends Model
{
    protected $table = 'life_milestones';

    protected $fillable = ['milestone', 'hit_on', 'witness', 'note'];

    protected $casts = ['hit_on' => 'date'];
}
