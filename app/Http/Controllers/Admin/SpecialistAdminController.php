<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SpecialistAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.specialists.index', [
            'specialists' => Specialist::orderBy('sort_order')->orderBy('name')->paginate(30),
        ]);
    }

    public function create(): View
    {
        return view('admin.specialists.form', ['specialist' => new Specialist()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null, true);
        $data['photo_path'] = $this->savePhoto($request);
        Specialist::create($data);

        return redirect()->route('admin.specialists.index')->with('success', 'Специалист добавлен.');
    }

    public function edit(Specialist $specialist): View
    {
        return view('admin.specialists.form', compact('specialist'));
    }

    public function update(Request $request, Specialist $specialist): RedirectResponse
    {
        $data = $this->validated($request, $specialist);
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            $this->deleteUploadedPhoto($specialist->photo_path);
            $data['photo_path'] = $this->savePhoto($request);
        }

        $specialist->update($data);

        return redirect()->route('admin.specialists.index')->with('success', 'Карточка специалиста обновлена.');
    }

    public function destroy(Specialist $specialist): RedirectResponse
    {
        $this->deleteUploadedPhoto($specialist->photo_path);
        $specialist->delete();

        return redirect()->route('admin.specialists.index')->with('success', 'Специалист удалён.');
    }

    private function validated(Request $request, ?Specialist $specialist, bool $photoRequired = false): array
    {
        $uniqueName = Rule::unique('specialists', 'name');
        if ($specialist) {
            $uniqueName->ignore($specialist->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', $uniqueName],
            'title' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'booking_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'max:5120'],
        ]);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function savePhoto(Request $request): string
    {
        $file = $request->file('photo');
        $directory = public_path('assets/images/specialists');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::uuid().'.'.$file->extension();
        $file->move($directory, $filename);

        return 'assets/images/specialists/'.$filename;
    }

    private function deleteUploadedPhoto(?string $path): void
    {
        $prefix = 'assets/images/specialists/';
        if ($path && str_starts_with($path, $prefix)) {
            $file = public_path($path);
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
