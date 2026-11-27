<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /**
     * Private uploads (KTP, payment proofs, attachments) live on the local disk
     * and are only streamed to signed-in staff.
     *
     * @var list<string>
     */
    private const ALLOWED_DIRECTORIES = ['id-cards/', 'payments/', 'donations/', 'complaints/', 'financial/'];

    public function show(string $path): StreamedResponse
    {
        abort_if(Str::contains($path, '..') || ! Str::startsWith($path, self::ALLOWED_DIRECTORIES), 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, basename($path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
