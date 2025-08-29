<?php

namespace App\Services;

class EmailService
{
    public function sendWithSendgrid($to, $subject, $html, ?string $toName = null)
    {
        $email = new \SendGrid\Mail\Mail();
        $email->setFrom(config('mail.from.address'), config('mail.from.name'));
        $email->setSubject($subject);
        $email->addTo($to, $toName);
        // $email->addContent("text/plain", "and easy to do anywhere, even with PHP");
        $email->addContent(
            "text/html",
            $html
        );
        $sendgrid = new \SendGrid(config('mail.sendgrid_api_key'));
        // $sendgrid->setDataResidency("eu");
        // uncomment the above line if you are sending mail using a regional EU subuser
        try {
            $response = $sendgrid->send($email);
            // print $response->statusCode() . "\n";
            // print_r($response->headers());
            // print $response->body() . "\n";
            return $response;
        } catch (\Exception $e) {
            // echo 'Caught exception: ' . $e->getMessage() . "\n";
            throw $e;
        }
    }
}
