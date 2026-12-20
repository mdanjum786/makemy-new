<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Event extends Model
{
    use HasFactory;

    use Sluggable;

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'event_title',
                'unique' => true,
            ],
        ];
    }

	public function scopeGetEventList($query)
	{
		$current_time = time();
		//$query->where('start_date','>=', $current_time);
		//$query->where('')
		return $query->where('end_date' , '>=', $current_time)
	     ->where('status', 1);
	}
	public function scopeGetUpcomingEventList($query)
	{
		$current_time = time();
		return $query->where('start_date' , '>', $current_time)
	     ->where('status', 1);
	}
}
