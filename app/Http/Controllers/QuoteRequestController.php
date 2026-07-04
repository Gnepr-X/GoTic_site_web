<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use App\Services\WhatsAppService;

class QuoteRequestController extends Controller
{
    public function store(StoreQuoteRequest $request, WhatsAppService $whatsApp)
    {
        $quote = QuoteRequest::create($request->validated());

        $whatsApp->sendQuoteNotification($quote);

        return back()
            ->with('success', 'Votre demande a bien été envoyée ! Notre équipe vous contactera très rapidement.')
            ->with('wa_link', WhatsAppService::waMeLink($quote));
    }
}