<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Support\Telepon;
use App\Support\Username;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $aturan = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'no_telp' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];

        // Hanya member yang login memakai username.
        if ($this->user()->isPelanggan()) {
            $aturan['username'] = ['sometimes', 'required', ...Username::aturan($this->user()->id)];
        }

        return $aturan;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['no_telp' => Telepon::normalisasi($this->input('no_telp'))]);

        if ($this->has('username')) {
            $this->merge(['username' => Username::normalisasi($this->input('username'))]);
        }
    }
}
