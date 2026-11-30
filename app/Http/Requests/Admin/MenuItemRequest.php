<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('menu') ?? $this->route('id');

        return [
            'parent_id'   => ['nullable', 'exists:menu_items,id', function ($attribute, $value, $fail) use ($id) {
                if ($id && $value == $id) {
                    $fail('A menu item cannot be a parent of itself.');
                }
            }],
            'title_en'    => ['required', 'string', 'max:191'],
            'title_tet'   => ['nullable', 'string', 'max:191'],
            'title_pt'    => ['nullable', 'string', 'max:191'],
            'title_id'    => ['nullable', 'string', 'max:191'],
            'url'         => ['required', 'string', 'max:255'],
            'target'      => ['required', 'in:_self,_blank'],
            'icon'        => ['nullable', 'string', 'max:100'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['nullable'],
            'location'    => ['required', 'in:header,footer'],
        ];
    }

    public function messages(): array
    {
        return [
            'title_en.required' => 'The English menu title is required.',
            'url.required'      => 'The Menu URL or link path is required.',
            'parent_id.exists'  => 'Selected parent menu does not exist.',
        ];
    }
}
