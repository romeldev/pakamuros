<?php

namespace Modules\Log\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ServiceNotifier
{
    protected string $serviceName;
    protected string $cacheKey;
    protected string $botToken;
    protected string $chatId;

    public function __construct(string $serviceName)
    {
        $this->serviceName = $serviceName;
        $this->cacheKey = "service_status:{$serviceName}";
        $this->botToken = config('log.telegram.bot_token');
        $this->chatId = config('log.telegram.chat_id');
    }

    public function notifyError(string $errorMessage): void
    {
        $lastError = Cache::get($this->cacheKey);

        if ($lastError === $errorMessage) {
            // Ya se notificó este error → no hacer nada
            return;
        }

        // Notificar por Telegram
        $this->sendTelegramMessage("🚨 Servicio <b>{$this->serviceName}</b> con error: {$errorMessage}", "HTML");

        // Guardar este error por 10 minutos o hasta recuperación
        // Cache::put($this->cacheKey, $errorMessage, now()->addMinutes(10));
        Cache::put($this->cacheKey, $errorMessage); // notificar solo una ves hasta que se recupere
    }

    public function notifyRecovery(): void
    {
        if (Cache::has($this->cacheKey)) {
            Cache::forget($this->cacheKey);
            $this->sendTelegramMessage("✅ Servicio <b>{$this->serviceName}</b> se ha restablecido!", "HTML");
        }
    }

    protected function sendTelegramMessage(string $text, $parseMode = 'MarkdownV2'): void
    {
        $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";

        Http::post($url, [
            'chat_id' => $this->chatId,
            'text' => $text,
            'parse_mode' => $parseMode,
            'disable_notification' => false
        ]);
    }

    protected function escapeMarkdown(string $text): string
    {
        $specialChars = ['_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!'];
        foreach ($specialChars as $char) {
            $text = str_replace($char, '\\' . $char, $text);
        }
        return $text;
    }
}
