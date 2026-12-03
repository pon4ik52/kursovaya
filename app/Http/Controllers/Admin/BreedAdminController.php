<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Breed;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BreedAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.breeds.index', [
            'breeds' => Breed::withCount('bookings')->orderBy('animal_type')->orderBy('name')->paginate(30),
        ]);
    }

    public function create(): View
    {
        return view('admin.breeds.form', ['breed' => new Breed()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Breed::create($data);

        return redirect()->route('admin.breeds.index')->with('success', 'Порода добавлена.');
    }

    public function edit(Breed $breed): View
    {
        return view('admin.breeds.form', compact('breed'));
    }

    public function update(Request $request, Breed $breed): RedirectResponse
    {
        $breed->update($this->validated($request, $breed));

        return redirect()->route('admin.breeds.index')->with('success', 'Изменения породы сохранены.');
    }

    public function destroy(Breed $breed): RedirectResponse
    {
        if ($breed->bookings()->exists()) {
            return back()->with('error', 'Эту породу нельзя удалить: на неё уже есть заявки.');
        }

        try {
            $breed->delete();
        } catch (QueryException) {
            return back()->with('error', 'Не удалось удалить породу, пока на неё ссылаются записи в базе.');
        }

        return redirect()->route('admin.breeds.index')->with('success', 'Порода удалена.');
    }

    private function validated(Request $request, ?Breed $breed = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:breeds,name'.($breed ? ','.$breed->id : '')],
            'animal_type' => ['required', 'in:dog,cat,rabbit'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
