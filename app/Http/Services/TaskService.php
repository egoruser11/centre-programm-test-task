<?php

namespace App\Http\Services;

use App\Http\Resources\TaskResource;
use App\Mail\TaskAssignedNotification;
use App\Mailers\FileMailer;
use App\Models\Task;
use Illuminate\Support\Facades\Mail;

class TaskService
{
    public function index(array $data)
    {
        $tasks = Task::query();

        if (!empty($data['assigner_ids'])) {
            $tasks->whereIn('assigner_id', $data['assigner_ids']);
        }
        if (!empty($data['statuses'])) {
            $tasks->whereIn('status', $data['statuses']);
        }
        if (!empty($data['ended_at_from'])) {
            $tasks->where('ended_at', '>=', $data['ended_at_from']);
        }
        if (!empty($data['ended_at_to'])) {
            $tasks->where('ended_at', '<=', $data['ended_at_to']);
        }
        if (!empty($data['sort_by']) && !empty($data['sort_order'])) {
            $tasks->orderBy($data['sort_by'], $data['sort_order']);
        }
        return TaskResource::collection($tasks->get());
    }

    public function store(array $data)
    {
        if (!empty($data['files'])) {
            $medias = $data['files'];
        }
        unset($data['files']);
        $task = Task::create($data);
        if (!empty($medias)) {
            $task->addAttachments($medias);
        }
        return TaskResource::make($task);
    }

    public function update(array $data, $id)
    {
        $task = Task::findOrFail($id);
        if (!empty($data['files'])) {
            $task->addAttachments($data['files']);
        }
        unset($data['files']);
        $task->update($data);
        return TaskResource::make(Task::find($id));
    }

    public function sendMail($task)
    {
        $mailable = new TaskAssignedNotification($task, $task->assigner);
        FileMailer::send($mailable);
    }
}
