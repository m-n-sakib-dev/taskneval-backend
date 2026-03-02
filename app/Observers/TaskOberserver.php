<?php

namespace App\Observers;

use App\Models\Tasks;

class TaskOberserver
{

    public function creating(Tasks $tasks): void
    {
        if ($tasks->assigned_to) {
            $tasks->status = 'assigned';
        }
    }
    public function created(Tasks $tasks): void
    {
        //
    }

    public function updated(Tasks $tasks): void
    {
        //
    }

    public function deleted(Tasks $tasks): void
    {
        //
    }
}
