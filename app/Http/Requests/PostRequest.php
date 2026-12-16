<?php

namespace App\Http\Requests;

use App\Data\PostData;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'max:255',
                'min:3',
            ],
            'message.required' => 'Please, write something to post',
            'message.max' => 'Posts must be less than 255 characters',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function toDTO(): PostData
    {
        return new PostData(...$this->validated());
    }
}
