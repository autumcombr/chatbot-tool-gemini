<?php

namespace Autum\Chatbot\Tools\Gemini;

use Autum\Chatbot\ToolSdk\ToolRegistry;
use Illuminate\Support\ServiceProvider;

class GeminiServiceProvider extends ServiceProvider
{
    public function boot(ToolRegistry $registry): void
    {
        $registry->register(new GeminiPlugin);
    }
}
