<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('ticket')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'priority' => ['required', 'in:low,medium,high'],
        ];

        if ($this->user()?->isStaff()) {
            $rules['status'] = ['required', 'in:open,in_progress,resolved'];
            $rules['assigned_to'] = [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'agent'),
            ];

            if ($this->user()->isAgent()) {
                $rules['assigned_to'][] = Rule::in([$this->user()->id]);
            }
        }

        return $rules;
    }
}
