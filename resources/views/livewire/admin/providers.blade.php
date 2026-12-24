<?php

use Livewire\Volt\Component;
use App\Models\Provider;
use App\Models\Category;
use App\Models\Service;
use App\Services\SmmApiService;

new class extends Component {
    public $name = 'CheaperBoostPH';
    public $api_url = 'https://cheaperboostph.com/api/v2';
    public $api_key = '';
    public $markup_percent = 20;
    public $message = '';

    public function saveProvider()
    {
        $this->validate([
            'name' => 'required|string',
            'api_url' => 'required|url',
            'api_key' => 'required|string',
            'markup_percent' => 'required|numeric|min:0',
        ]);

        Provider::create([
            'name' => $this->name,
            'api_url' => $this->api_url,
            'api_key' => $this->api_key,
            'markup_percent' => $this->markup_percent,
            'is_active' => true,
        ]);

        $this->reset(['api_key']);
        $this->message = 'Provider saved successfully!';
    }

    public function syncServices($providerId, SmmApiService $api)
    {
        $provider = Provider::findOrFail($providerId);
        $services = $api->getServices($provider);

        if (empty($services)) {
            $this->message = 'Failed to fetch services. Check API URL & Key.';
            return;
        }

        $count = 0;
        foreach ($services as $item) {
            $category = Category::firstOrCreate(['name' => $item['category'] ?? 'General']);
            $originalPrice = (float) ($item['rate'] ?? 0);
            $finalPrice = $originalPrice + ($originalPrice * ($provider->markup_percent / 100));

            Service::updateOrCreate(
                [
                    'provider_id' => $provider->id,
                    'provider_service_id' => (string) $item['service'],
                ],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'original_price' => $originalPrice,
                    'price_per_1000' => round($finalPrice, 2),
                    'min_order' => (int) ($item['min'] ?? 10),
                    'max_order' => (int) ($item['max'] ?? 10000),
                    'status' => 'active',
                ]
            );
            $count++;
        }

        $this->message = "Synced {$count} services from {$provider->name}!";
    }

    public function with()
    {
        return ['providers' => Provider::latest()->get()];
    }
}; ?>

<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">API Providers</h1>

    @if($message)
        <div class="p-3 bg-emerald-100 text-emerald-800 rounded-lg text-sm">{{ $message }}</div>
    @endif

    <form wire:submit="saveProvider" class="p-4 border rounded-xl space-y-4 max-w-xl">
        <h2 class="font-semibold">Add API Supplier</h2>
        <div class="grid gap-3">
            <input wire:model="name" type="text" placeholder="Provider Name" class="border p-2 rounded">
            <input wire:model="api_url" type="url" placeholder="API URL" class="border p-2 rounded">
            <input wire:model="api_key" type="text" placeholder="API Key" class="border p-2 rounded">
            <input wire:model="markup_percent" type="number" step="0.01" placeholder="Markup %" class="border p-2 rounded">
        </div>
        <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg">Save Provider</button>
    </form>

    <div class="border rounded-xl overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">API URL</th>
                    <th class="p-3">Markup</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($providers as $provider)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $provider->name }}</td>
                        <td class="p-3">{{ $provider->api_url }}</td>
                        <td class="p-3">{{ $provider->markup_percent }}%</td>
                        <td class="p-3">
                            <button wire:click="syncServices({{ $provider->id }})" class="px-3 py-1 bg-blue-600 text-white rounded">
                                Sync Services
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">No providers added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
