<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isBuyer() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'proof.max' => 'Ukuran bukti pembayaran maksimal 4 MB.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $requiresProof = in_array($this->input('payment_method'), ['bank_transfer', 'ewallet'], true);

            if ($requiresProof && ! $this->hasFile('proof')) {
                $validator->errors()->add('proof', 'Bukti pembayaran wajib diunggah untuk metode transfer atau e-wallet.');
            }
        });
    }
}
