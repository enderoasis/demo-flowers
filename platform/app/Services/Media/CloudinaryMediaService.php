<?php

namespace App\Services\Media;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CloudinaryMediaService
{
    public function config(): array
    {
        return [
            'cloud_name' => config('services.cloudinary.cloud_name'),
            'api_key' => config('services.cloudinary.api_key'),
            'api_secret' => config('services.cloudinary.api_secret'),
            'url' => config('services.cloudinary.url'),
        ];
    }

    public function isConfigured(): bool
    {
        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.api_key'))
            && filled(config('services.cloudinary.api_secret'));
    }

    public function assertConfigured(string $field = 'image'): void
    {
        if (! $this->isConfigured()) {
            throw ValidationException::withMessages([
                $field => 'Cloudinary не настроен. Проверьте CLOUDINARY_* в .env — изображения не будут сохранены локально в Docker.',
            ]);
        }
    }

    public function uploadRemoteImage(string $sourceUrl, string $folder): ?string
    {
        if (! $this->isConfigured() || ! filter_var($sourceUrl, FILTER_VALIDATE_URL)) {
            return null;
        }

        $result = $this->client()->uploadApi()->upload($sourceUrl, [
            'folder' => $folder,
            'resource_type' => 'image',
        ]);

        return $result['secure_url'] ?? null;
    }

    public function uploadLocalFile(UploadedFile $file, string $folder, bool $failHard = false, string $field = 'image'): ?string
    {
        if (! $this->isConfigured()) {
            if ($failHard) {
                $this->assertConfigured($field);
            }

            return null;
        }

        try {
            $result = $this->client()->uploadApi()->upload($file->getRealPath(), [
                'folder' => $folder,
                'resource_type' => 'image',
            ]);

            $url = $result['secure_url'] ?? null;
            if (! $url && $failHard) {
                throw ValidationException::withMessages([
                    $field => 'Cloudinary не вернул URL изображения. Попробуйте еще раз.',
                ]);
            }

            return $url;
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            if ($failHard) {
                throw ValidationException::withMessages([
                    $field => 'Ошибка загрузки в Cloudinary: ' . $e->getMessage(),
                ]);
            }

            return null;
        }
    }

    public function uploadLocalPath(string $absolutePath, string $folder, bool $failHard = true, string $field = 'image'): ?string
    {
        if (! is_file($absolutePath)) {
            if ($failHard) {
                throw ValidationException::withMessages([
                    $field => 'Файл изображения не найден для загрузки.',
                ]);
            }

            return null;
        }

        if (! $this->isConfigured()) {
            if ($failHard) {
                $this->assertConfigured($field);
            }

            return null;
        }

        try {
            $result = $this->client()->uploadApi()->upload($absolutePath, [
                'folder' => $folder,
                'resource_type' => 'image',
            ]);

            $url = $result['secure_url'] ?? null;
            if (! $url && $failHard) {
                throw ValidationException::withMessages([
                    $field => 'Cloudinary не вернул URL изображения.',
                ]);
            }

            return $url;
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            if ($failHard) {
                throw ValidationException::withMessages([
                    $field => 'Ошибка загрузки в Cloudinary: ' . $e->getMessage(),
                ]);
            }

            throw new RuntimeException($e->getMessage(), 0, $e);
        }
    }

    private function client(): Cloudinary
    {
        return new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => [
                'secure' => true,
            ],
        ]);
    }
}
