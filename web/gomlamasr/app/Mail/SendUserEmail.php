<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

class SendUserEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $request;
    public $info;

    public function __construct($request)
    {
        $this->request=$request;
        $this->info=setting('info');
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $request=$this->request;
        return $this->view('admin.mails.user_mail',['request'=>$request,'info'=>$this->info])
                    ->subject($request['subject']);
    }
}
