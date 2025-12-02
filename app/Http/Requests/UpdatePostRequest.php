<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title' => ['sometimes','required','string','max:180'],
            'slug'  => ['nullable','string','max:200', Rule::unique('posts','slug')->ignore($id)],            
            'content' => ['sometimes','required','string'],
            'cover'   => ['nullable','image','mimes:jpg,jpeg,png,webp','max:5120'],
            'category'=> ['sometimes','required','in:omra,economique,confort,ramadan'],
            'status'  => ['sometimes','required','in:draft,published'],
            'published_at' => ['nullable','date'],
            'seo_title' => ['nullable','string','max:180'],
            'meta_description' => ['nullable','string','max:255'],
            'canonical_url' => ['nullable','url'],
            'og_image' => ['nullable','url'],
        ];
    }
}
