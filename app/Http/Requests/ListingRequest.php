<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('price') && $this->input('price') === '') {
            $this->merge(['price' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $cities = array_merge(...array_values(config('locations.regions')));

        return [
            'title' => ['required', 'string', 'min:8', 'max:90'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'description' => ['required', 'string', 'min:30', 'max:4000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'condition' => ['required', 'string', Rule::in(array_keys(config('vicino.conditions')))],
            'region' => ['required', 'string', Rule::in(array_keys(config('locations.regions')))],
            'city' => ['required', 'string', 'max:80', Rule::in($cities)],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 +().\-]{6,30}$/'],
            'show_phone' => ['nullable', 'boolean'],
            'negotiable' => ['nullable', 'boolean'],
            'shipping' => ['nullable', 'boolean'],
            'images' => [$this->isMethod('post') ? 'required' : 'nullable', 'array', 'min:'.($this->isMethod('post') ? 1 : 0), 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'titolo',
            'category_id' => 'categoria',
            'description' => 'descrizione',
            'price' => 'prezzo',
            'condition' => 'condizione',
            'region' => 'regione',
            'city' => 'città',
            'postal_code' => 'CAP',
            'phone' => 'telefono',
            'images' => 'foto',
            'images.*' => 'foto',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'images.required' => 'Aggiungi almeno una foto per pubblicare l\'annuncio.',
            'images.array' => 'Le foto caricate non sono valide.',
            'images.min' => 'Aggiungi almeno una foto per pubblicare l\'annuncio.',
            'images.max' => 'Puoi caricare al massimo 6 foto.',
            'images.*.image' => 'Ogni file deve essere un\'immagine.',
            'images.*.mimes' => 'Le foto devono essere in formato JPG, PNG o WEBP.',
            'images.*.max' => 'Ogni foto può pesare al massimo 4 MB.',
            'title.min' => 'Il titolo deve avere almeno 8 caratteri.',
            'description.min' => 'La descrizione deve avere almeno 30 caratteri: racconta bene l\'oggetto.',
            'city.in' => 'Scegli una città dall\'elenco.',
            'region.in' => 'Scegli una regione dall\'elenco.',
        ];
    }
}
