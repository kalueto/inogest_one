<?php

namespace App\Services;

use App\Models\Audit;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\Messages\SlackMessage;

class AlertService
{
    /**
     * Notificar acesso suspeito ao dashboard
     */
    public static function notifySuspiciousAccess(Audit $audit): void
    {
        $message = sprintf(
            "🚨 Acesso suspeito detectado!\n\nUsuário: %s\nAção: %s\nIP: %s\nHorário: %s\nUser Agent: %s",
            $audit->actor?->name ?? 'Sistema',
            $audit->action,
            $audit->ip_address,
            $audit->created_at->format('d/m/Y H:i:s'),
            $audit->user_agent
        );

        // Log
        Log::warning('Suspicious access detected', [
            'audit_id' => $audit->id,
            'actor' => $audit->actor?->name,
            'ip' => $audit->ip_address,
        ]);

        // Email
        if (config('mail.default')) {
            try {
                Mail::raw($message, function ($mail) {
                    $mail->to(config('mail.from.address'))
                        ->subject('🚨 Alerta: Acesso Suspeito Detectado');
                });
            } catch (\Exception $e) {
                Log::error('Failed to send suspicious access email', ['error' => $e->getMessage()]);
            }
        }

        // Slack
        if (config('services.slack.notifications.bot_user_oauth_token')) {
            try {
                self::sendSlackNotification($message);
            } catch (\Exception $e) {
                Log::error('Failed to send Slack notification', ['error' => $e->getMessage()]);
            }
        }
    }

    /**
     * Notificar pico de performance
     */
    public static function notifyPerformanceSpike(array $metrics): void
    {
        $message = sprintf(
            "⚠️ Pico de Performance Detectado!\n\nQuery: %s\nTempo: %.2fms\nThreshold: %.2fms\nTimestamp: %s",
            $metrics['query'] ?? 'N/A',
            $metrics['time'] ?? 0,
            $metrics['threshold'] ?? 1000,
            now()->format('d/m/Y H:i:s')
        );

        Log::warning('Performance spike detected', $metrics);

        // Email
        if (config('mail.default')) {
            try {
                Mail::raw($message, function ($mail) {
                    $mail->to(config('mail.from.address'))
                        ->subject('⚠️ Alerta: Pico de Performance');
                });
            } catch (\Exception $e) {
                Log::error('Failed to send performance spike email', ['error' => $e->getMessage()]);
            }
        }

        // Slack
        if (config('services.slack.notifications.bot_user_oauth_token')) {
            try {
                self::sendSlackNotification($message);
            } catch (\Exception $e) {
                Log::error('Failed to send Slack notification', ['error' => $e->getMessage()]);
            }
        }
    }

    /**
     * Notificar múltiplas tentativas de acesso falhas
     */
    public static function notifyFailedAccessAttempts(int $count, string $ip): void
    {
        $message = sprintf(
            "🔒 Múltiplas Tentativas de Acesso Falhas!\n\nTotal: %d tentativas\nIP: %s\nPeríodo: últimos 10 minutos\nTimestamp: %s",
            $count,
            $ip,
            now()->format('d/m/Y H:i:s')
        );

        Log::warning('Multiple failed access attempts', [
            'count' => $count,
            'ip' => $ip,
        ]);

        // Email
        if (config('mail.default')) {
            try {
                Mail::raw($message, function ($mail) {
                    $mail->to(config('mail.from.address'))
                        ->subject('🔒 Alerta: Tentativas de Acesso Falhas');
                });
            } catch (\Exception $e) {
                Log::error('Failed to send failed attempts email', ['error' => $e->getMessage()]);
            }
        }

        // Slack
        if (config('services.slack.notifications.bot_user_oauth_token')) {
            try {
                self::sendSlackNotification($message);
            } catch (\Exception $e) {
                Log::error('Failed to send Slack notification', ['error' => $e->getMessage()]);
            }
        }
    }

    /**
     * Enviar notificação para Slack
     */
    private static function sendSlackNotification(string $message): void
    {
        $webhookUrl = config('services.slack.notifications.bot_user_oauth_token');
        
        if (!$webhookUrl) {
            return;
        }

        $data = json_encode([
            'text' => $message,
            'channel' => config('services.slack.notifications.channel', '#alerts'),
        ]);

        $ch = curl_init($webhookUrl);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data),
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        if ($result === false) {
            throw new \Exception('Slack notification failed');
        }
    }

    /**
     * Verificar se acesso é fora do horário comercial
     */
    public static function isOutsideBusinessHours(): bool
    {
        $hour = now()->hour;
        $dayOfWeek = now()->dayOfWeek;

        // Sábado (6) ou Domingo (0)
        if ($dayOfWeek === 0 || $dayOfWeek === 6) {
            return true;
        }

        // Antes das 8h ou depois das 18h
        if ($hour < 8 || $hour >= 18) {
            return true;
        }

        return false;
    }
}
