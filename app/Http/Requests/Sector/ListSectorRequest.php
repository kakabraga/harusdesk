<?php

namespace App\Http\Requests\Sector;

use App\DTOs\Sector\SectorFilterDTO;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ListSectorRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function toDTO(): SectorFilterDTO
    {
        return new SectorFilterDTO(
            name: $this->filled('name') ? (string) $this->input('name') : null,
            active: $this->has('active') && $this->input('active') !== null ? $this->boolean('active') : null,
            perPage: (int) $this->input('per_page', 15),
        );
    }
}
