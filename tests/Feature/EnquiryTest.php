<?php

namespace Tests\Feature;

use App\Mail\EnquiryConfirmation;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    private array $valid = [
        'name' => 'Sam Learner',
        'email' => 'sam@example.com',
        'phone' => '07000 000000',
        'area' => 'Lymington',
        'message' => 'I would like to start lessons.',
    ];

    public function test_a_valid_enquiry_is_saved_and_emailed(): void
    {
        Mail::fake();

        $this->postJson('/api/enquiries', $this->valid)->assertCreated()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('enquiries', ['email' => 'sam@example.com', 'area' => 'Lymington']);
        Mail::assertSent(EnquiryReceived::class, fn ($mail) => $mail->hasTo(config('sailthrough.enquiry_to')));
        Mail::assertSent(EnquiryConfirmation::class, fn ($mail) => $mail->hasTo('sam@example.com'));
    }

    public function test_name_email_and_area_are_required(): void
    {
        $this->postJson('/api/enquiries', [])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'area']);
    }

    public function test_an_unknown_area_is_rejected(): void
    {
        $this->postJson('/api/enquiries', [...$this->valid, 'area' => 'Atlantis'])
            ->assertUnprocessable()->assertJsonValidationErrors(['area']);
    }

    public function test_other_area_keeps_the_typed_town(): void
    {
        Mail::fake();

        $this->postJson('/api/enquiries', [...$this->valid, 'area' => 'Other', 'area_other' => 'Ringwood'])->assertCreated();

        $this->assertSame('Ringwood', Enquiry::first()->areaLabel());
    }

    public function test_bots_filling_the_honeypot_are_ignored(): void
    {
        Mail::fake();

        $this->postJson('/api/enquiries', [...$this->valid, 'website' => 'http://spam.example'])->assertCreated();

        $this->assertDatabaseCount('enquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_a_plain_form_post_redirects_to_the_thank_you_page(): void
    {
        Mail::fake();

        $this->post('/api/enquiries', $this->valid)->assertRedirect('/thank-you/');
    }

    public function test_a_mail_failure_does_not_lose_the_enquiry(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));

        $this->postJson('/api/enquiries', $this->valid)->assertCreated();

        $this->assertDatabaseCount('enquiries', 1);
    }

    public function test_both_emails_render_with_branding(): void
    {
        $enquiry = Enquiry::create([...$this->valid, 'name' => 'Sam <b>Learner</b>']);

        $toMike = (new EnquiryReceived($enquiry))->render();
        $this->assertStringContainsString('sail-through-logo.png', $toMike);
        $this->assertStringContainsString('Sam &lt;b&gt;Learner', $toMike);
        $this->assertStringNotContainsString('<b>Learner', $toMike);

        $toPupil = (new EnquiryConfirmation($enquiry))->render();
        $this->assertStringContainsString('sail-through-logo.png', $toPupil);
        $this->assertStringContainsString('07725 611 476', $toPupil);
    }

    public function test_old_about_page_redirects_home(): void
    {
        $this->get('/about/')->assertStatus(301)->assertRedirect('/');
    }
}
