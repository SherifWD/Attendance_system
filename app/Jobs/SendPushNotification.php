<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Bus\SelfHandling;
use GuzzleHttp;

class SendPushNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $device_token ; 
    protected $message_title ; 
    protected $message_body ; 

    public function __construct($notification_data)
    {
        //
        $this ->device_token =  $notification_data ['device_token'] ; 
        $this ->message_title =  $notification_data ['message_title'] ; 
        $this ->message_body =  $notification_data ['message_body'] ; 
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        // $access_token = 'AAAAAhju3BM:APA91bHovXWI_nli4dEJshVW8kpchsxiR2SqoEHYiDhYmWryHO4bPFv2JTTQoc3WQlEah80ZHNZCYbb3NvuxPb28A__iOXWhrTOkJ3veaIoqTJMQmc3D90Gc2VGpI_vk1MEN5DxgnEOC';

        // $reg_id = 'dI-feuN7T5eBhJJTGe77LE:APA91bEO66xulSxcRvwFhHs6MWlXcMfaxmNrWoAK2vHHc3DQ-nLK20UPSfOo2CYnkdYHyW9NGdQ9G3dFxfGbwXM0syGp0zTaB8Dwewz5LZoTvm79pEhw8rk5GSwPlDHSMQW302KlYU8e';

        $message = [
            'notification' => [
                'title' => $this ->message_title,
                'body' => $this ->message_body,
                'sound' => 'default'
                
            ],
            'content_available' =>  true,
            'priority' => 'high',
            'to' => $this ->device_token
        ];


        $client = new GuzzleHttp\Client([
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'key=AAAAAhju3BM:APA91bHpm6b-qDnZy-xjrCz_jH76Bt7iKaV8nQWapZ0p2CnoTF3Ko4GdAhqbdCOb6T9qiJI0jyle2F7-6w-o2y37AGB21jdLFURRexAG8NqngKS7R39zZ3bCiYx9aOqc_vLP7B_IhAEu',
            ]
        ]);

        $response = $client->post('https://fcm.googleapis.com/fcm/send',
            ['body' => json_encode($message)]
        );

        // echo $response->getBody();


    }
}
