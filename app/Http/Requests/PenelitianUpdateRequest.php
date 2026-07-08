<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenelitianUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'jenis_publikasi' => ['required', 'string', 'max:255'],
            'nama_jurnal' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'link_publikasi' => ['required', 'url'],
            'ringkasan' => ['nullable', 'string'],
        ];
    }
}
