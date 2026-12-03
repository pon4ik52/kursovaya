<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Breed;
use App\Models\BreedServicePrice;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceAdminController extends Controller
{
    private const LEVELS = ['junior', 'groomer', 'senior', 'top'];

    public function index(Request $request): View
    {
        $breeds = Breed::orderBy('name')->get();
        $breed = Breed::with('prices.service')->find($request->query('breed_id')) ?? $breeds->first();

        return view('admin.prices.index', [
            'breeds' => $breeds,
            'breed' => $breed,
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Breed $breed, Service $service): RedirectResponse
    {
        $data = $this->validatedPrices($request);
        foreach (self::LEVELS as $level) {
            BreedServicePrice::updateOrCreate(
                ['breed_id' => $breed->id, 'service_id' => $service->id, 'groomer_level' => $level],
                ['price' => $data['prices'][$level]],
            );
        }

        return $this->backToBreed($breed)->with('success', 'Цены сохранены.');
    }

    public function attach(Request $request, Breed $breed): RedirectResponse
    {
        $data = $request->validate([
            'service_id' => ['nullable', 'required_without:service_name', 'exists:services,id'],
            'service_name' => ['nullable', 'required_without:service_id', 'string', 'max:150'],
            'prices' => ['required', 'array'],
            'prices.junior' => ['required', 'numeric', 'min:0', 'max:999999'],
            'prices.groomer' => ['required', 'numeric', 'min:0', 'max:999999'],
            'prices.senior' => ['required', 'numeric', 'min:0', 'max:999999'],
            'prices.top' => ['required', 'numeric', 'min:0', 'max:999999'],
        ]);

        $service = isset($data['service_id'])
            ? Service::findOrFail($data['service_id'])
            : Service::firstOrCreate(['name' => trim($data['service_name'])], ['is_active' => true]);

        if (BreedServicePrice::where('breed_id', $breed->id)->where('service_id', $service->id)->exists()) {
            return $this->backToBreed($breed)->with('error', 'Эта услуга уже есть в прайсе породы.');
        }

        foreach (self::LEVELS as $level) {
            BreedServicePrice::create([
                'breed_id' => $breed->id,
                'service_id' => $service->id,
                'groomer_level' => $level,
                'price' => $data['prices'][$level],
            ]);
        }

        return $this->backToBreed($breed)->with('success', 'Услуга добавлена в прайс.');
    }

    public function detach(Breed $breed, Service $service): RedirectResponse
    {
        $breed->prices()->where('service_id', $service->id)->delete();

        return $this->backToBreed($breed)->with('success', 'Услуга удалена из прайса породы.');
    }

    private function validatedPrices(Request $request): array
    {
        return $request->validate([
            'prices' => ['required', 'array'],
            'prices.junior' => ['required', 'numeric', 'min:0', 'max:999999'],
            'prices.groomer' => ['required', 'numeric', 'min:0', 'max:999999'],
            'prices.senior' => ['required', 'numeric', 'min:0', 'max:999999'],
            'prices.top' => ['required', 'numeric', 'min:0', 'max:999999'],
        ]);
    }

    private function backToBreed(Breed $breed): RedirectResponse
    {
        return redirect()->route('admin.prices.index', ['breed_id' => $breed->id]);
    }
}
