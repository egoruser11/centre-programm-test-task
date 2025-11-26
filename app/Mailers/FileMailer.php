<?php

namespace App\Mailers;

use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\File;

class FileMailer
{
    public static function send($view)
    {
        $filename = 'email_' . now()->format('Y-m-d_H-i-s') . '.html';
        $path = base_path('sended_messages/' . $filename);

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $view->render());

        return true;
    }
}

class FileMessage
{
    public $to = [];

    public function to($address)
    {
        $this->to[] = $address;
        return $this;
    }

    public function subject($subject)
    {
        $this->subject = $subject;
        return $this;
    }
}
