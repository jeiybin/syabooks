<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        Category::query()->create($validated);

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Kategori berhasil ditambahkan.');
    }
}
