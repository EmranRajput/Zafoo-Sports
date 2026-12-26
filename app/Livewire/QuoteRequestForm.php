<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

class QuoteRequestForm extends Component
{
    public string $team = '';

    public string $email = '';

    public string $product = '';

    public string $quantity = '';

    public string $notes = '';

    #[Locked]
    public bool $submitted = false;

    private function products(): array
    {
        return array_column(config('teamwear'), 'name', 'fit') + ['other' => 'Multiple products or other'];
    }

    public function submit(): void
    {
        if ($this->submitted) {
            return;
        }

        $this->team = trim($this->team);
        $this->email = trim($this->email);
        $this->notes = trim($this->notes);

        $data = $this->validate([
            'team' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'product' => ['required', Rule::in(array_keys($this->products()))],
            'quantity' => ['required', 'integer', 'between:1,99999'],
            'notes' => ['nullable', 'string', 'max:1200'],
        ]);

        try {
            if (RateLimiter::increment('quote-requests:'.request()->ip(), 60) > 5) {
                $this->addError('request', 'Too many requests. Please wait a minute and try again.');

                return;
            }

            $data['notes'] = $this->notes === '' ? null : $this->notes;
            DB::table('quote_requests')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        } catch (QueryException) {
            $this->addError('request', 'We could not save your request. Please try again later.');

            return;
        }

        $this->reset();
        $this->submitted = true;
    }

    public function startAnother(): void
    {
        $this->reset();
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.quote-request-form', ['products' => $this->products()]);
    }
}
