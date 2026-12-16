<?php

namespace App\Http\Requests;

use App\Data\Auth\LoginData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class LoginRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->email)) {
            $this->merge([
                'email' => Str::lower(trim($this->email)),
            ]);
        }
    }
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    public function toDTO(): LoginData
    {
        return new LoginData(...$this->validated());
    }

    public function authorize(): bool
    {
        return true;
    }
}
