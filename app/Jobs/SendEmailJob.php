<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\SendEmail;
use Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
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
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $view=$this->details['view'];
        $parameter_name=$this->details['parameter_name'];
        $parameter_value=$this->details['parameter_value'];
        $from_email=$this->details['from_email'];
        $from_name=$this->details['from_name'];
        $to_email=$this->details['to_email'];
        $to_name=$this->details['to_name'];
        $subject=$this->details['subject'];

        $email = new SendEmail($this->details);
        Mail::to($this->details['to_email'])->send($email);

        // Mail::queue($view, [$parameter_name=> $parameter_value], function ($m) use ($from_email,$from_name,$to_email,$to_name,$subject) {
        //     $m->from($from_email, $from_name);

        //     $m->to($to_email, $to_name)->subject($subject);
        // });

    }
}
