<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address_line1' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'string', 'in:cod,card,wallet'],
            'order_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function getFormattedShippingAddress(): string
    {
        $lines = [
            $this->input('full_name'),
            $this->input('address_line1'),
        ];

        if ($this->filled('address_line2')) {
            $lines[] = $this->input('address_line2');
        }

        $lines[] = $this->input('city') . ', ' . $this->input('state') . ' ' . $this->input('postal_code');
        $lines[] = $this->input('country');
        $lines[] = 'Phone: ' . $this->input('phone');
        $lines[] = 'Email: ' . $this->input('email');

        if ($this->filled('order_notes')) {
            $lines[] = '';
            $lines[] = 'Notes: ' . $this->input('order_notes');
        }

        return implode("\n", $lines);
    }
}
