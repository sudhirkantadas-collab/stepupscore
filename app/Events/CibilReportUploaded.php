<?php

namespace App\Events;

use App\Models\Consumer;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CibilReportUploaded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Consumer $consumer
    ) {}
}
