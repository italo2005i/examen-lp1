<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_is_public(): void
    {
        $this->get('/contacto')
            ->assertOk()
            ->assertSee('Escríbenos al local.')
            ->assertSee('Consulta de un producto');
    }

    public function test_contact_requires_a_human_check(): void
    {
        Mail::fake();

        $this->postJson('/api/contact', [
            'email' => 'ana@correo.test',
            'asunto' => 'consulta',
            'mensaje' => 'Quiero saber si hay arroz extra.',
        ])->assertStatus(422)->assertJsonValidationErrors('turnstile');

        Mail::assertNothingSent();
    }

    public function test_contact_sends_mail_when_turnstile_passes(): void
    {
        Mail::fake();
        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => true]),
        ]);

        $this->postJson('/api/contact', $this->payload())
            ->assertOk()
            ->assertJsonPath('message', 'Mensaje enviado. Te responderemos a tu correo.');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo(config('services.contact.inbox'))
                && $mail->email === 'ana@correo.test'
                && $mail->asunto === 'Consulta de un producto';
        });
    }

    public function test_contact_rejects_a_failed_turnstile_check(): void
    {
        Mail::fake();
        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => false]),
        ]);

        $this->postJson('/api/contact', $this->payload())
            ->assertStatus(422)
            ->assertJsonValidationErrors('turnstile');

        Mail::assertNothingSent();
    }

    public function test_honeypot_does_not_send_mail(): void
    {
        Mail::fake();
        Http::fake();

        $this->postJson('/api/contact', $this->payload(['website' => 'https://spam.test']))
            ->assertOk();

        Mail::assertNothingSent();
        Http::assertNothingSent();
    }

    private function payload(array $extra = []): array
    {
        return array_merge([
            'email' => 'ana@correo.test',
            'asunto' => 'consulta',
            'mensaje' => 'Quiero saber si hay arroz extra.',
            'turnstile' => 'token-de-prueba',
        ], $extra);
    }
}
