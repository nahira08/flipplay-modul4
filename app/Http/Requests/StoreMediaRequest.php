<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');
        $media = $this->route('media');

        $uniqueTitle = Rule::unique('media', 'title');

        if ($media) {
            $uniqueTitle->ignore($media->id);
        }

        return [
            'title' => [
                $isPatch ? 'sometimes' : 'required',
                'required',
                'string',
                'max:255',
                $uniqueTitle,
            ],

            'genre' => [
                $isPatch ? 'sometimes' : 'required',
                'required',
                'string',
                'max:255',
            ],

            'year' => [
                $isPatch ? 'sometimes' : 'required',
                'required',
                'integer',
                'min:1',
                'max:' . date('Y'),
            ],

            'type' => [
                $isPatch ? 'sometimes' : 'required',
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah tersedia',
            'genre.required' => 'Genre wajib diisi',
            'year.required' => 'Tahun rilis wajib diisi',
            'year.integer' => 'Tahun harus berupa angka bulat',
            'year.min' => 'Tahun rilis tidak valid',
            'year.max' => 'Tahun rilis tidak boleh melebihi tahun sekarang',
            'type.required' => 'Jenis media wajib diisi',
        ];
    }
}