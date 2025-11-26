<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskAssignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(private $task, private $assigner)
    {
    }

    public function build()
    {
        return $this->subject('Новая задача: ' . $this->task->title)
            ->view('emails.task-assigned')
            ->with([
                'task' => $this->task,
                'assigner' => $this->assigner
            ]);
    }
}
