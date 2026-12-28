<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canManageProducts() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:100000', 'max:100000000'],
            'condition_grade' => ['required', Rule::in(array_keys(Product::CONDITIONS))],
            'storage' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'battery_health' => ['required', 'integer', 'between:1,100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in([Product::STATUS_AVAILABLE, Product::STATUS_ARCHIVED])],
            'seller_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'seller')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.max' => 'Nama produk maksimal 191 karakter.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'image.image' => 'File gambar produk tidak valid.',
            'image.max' => 'Ukuran gambar produk maksimal 2 MB.',
        ];
    }
}
