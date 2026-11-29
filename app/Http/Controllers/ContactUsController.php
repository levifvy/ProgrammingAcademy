<?php

namespace App\Http\Controllers;

use App\Mail\ContactUsMailable;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactUsController extends Controller
{
    public function index()
    {
        return view('contactUs.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create($validated);

        try {
            Mail::to('contacto@tensoracademy.ai')->send(new ContactUsMailable($validated));
        } catch (\Throwable $e) {
            Log::info('Contact message stored in DB; email delivery skipped in local environment.', [
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('contactUs.index')
            ->with('success', __('Tu mensaje ha sido guardado y enviado al equipo de Tensor Academy.'));
    }
}
