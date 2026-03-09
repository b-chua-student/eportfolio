<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    public function techStacks()
    {
        return $this->belongsToMany(TechStack::class, 'skill_tech_stacks', 'skills_id', 'tech_stacks_id');
    }
}
