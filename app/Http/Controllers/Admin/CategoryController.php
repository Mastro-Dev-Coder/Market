<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount([
                'listings',
                'listings as active_listings_count' => fn ($query) => $query->active(),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
            'icons' => config('vicino.category_icons'),
            'colors' => config('vicino.category_colors'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        Category::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug($validated['name']),
            'icon' => $validated['icon'],
            'color' => $validated['color'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', 'Categoria "'.$validated['name'].'" creata.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        $data = [
            'name' => $validated['name'],
            'icon' => $validated['icon'],
            'color' => $validated['color'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($category->name !== $validated['name']) {
            $data['slug'] = $this->uniqueSlug($validated['name'], $category->id);
        }

        $category->update($data);

        return back()->with('status', 'Categoria "'.$category->name.'" aggiornata.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->listings()->exists()) {
            return back()->with('error', 'Non puoi eliminare "'.$category->name.'": contiene ancora annunci. Sposta o elimina prima gli annunci.');
        }

        $name = $category->name;
        $category->delete();

        return back()->with('status', 'Categoria "'.$name.'" eliminata.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCategory(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'icon' => ['required', 'string', Rule::in(array_keys(config('vicino.category_icons')))],
            'color' => ['required', 'string', Rule::in(array_keys(config('vicino.category_colors')))],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'icon.in' => 'Scegli un\'icona dall\'elenco.',
            'color.in' => 'Scegli un colore dall\'elenco.',
        ], [
            'name' => 'nome',
            'icon' => 'icona',
            'color' => 'colore',
            'description' => 'descrizione',
            'sort_order' => 'ordinamento',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'categoria';
        $slug = $base;
        $counter = 2;

        while (Category::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
