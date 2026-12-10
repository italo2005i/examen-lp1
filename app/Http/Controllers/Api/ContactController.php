<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessage;
use App\Services\TurnstileVerifier;
use App\Support\ContactTopics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function store(Request $request, TurnstileVerifier $turnstile): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'asunto' => ['required', Rule::in(array_keys(ContactTopics::OPTIONS))],
            'mensaje' => ['required', 'string', 'min:10', 'max:2000'],
            'turnstile' => ['required', 'string'],
            'website' => ['nullable', 'string', 'max:200'],
        ], [
            'email.required' => 'Escribe tu correo.',
            'email.email' => 'Ese correo no es válido.',
            'asunto.required' => 'Elige un motivo.',
            'asunto.in' => 'Elige un motivo de la lista.',
            'mensaje.required' => 'Escribe tu comentario.',
            'mensaje.min' => 'El comentario es muy corto.',
            'mensaje.max' => 'El comentario es demasiado largo.',
            'turnstile.required' => 'Confirma que no eres un robot.',
        ]);

        // Campo oculto: si viene lleno, es un robot. Respondemos igual para no delatarlo.
        if (filled($data['website'] ?? null)) {
            return response()->json([
                'message' => 'Mensaje enviado. Te responderemos a tu correo.',
            ]);
        }

        if (! $turnstile->passes($data['turnstile'], $request->ip())) {
            throw ValidationException::withMessages([
                'turnstile' => 'No pudimos comprobar que no eres un robot. Inténtalo de nuevo.',
            ]);
        }

        //encargado de enviar el correo

        Mail::to(config('services.contact.inbox'))->send(new ContactMessage(
            email: $data['email'],
            asunto: ContactTopics::OPTIONS[$data['asunto']],
            mensaje: $data['mensaje'],
        ));

        return response()->json([
            'message' => 'Mensaje enviado. Te responderemos a tu correo.',
        ]);
    }
}
