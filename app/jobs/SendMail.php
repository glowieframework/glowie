<?php

namespace Glowie\Jobs;

use Glowie\Core\Queue\Job;
use Glowie\Core\Tools\Mailer;

/**
 * Send mail job for Glowie application.
 * @category Queue
 * @package glowieframework/glowie
 * @author Glowie
 * @copyright Copyright (c) Glowie
 * @license MIT
 * @link https://glowie.gabrielsilva.dev.br
 * @see https://glowie.gabrielsilva.dev.br/docs/latest/extra/queues
 */
class SendMail extends Job
{

    /**
     * Runs the job.
     */
    public function run()
    {
        // Accepts the data as an array or object
        $data = is_array($this->data) ? element($this->data) : $this->data;

        $mail = new Mailer();
        $mail->addTo($data->email);
        $mail->send($data->subject, $data->message);
    }
}
