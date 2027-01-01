<?php

namespace Autum\Chatbot\Tools\Gemini;

use Autum\Chatbot\Tools\Gemini\Actions\ListModels;
use Autum\Chatbot\ToolSdk\AbstractToolPlugin;
use Autum\Chatbot\ToolSdk\Contracts\EmbeddingsProviderPluginInterface;
use Autum\Chatbot\ToolSdk\Contracts\LlmProviderPluginInterface;
use Autum\Chatbot\ToolSdk\Data\CredentialCheckResult;
use Illuminate\Support\Str;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\Gemini\Gemini;
use NeuronAI\RAG\Embeddings\EmbeddingsProviderInterface;
use NeuronAI\RAG\Embeddings\GeminiEmbeddingsProvider;
use NeuronAI\Tools\Toolkits\ToolkitInterface;
use RuntimeException;

class GeminiPlugin extends AbstractToolPlugin implements EmbeddingsProviderPluginInterface, LlmProviderPluginInterface
{
    public function appName(): string
    {
        return 'gemini';
    }

    public function name(): string
    {
        return 'Gemini';
    }

    public function description(): string
    {
        return 'Integrate Google Gemini models to power your AI agents and index knowledge bases (RAG).';
    }

    public function version(): string
    {
        return '2.0.0';
    }

    public function categories(): array
    {
        return ['AI', 'Machine Learning', 'Natural Language Processing'];
    }

    public function resources(): array
    {
        return ['generate_content', 'embeddings', 'list_models'];
    }

    public function configurationSchema(): array
    {
        return [
            'api_key' => [
                'label' => 'API key',
                'type' => 'string',
                'input_type' => 'password',
                'required' => true,
                'encrypted' => true,
                'secret' => true,
                'placeholder' => 'AIzaSy...',
                'description' => 'The API key for accessing Google Gemini models.',
            ],
        ];
    }

    public function setupGuide(): ?array
    {
        return [
            'accent' => 'indigo',
            'test_enabled' => true,
            'primary_action' => [
                'url' => 'https://aistudio.google.com/app/api-keys',
                'label_key' => 'open_ai_studio_btn',
            ],
            'badge' => [
                'label_key' => 'free_tier_badge',
            ],
            'docs_url' => 'https://ai.google.dev/gemini-api/docs/api-key',
            'steps' => [
                'step_1',
                'step_2',
                'step_3',
            ],
        ];
    }

    public function iconSvg(): ?string
    {
        return $this->loadSvgFile(__DIR__.'/../resources/icon.svg');
    }

    public function translations(): array
    {
        return $this->loadTranslationsFromDirectory(__DIR__.'/../resources/lang');
    }

    public function defaultModel(): string
    {
        return 'gemini-flash-lite-latest';
    }

    public function availableModels(): array
    {
        return [
            ['value' => 'gemini-flash-lite-latest', 'label' => 'Gemini Flash-Lite (Recomendado)'],
            ['value' => 'gemini-flash-latest', 'label' => 'Gemini Flash Latest'],
            ['value' => 'gemini-3.1-flash-lite', 'label' => 'Gemini 3.1 Flash Lite'],
            ['value' => 'gemini-pro-latest', 'label' => 'Gemini Pro Latest'],
        ];
    }

    public function defaultEmbeddingModel(): string
    {
        return 'gemini-embedding-001';
    }

    public function availableEmbeddingModels(): array
    {
        return [
            ['value' => 'gemini-embedding-001', 'label' => 'gemini-embedding-001'],
        ];
    }

    public function testCredentials(array $credentials): CredentialCheckResult
    {
        $apiKey = is_string($credentials['api_key'] ?? null) ? trim($credentials['api_key']) : '';

        if ($apiKey === '') {
            return CredentialCheckResult::fail('API key is required to test Gemini credentials.');
        }

        try {
            $result = ListModels::make(apiKey: $apiKey)();
            $rawModels = is_array($result['models'] ?? null) ? $result['models'] : [];
            $geminiModels = collect($rawModels)
                ->map(fn (array $model): string => Str::after((string) ($model['name'] ?? ''), 'models/'))
                ->filter(fn (string $name): bool => str_starts_with($name, 'gemini-'))
                ->values();

            $sampleModels = $geminiModels->take(5)->all();

            return CredentialCheckResult::ok([
                'models' => $rawModels,
                'models_count' => $geminiModels->count(),
                'items_count' => $geminiModels->count(),
                'sample_models' => $sampleModels,
                'sample_items' => $sampleModels,
            ]);
        } catch (\Throwable $exception) {
            return CredentialCheckResult::fail($exception->getMessage());
        }
    }

    public function makeNeuronToolkit(array $settings): ?ToolkitInterface
    {
        $apiKey = is_string($settings['api_key'] ?? null) ? trim($settings['api_key']) : '';
        if ($apiKey === '') {
            return null;
        }

        return new GeminiToolkit(apiKey: $apiKey);
    }

    public function makeAiProvider(array $settings, ?string $model = null): AIProviderInterface
    {
        $apiKey = is_string($settings['api_key'] ?? null) ? trim($settings['api_key']) : '';
        if ($apiKey === '') {
            throw new RuntimeException("LLM provider API key for 'gemini' is empty.");
        }

        $resolvedModel = is_string($model) && trim($model) !== '' ? trim($model) : $this->defaultModel();

        return new Gemini(
            key: $apiKey,
            model: $resolvedModel,
        );
    }

    public function makeEmbeddingsProvider(array $settings, ?string $model = null): EmbeddingsProviderInterface
    {
        $apiKey = is_string($settings['api_key'] ?? null) ? trim($settings['api_key']) : '';
        if ($apiKey === '') {
            throw new RuntimeException("Embeddings provider API key for 'gemini' is empty.");
        }

        $deprecatedModels = ['all-MiniLM-L6-v2', 'text-embedding-004', 'models/embedding-001'];
        $resolvedModel = is_string($model) && trim($model) !== '' && ! in_array(trim($model), $deprecatedModels, true)
            ? trim($model)
            : $this->defaultEmbeddingModel();

        return new GeminiEmbeddingsProvider(
            key: $apiKey,
            model: $resolvedModel,
        );
    }
}
