<?php

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;

class HeartbeatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->attributes->has('server');
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'hostname' => ['nullable', 'string', 'max:255'],
            'cpu_cores' => ['nullable', 'integer', 'min:1', 'max:65535'],
        ];
    }
}
