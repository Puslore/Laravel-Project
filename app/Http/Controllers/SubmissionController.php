<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index(): View
    {
        $submissions = collect(Storage::disk('local')->files('submissions'))
            ->filter(fn (string $path): bool => str_ends_with($path, '.json'))
            ->sortByDesc(fn (string $path): string => basename($path))
            ->map(function (string $path): ?array {
                $contents = Storage::disk('local')->get($path);

                if ($contents === null) {
                    return null;
                }

                $data = json_decode($contents, true);

                return is_array($data) ? $data : null;
            })
            ->filter()
            ->values();

        return view('feedback.index', [
            'submissions' => $submissions,
        ]);
    }
}
