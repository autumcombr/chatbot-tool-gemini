<?php

namespace Autum\Chatbot\Tools\Gemini;

use Autum\Chatbot\Tools\Gemini\Actions\ListModels;
use NeuronAI\Tools\Toolkits\AbstractToolkit;

class GeminiToolkit extends AbstractToolkit
{
    public function __construct(protected string $apiKey) {}

    public function guidelines(): ?string
    {
        return "This toolkit provides access to Google's Gemini models. Use it to list available Gemini models and inspect their capabilities.";
    }

    public function provide(): array
    {
        return [
            ListModels::make(apiKey: $this->apiKey),
        ];
    }
}
