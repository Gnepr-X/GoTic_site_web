<?php

namespace App\Services;

use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $apiUrl;

    public function __construct()
    {
        $phoneId = config('services.whatsapp.phone_id');
        $this->apiUrl = "https://graph.facebook.com/v20.0/{$phoneId}/messages";
    }

    public function sendQuoteNotification(QuoteRequest $quote): bool
    {
        $token = config('services.whatsapp.token');
        $adminNumber = config('services.whatsapp.admin_number');

        if (empty($token) || empty($adminNumber)) {
            Log::warning('WhatsApp non configuré : token ou numéro admin manquant.');
            return false;
        }

        $text = "🟦 *Nouvelle demande de devis - GoTIC*\n\n"
            . "👤 Nom : {$quote->full_name}\n"
            . "📧 Email : {$quote->email}\n"
            . "📱 Téléphone : {$quote->phone}\n"
            . ($quote->company ? "🏢 Société : {$quote->company}\n" : '')
            . ($quote->service ? "🛠️ Service : {$quote->service->title}\n" : '')
            . "📝 Message : {$quote->message}\n\n"
            . "Reçu le " . $quote->created_at->format('d/m/Y à H:i');

        try {
            $response = Http::withToken($token)->post($this->apiUrl, [
                'messaging_product' => 'whatsapp',
                'to' => $adminNumber,
                'type' => 'text',
                'text' => ['body' => $text],
            ]);

            if ($response->successful()) {
                $quote->update(['whatsapp_sent' => true]);
                return true;
            }

            Log::error('Echec envoi WhatsApp: ' . $response->body());
            return false;
        } catch (\Throwable $e) {
            Log::error('Exception envoi WhatsApp: ' . $e->getMessage());
            return false;
        }
    }

    public static function waMeLink(QuoteRequest $quote): string
    {
        $adminNumber = config('services.whatsapp.admin_number', '2250747637563');
        $text = urlencode("Nouvelle demande de devis de {$quote->full_name} ({$quote->phone}) : {$quote->message}");
        return "https://wa.me/{$adminNumber}?text={$text}";
    }
}