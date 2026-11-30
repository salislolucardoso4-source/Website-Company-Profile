<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Notification;
use App\Services\ContactMessageService;
use App\Services\ServiceCatalogService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactService,
        protected ServiceCatalogService $serviceService
    ) {}

    public function index()
    {
        $services = $this->serviceService->getActiveServices();
        return view('front.contact', compact('services'));
    }

    public function store(StoreContactMessageRequest $request)
    {
        $message = $this->contactService->submitInquiry($request->validated());

        Notification::create([
            'title' => "Inquiry Baru: {$message->name}",
            'message' => "Permintaan konsultasi mengenai " . ($message->service_interest ?: 'General Consultation') . " dari " . ($message->company ?: 'Klien') . " ({$message->email})",
            'type' => 'info',
            'icon' => 'bi-envelope-check-fill',
            'action_url' => route('admin.messages.show', $message->id),
            'is_read' => false,
        ]);

        return redirect()->back()->with('success_message', match (app()->getLocale()) {
            'tet' => "Obrigado barak! Ita-nia mensajen simu ona. Ami-nia ekipa sei kontaktu Ita lalais.",
            'pt' => "Muito obrigado! Sua mensagem foi recebida com sucesso. Nossa equipe entrará em contato em breve.",
            'id' => "Terima kasih! Pesan dan permintaan konsultasi Anda telah kami terima. Tim kami akan segera menghubungi Anda.",
            default => "Thank you! Your consultation request has been received. Our enterprise team will get in touch shortly.",
        });
    }
}
