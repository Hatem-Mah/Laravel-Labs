<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('posts', 'title')->ignore($post?->id),
            ],
            'description' => ['required', 'string', 'min:10'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}
