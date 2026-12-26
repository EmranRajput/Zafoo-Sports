<?php

namespace Tests\Feature;

use App\Livewire\QuoteRequestForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class QuoteRequestFormTest extends TestCase
{
    use RefreshDatabase;

    private const REQUEST = [
        'team' => 'Northside',
        'email' => 'coach@example.com',
        'product' => 'court',
        'quantity' => '24',
    ];

    public function test_accepts_a_kit_request_once_then_clears_the_form(): void
    {
        $form = Livewire::test(QuoteRequestForm::class);
        foreach (config('teamwear') as $kit) {
            $form->assertSee($kit['name']);
        }

        $form->set(self::REQUEST)
            ->set('notes', '  Blue and white  ')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSet('email', '')
            ->assertSee('We received your quote request.')
            ->call('submit');

        $this->assertDatabaseCount('quote_requests', 1);
        $this->assertDatabaseHas('quote_requests', self::REQUEST + ['notes' => 'Blue and white']);

        $form->call('startAnother')
            ->assertSet('submitted', false)
            ->assertSee('Select a product')
            ->set(self::REQUEST)
            ->set('product', 'other')
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('quote_requests', ['product' => 'other', 'notes' => null]);
    }

    public function test_invalid_requests_report_field_errors_without_saving(): void
    {
        Livewire::test(QuoteRequestForm::class)
            ->call('submit')
            ->assertHasErrors(['team' => 'required', 'email' => 'required', 'product' => 'required', 'quantity' => 'required'])
            ->set([
                'team' => '  ',
                'email' => 'invalid',
                'product' => 'missing-kit',
                'quantity' => '0',
                'notes' => str_repeat('a', 1201),
            ])
            ->call('submit')
            ->assertHasErrors(['team' => 'required', 'email' => 'email', 'product' => 'in', 'quantity' => 'between', 'notes' => 'max'])
            ->assertSeeHtml('aria-describedby="quote-product-error"')
            ->assertSet('submitted', false);

        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_rate_limit_blocks_excess_requests_and_allows_retry_after_a_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            Livewire::test(QuoteRequestForm::class)->set(self::REQUEST)->call('submit')->assertHasNoErrors();
        }

        $form = Livewire::test(QuoteRequestForm::class)
            ->set(self::REQUEST)
            ->call('submit')
            ->assertHasErrors('request')
            ->assertSet('submitted', false);

        $this->assertDatabaseCount('quote_requests', 5);
        $this->travel(61)->seconds();
        $form->call('submit')->assertHasNoErrors()->assertSet('submitted', true);
        $this->assertDatabaseCount('quote_requests', 6);
    }
}
