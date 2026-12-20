<?php
namespace App\Services;
use App\Models\Event;
class EventService
{
    public function getEvenList()
    {
        // Your business logic here
        return Event::getEventList()->orderBy('start_date','DESC')->get()->toArray();
        //return "Action performed!";
    }
}
