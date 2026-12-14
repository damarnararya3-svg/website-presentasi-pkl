<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresentationController extends Controller
{
    /**
     * Tampilkan shell presentasi dengan satu slide aktif.
     *
     * Slide aktif ditentukan dari URL agar deep link dan browser back
     * tetap bekerja tanpa JavaScript. Nilai yang tidak valid diarahkan
     * kembali ke slide pertama.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $slides = collect(config('presentation.slides'));
        $detail = $request->query('detail');
        $month = $request->query('bulan');

        if ($detail !== null && $detail !== '') {
            $profiles = collect(config('presentation.profile.ctas'))->pluck('id');

            if (! $profiles->contains($detail)) {
                return redirect()->route('presentation.show', ['slide' => 4]);
            }

            $activeSlide = 4;
        } elseif ($month !== null && $month !== '') {
            $months = collect(config('presentation.months'))->pluck('id');

            if (! $months->contains($month)) {
                return redirect()->route('presentation.show', ['slide' => 5]);
            }

            $activeSlide = 5;
        } else {
            $requested = $request->query('slide');

            if ($requested !== null && $requested !== '') {
                $validated = filter_var($requested, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1, 'max_range' => $slides->count()],
                ]);

                if ($validated === false) {
                    return redirect()->route('presentation.show', ['slide' => 1]);
                }

                $activeSlide = (int) $validated;
            } else {
                $activeSlide = 1;
            }
        }

        return view('presentation.index', [
            'slides' => $slides,
            'activeSlide' => $activeSlide,
            'identity' => config('presentation.identity'),
        ]);
    }

    /**
     * Halaman detail mandiri untuk salah satu CTA profil perusahaan.
     *
     * Halaman ini menjadi fallback tanpa JavaScript dan tujuan tautan
     * yang dapat dibagikan.
     */
    public function profileDetail(string $cta): View|RedirectResponse
    {
        $detail = collect(config('presentation.profile.ctas'))->firstWhere('id', $cta);

        if (! $detail) {
            return redirect()->route('presentation.show', ['slide' => 4]);
        }

        return view('presentation.detail', [
            'kind' => 'profile',
            'id' => $detail['id'],
            'prefix' => 'halaman-profil-' . $detail['id'],
            'title' => $detail['label'],
            'overline' => 'Profil Perusahaan',
            'lead' => $detail['summary'],
            'slide' => 4,
        ]);
    }

    /**
     * Halaman detail mandiri untuk salah satu bulan pelaksanaan PKL.
     */
    public function monthDetail(string $month): View|RedirectResponse
    {
        $detail = collect(config('presentation.months'))->firstWhere('id', $month);

        if (! $detail) {
            return redirect()->route('presentation.show', ['slide' => 5]);
        }

        return view('presentation.detail', [
            'kind' => 'month',
            'id' => $detail['id'],
            'prefix' => 'halaman-bulan-' . $detail['id'],
            'title' => 'Bulan ' . $detail['label'],
            'overline' => 'Perjalanan Kegiatan PKL',
            'lead' => 'Ruang dokumentasi kegiatan PKL bulan ' . $detail['label'] . ' beserta slot yang dapat diisi setelah data tersedia.',
            'slide' => 5,
        ]);
    }
}
