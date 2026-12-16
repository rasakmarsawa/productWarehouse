<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->input('type', $this->input('correction_type'));

        $rules = [
            'idempotency_key' => ['required', 'uuid', Rule::unique('stock_transactions', 'idempotency_key')],
            'item_id' => ['required', 'exists:items,id'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1'],
            'party_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];

        if (in_array($type, ['CORRECTION_IN', 'CORRECTION_OUT'], true)) {
            $rules['notes'] = ['required', 'string', 'min:5'];
            $rules['party_name'] = ['nullable'];
        } else {
            $rules['party_name'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'idempotency_key.required' => 'Kunci idempotensi wajib diisi.',
            'idempotency_key.uuid' => 'Kunci idempotensi tidak valid.',
            'idempotency_key.unique' => 'Transaksi dengan kunci idempotensi ini sudah tercatat.',
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Tanggal transaksi harus berupa tanggal yang valid.',
            'transaction_date.before_or_equal' => 'Tanggal transaksi tidak boleh lebih dari hari ini.',
            'quantity.required' => 'Kuantitas wajib diisi.',
            'quantity.integer' => 'Kuantitas harus berupa bilangan bulat.',
            'quantity.min' => 'Kuantitas minimal 1.',
            'party_name.required' => 'Pihak terkait wajib diisi.',
            'party_name.string' => 'Pihak terkait harus berupa teks.',
            'notes.required' => 'Alasan koreksi wajib diisi.',
            'notes.min' => 'Alasan koreksi minimal 5 karakter.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (empty($this->input('idempotency_key'))) {
            $this->merge(['idempotency_key' => (string) \Illuminate\Support\Str::uuid()]);
        }
    }
}
