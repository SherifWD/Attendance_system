<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendEmail  extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    protected $details;

    public function __construct($details)
    {
        //
         $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // return $this->view('view.name'); 
        
        $view=$this->details['view'];
        $parameter_name=$this->details['parameter_name'];
        $parameter_value=$this->details['parameter_value'];
        $from_email=$this->details['from_email'];
        $from_name=$this->details['from_name'];
        $to_email=$this->details['to_email'];
        $to_name=$this->details['to_name'];
        $subject=$this->details['subject'];

        return $this->from($from_email, $from_name)
            ->subject($subject)
            ->view($view, [$parameter_name=> $parameter_value]);



            // return $this->view('emails.test')
            //         ->from($address, $name)
            //         ->cc($address, $name)
            //         ->bcc($address, $name)
            //         ->replyTo($address, $name)
            //         ->subject($subject)
            //         ->with([ 'test_message' => $this->data['message'] ]);

    }
}
