<?php

namespace App\Filament\Tenant\Resources\Products\Concerns;

use App\Services\Media\CloudinaryMediaService;
use Illuminate\Support\Facades\Storage;

trait HandlesProductGalleryUploads
{
    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mergeProductImageUploads(array $data, ?array $existingUrls = null): array
    {
        $urls = array_values(array_filter(
            is_array($existingUrls) ? $existingUrls : (array) ($data['image_urls'] ?? []),
            static fn ($url) => filled($url)
        ));

        $singleRelative = $this->extractUploadedRelativePath($data['image_upload'] ?? null);
        if ($singleRelative !== null) {
            $url = $this->uploadRelativePath($singleRelative);
            if ($url) {
                $urls[] = $url;
            }
        }

        $galleryUploads = $data['gallery_upload'] ?? null;
        if (filled($galleryUploads)) {
            $paths = is_array($galleryUploads) ? $galleryUploads : [$galleryUploads];
            foreach ($paths as $relative) {
                if (! filled($relative)) {
                    continue;
                }
                $url = $this->uploadRelativePath((string) $relative);
                if ($url) {
                    $urls[] = $url;
                }
            }
        }

        unset($data['image_upload'], $data['gallery_upload']);

        $urls = array_values(array_unique($urls));

        if ($urls !== []) {
            $data['image_urls'] = $urls;
            $data['image_url'] = $urls[0];
        }

        return $data;
    }

    private function extractUploadedRelativePath(mixed $upload): ?string
    {
        if (! filled($upload)) {
            return null;
        }

        $relative = is_array($upload) ? ($upload[0] ?? null) : $upload;

        return filled($relative) ? (string) $relative : null;
    }

    private function uploadRelativePath(string $relative): ?string
    {
        $absolute = Storage::disk('local')->path($relative);
        if (! is_file($absolute)) {
            return null;
        }

        $tenantSlug = tenant()?->slug ?: 'tenant';
        $url = app(CloudinaryMediaService::class)->uploadLocalPath(
            $absolute,
            'tenants/' . $tenantSlug . '/products',
            true,
            'image_upload'
        );

        if ($url) {
            Storage::disk('local')->delete($relative);
        }

        return $url ?: null;
    }
}
