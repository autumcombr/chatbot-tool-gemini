<?php

namespace Autum\Chatbot\Tools\Gemini\Actions;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use NeuronAI\Tools\PropertyType;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use RuntimeException;

class ListModels extends Tool
{
    public function __construct(protected string $apiKey)
    {
        parent::__construct(
            'list_models',
            'List available models from Google Gemini API.',
        );
    }

    protected function properties(): array
    {
        return [
            new ToolProperty(
                name: 'page_size',
                type: PropertyType::INTEGER,
                description: 'The maximum number of models to return. Defaults to 50, max 1000.',
                required: false,
            ),
            new ToolProperty(
                name: 'page_token',
                type: PropertyType::STRING,
                description: 'A page token received from a previous list_models call.',
                required: false,
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function __invoke(int $pageSize = 50, ?string $pageToken = null): array
    {
        $response = Http::baseUrl('https://generativelanguage.googleapis.com')
            ->withHeader('x-goog-api-key', trim($this->apiKey))
            ->acceptJson()
            ->timeout(15)
            ->get('/v1beta/models', array_filter([
                'pageSize' => $pageSize,
                'pageToken' => $pageToken,
            ], fn ($value): bool => $value !== null));

        if ($response->failed()) {
            $message = $response->json('error.message')
                ?: 'Failed to authenticate with Google Gemini API (HTTP '.$response->status().').';

            throw new RuntimeException($message, $response->status());
        }

        return Arr::wrap($response->json());
    }
}
