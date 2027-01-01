# Autum Chatbot Tool — Google Gemini

Pacote oficial de integração com o **Google Gemini** para o **Autum Chatbot**, provendo modelos de linguagem (LLM), embeddings para RAG, toolkit NeuronAI, validação real de chaves e onboarding guiado via Google AI Studio.

| Metadado | Valor |
| --- | --- |
| **Pacote Composer** | `autum/chatbot-tool-gemini` |
| **App Name** | `gemini` |
| **Versão** | `2.0.0` |
| **Namespace** | `Autum\Chatbot\Tools\Gemini\` |
| **Capacidades** | LLM Provider · Embeddings Provider · NeuronAI Toolkit · Teste de Credenciais · UI Guiada Declarativa |
| **Auto-Discovery** | `GeminiServiceProvider` |
| **Licença** | MIT |

---

## Visão Geral

O `autum/chatbot-tool-gemini` encapsula toda a integração com a **Google Gemini API** em um pacote Composer independente. Ele implementa `LlmProviderPluginInterface` e `EmbeddingsProviderPluginInterface` do `autum/chatbot-tool-sdk`, permitindo que Agentes de IA e Bases de Conhecimento (RAG) utilizem modelos Gemini com configuração em 30 segundos.

---

## Capacidades

- **LLM Provider (`LlmProviderPluginInterface`):**
  - Modelo padrão: `gemini-flash-lite-latest`
  - Modelos pré-listados: `gemini-flash-lite-latest`, `gemini-flash-latest`, `gemini-3.1-flash-lite`, `gemini-pro-latest`
- **Embeddings Provider (`EmbeddingsProviderPluginInterface`):**
  - Modelo padrão: `gemini-embedding-001` (normaliza automaticamente aliases legados como `text-embedding-004` e `models/embedding-001`).
- **NeuronAI Toolkit (`GeminiToolkit`):**
  - `list_models` — consulta modelos disponíveis na conta Google AI Studio.
- **Teste real de credenciais:** valida a chave em `GET https://generativelanguage.googleapis.com/v1beta/models` com header `x-goog-api-key`, filtrando modelos `gemini-*` disponíveis e exibindo a mensagem exata do Google em caso de erro.
- **Onboarding guiado BYOK:** card em 3 passos com atalho direto para gerar chave gratuita no Google AI Studio, badge de plano gratuito, traduções próprias (`pt_BR`, `en`, `es`) e ícone SVG.

---

## Requisitos

- PHP `>= 8.2`
- Laravel `11.x` ou `12.x` (`illuminate/http`, `illuminate/support`)
- `autum/chatbot-tool-sdk` `^0.1`
- Conta Google com chave gerada no [Google AI Studio](https://aistudio.google.com/app/api-keys).

---

## Instalação

### 1. Instalar via Composer

```bash
composer require autum/chatbot-tool-gemini
```

### 2. Sincronizar o catálogo de Tools no Autum Chatbot

```bash
php artisan tools:sync --app=gemini
```

O `GeminiServiceProvider` é descoberto automaticamente pelo Laravel e registra o `GeminiPlugin` no `ToolRegistry`.

---

## Configuração (Schema)

| Campo | Tipo | Obrigatório | Criptografado | Seção na UI | Descrição |
| --- | --- | --- | --- | --- | --- |
| `api_key` | `string` (`password`) | Sim | Sim | Principal | Chave de API do Google Gemini (`AIzaSy...`) gerada no Google AI Studio. |

---

## Uso & Actions

### Validar credenciais via plugin

```php
$plugin = app(\Autum\Chatbot\ToolSdk\ToolRegistry::class)->find('gemini');

$result = $plugin->testCredentials([
    'api_key' => 'AIzaSy...',
]);
```

### Instanciar provedor LLM ou Embeddings

```php
/** @var \Autum\Chatbot\Tools\Gemini\GeminiPlugin $plugin */
$plugin = app(\Autum\Chatbot\ToolSdk\ToolRegistry::class)->find('gemini');

$aiProvider = $plugin->makeAiProvider(
    settings: ['api_key' => 'AIzaSy...'],
    model: 'gemini-flash-lite-latest',
);

$embeddingsProvider = $plugin->makeEmbeddingsProvider(
    settings: ['api_key' => 'AIzaSy...'],
    model: 'gemini-embedding-001',
);
```

---

## Estrutura do Pacote

```text
autum/chatbot-tool-gemini/
├── composer.json
├── README.md
├── resources/
│   ├── icon.svg
│   └── lang/
│       ├── en.json
│       ├── es.json
│       └── pt_BR.json
└── src/
    ├── GeminiPlugin.php
    ├── GeminiServiceProvider.php
    ├── GeminiToolkit.php
    └── Actions/
        └── ListModels.php
```

---

## Segurança e Desenvolvimento

- **Credenciais seguras:** a `api_key` é armazenada criptografada em repouso pelo host e transmitida somente via header HTTP `x-goog-api-key` (nunca na querystring).
- **Formatação:** siga PSR-12 / Laravel Pint (`./vendor/bin/pint`).
- **Commits:** utilize [Conventional Commits](https://www.conventionalcommits.org/).
- **Licença:** distribuído sob a licença MIT.
