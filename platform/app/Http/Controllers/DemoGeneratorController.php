<?php

namespace App\Http\Controllers;

use App\Services\DemoProvisioningService;
use App\Services\DemoProvisioningRunner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DemoGeneratorController extends Controller
{
    public function __construct(
        private readonly DemoProvisioningService $provisioningService,
        private readonly DemoProvisioningRunner $provisioningRunner
    ) {
    }

    public function showForm()
    {
        return view('internal.demo-generator');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'facebook' => ['nullable', 'string', 'max:120'],
            'working_hours' => ['nullable', 'string', 'max:255'],
            'delivery_info' => ['nullable', 'string', 'max:255'],
            'logo_url' => ['nullable', 'url', 'max:255'],
            'primary_color' => ['required', 'string', 'max:16'],
            'secondary_color' => ['required', 'string', 'max:16'],
            'short_description' => ['nullable', 'string', 'max:300'],
            'hero_title' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['nullable', 'string', 'max:200'],
            'featured_products' => ['nullable', 'string', 'max:1000'],
            'initial_categories' => ['nullable', 'string', 'max:1000'],
        ]);

        $metadata = $this->provisioningService->buildMetadata($validated);

        $storagePath = sprintf(
            'demo-metadata/%s.json',
            now()->format('Ymd_His') . '_' . $metadata['slug']
        );

        Storage::disk('local')->put(
            $storagePath,
            json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        [$tenant, $run] = $this->provisioningRunner->run($metadata, $storagePath);

        return back()->with([
            'status' => 'Метаданные сформированы. Провижининг выполнен.',
            'demo_url' => $metadata['provisioning']['demo_url'],
            'metadata_path' => $storagePath,
            'metadata' => $metadata,
            'tenant_id' => $tenant->id,
            'provisioning_run_id' => $run->id,
            'provisioning_steps' => $run->steps,
        ]);
    }

    public function templatePreview()
    {
        $layout = config('storefront.default_layout', 'homev1');
        $path = public_path("{$layout}.html");

        if (! is_file($path)) {
            abort(404, "Шаблон {$layout}.html не найден в public/.");
        }

        return response()->file($path);
    }
}
