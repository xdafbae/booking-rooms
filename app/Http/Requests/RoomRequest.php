<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $price = preg_replace('/\D+/', '', (string) $this->input('price', '0'));
        $this->merge(['price' => $price]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:single,double,suite,deluxe'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:available,unavailable'],
            'price' => ['required', 'integer', 'min:0'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kamar wajib diisi.',
            'type.required' => 'Tipe kamar wajib dipilih.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'capacity.integer' => 'Kapasitas harus berupa angka.',
            'capacity.min' => 'Kapasitas minimal 1.',
            'status.required' => 'Status wajib dipilih.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal 0.',
            'facilities.*.exists' => 'Fasilitas tidak valid.',
        ];
    }
}