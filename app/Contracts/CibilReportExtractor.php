<?php

namespace App\Contracts;

use App\Models\Consumer;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\StructuredAgentResponse;

interface CibilReportExtractor
{
    public function extract(Consumer $consumer): null | array | AgentResponse | StructuredAgentResponse;
}
