<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class OmraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // autorise l'utilisation
    }

    /**
     * (Optionnel mais pratique) : accepte plusieurs variantes et
     * mappe vers les valeurs BDD exactes.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('status')) {
            $map = [
                'brouillon' => 'Brouillon',
                'draft'     => 'Brouillon',
                'publier'   => 'Publier',
                'published' => 'Publier',
                'archiver'  => 'Archiver',
                'archived'  => 'Archiver',
            ];
            $s = Str::lower((string) $this->input('status'));
            if (isset($map[$s])) {
                $this->merge(['status' => $map[$s]]);
            }
        }
    }

    public function rules(): array
    {
        $allowed = ['Brouillon', 'Publier', 'Archiver'];

        // POST /omras (création)
        if ($this->isMethod('post')) {
            return [
                // ⬇︎ Ajoute ici tes autres règles (title, dates, etc.) si besoin
                'status' => ['nullable', Rule::in($allowed)], // par défaut en BDD: Brouillon
            ];
        }

        // PUT/PATCH /omras/{id} (mise à jour)
        return [
            // ⬇︎ Ajoute ici tes autres règles si besoin
            'status' => ['sometimes', 'nullable', Rule::in($allowed)],
        ];
    }
}