<?php

namespace App\Support;

/**
 * Resolusi aset gambar presentasi.
 *
 * Path dan metadata aset disimpan di `config/presentation.php`. Komponen
 * Blade hanya menanyakan apakah file benar-benar ada; bila belum ada,
 * placeholder tetap ditampilkan. Dengan cara ini aset asli dapat
 * ditambahkan tanpa mengubah markup slide.
 */
class PresentationAssets
{
    /**
     * Ambil metadata aset berdasarkan ID.
     *
     * @return array<string, mixed>|null
     */
    public function entry(string $id): ?array
    {
        $entry = config('presentation.assets.' . $id);

        return is_array($entry) ? $entry : null;
    }

    /**
     * Resolusi aset yang tersedia menjadi data siap render.
     *
     * @return array<string, mixed>|null
     */
    public function resolve(string $id, ?int $index = null, ?string $month = null): ?array
    {
        $entry = $this->entry($id);

        if ($entry === null) {
            return null;
        }

        $path = $this->pathFor($entry, $index, $month);

        if ($path === null) {
            return null;
        }

        $path = $this->existingPath($path);

        if ($path === null) {
            return null;
        }

        $alt = $this->textFor($entry, 'alt', $index, $month) ?? $entry['label'] ?? $id;
        $caption = $this->textFor($entry, 'caption', $index, $month) ?? $alt;

        $webp = $this->optionalPath($entry, 'webp', $index);

        return [
            'id' => $id,
            'path' => $path,
            'url' => '/' . $path,
            'webp' => $webp,
            'alt' => $alt,
            'caption' => $caption,
            'ratio' => $entry['ratio'] ?? null,
            'fit' => $entry['fit'] ?? 'cover',
            'width' => $entry['width'] ?? null,
            'height' => $entry['height'] ?? null,
            'label' => $entry['label'] ?? null,
            'dimensions' => $entry['dimensions'] ?? null,
        ];
    }

    public function isAvailable(string $id, ?int $index = null, ?string $month = null): bool
    {
        return $this->resolve($id, $index, $month) !== null;
    }

    /**
     * Tentukan path kandidat dari konfigurasi aset.
     *
     * @param  array<string, mixed>  $entry
     */
    private function pathFor(array $entry, ?int $index, ?string $month): ?string
    {
        if (isset($entry['path']) && $entry['path'] !== '') {
            return (string) $entry['path'];
        }

        if (isset($entry['paths']) && is_array($entry['paths'])) {
            if ($index !== null && array_key_exists($index, $entry['paths'])) {
                return (string) $entry['paths'][$index];
            }

            $first = reset($entry['paths']);

            return $first === false ? null : (string) $first;
        }

        if (isset($entry['path_template']) && $index !== null) {
            return str_replace(
                ['{index}', '{month}'],
                [
                    str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                    $month !== null ? strtolower($month) : '',
                ],
                (string) $entry['path_template'],
            );
        }

        return null;
    }

    /**
     * Resolusi path turunan opsional (mis. WebP) dari konfigurasi aset.
     *
     * @param  array<string, mixed>  $entry
     */
    private function optionalPath(array $entry, string $key, ?int $index): ?string
    {
        $path = null;

        $indexed = $entry[$key . 's'] ?? null;

        if (is_array($indexed) && $index !== null && isset($indexed[$index])) {
            $path = (string) $indexed[$index];
        } elseif (isset($entry[$key . '_template']) && $index !== null) {
            $path = str_replace(
                '{index}',
                str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                (string) $entry[$key . '_template'],
            );
        } elseif (isset($entry[$key]) && $entry[$key] !== '') {
            $path = (string) $entry[$key];
        }

        if ($path === null || $path === '') {
            return null;
        }

        $existing = $this->existingPath($path);

        return $existing === null ? null : '/' . $existing;
    }

    /**
     * Pastikan path menunjuk ke file gambar di dalam `public/images`.
     */
    private function existingPath(string $path): ?string
    {
        $path = ltrim(str_replace('\\', '/', trim($path)), '/');

        if (
            $path === '' ||
            str_contains($path, '..') ||
            ! str_starts_with($path, 'images/')
        ) {
            return null;
        }

        return is_file(public_path($path)) ? $path : null;
    }

    /**
     * Ambil alt/caption tunggal, per indeks, atau dari template.
     *
     * @param  array<string, mixed>  $entry
     */
    private function textFor(array $entry, string $key, ?int $index, ?string $month): ?string
    {
        $indexed = $entry[$key . 's'] ?? null;

        if (is_array($indexed) && $index !== null && isset($indexed[$index])) {
            return (string) $indexed[$index];
        }

        if (isset($entry[$key . '_template'])) {
            return str_replace(
                ['{index}', '{month}'],
                [
                    $index !== null ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : '',
                    $month !== null ? ucfirst($month) : '',
                ],
                (string) $entry[$key . '_template'],
            );
        }

        return isset($entry[$key]) ? (string) $entry[$key] : null;
    }
}
