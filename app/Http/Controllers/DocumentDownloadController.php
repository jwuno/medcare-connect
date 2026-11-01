<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentDownloadController extends Controller
{
    public function preview(ApplicationDocument $document): StreamedResponse
    {
        [$disk, $name] = $this->authorizeAndLocate($document);
        $mime = $disk->mimeType($document->file_path) ?: 'application/octet-stream';
        $inlinePreviewable = str_starts_with($mime, 'image/') || $mime === 'application/pdf';

        // Images and PDFs open in the browser for review. Other file types fall
        // back to a download because browsers cannot reliably preview them.
        if (! $inlinePreviewable) {
            return $this->streamDownload($disk, $document, $name);
        }

        return response()->stream(
            function () use ($disk, $document) {
                $stream = $disk->readStream($document->file_path);
                abort_if($stream === false, 404);
                try {
                    fpassthru($stream);
                } finally {
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }
            },
            200,
            [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . addcslashes($name, '"\\') . '"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
            ]
        );
    }

    public function show(ApplicationDocument $document): StreamedResponse
    {
        [$disk, $name] = $this->authorizeAndLocate($document);
        return $this->streamDownload($disk, $document, $name);
    }

    private function authorizeAndLocate(ApplicationDocument $document): array
    {
        $application = $document->application;
        abort_unless($application, 404);

        // Document access is locked after endorsement to PGO.
        abort_unless(
            ! in_array($application->status, ['approved_for_endorsement', 'pgo_funding'], true),
            403,
            'Document access is locked after endorsement to PGO.'
        );

        $personnel = Auth::guard('personnel')->user();
        $applicant = Auth::guard('applicant')->user();
        $allowed = false;

        if ($personnel && $personnel->is_active) {
            if (in_array($personnel->role, ['admin', 'supervisor'], true)) {
                $allowed = true;
            } elseif (
                $personnel->role === 'personnel'
                && (int) $application->assigned_social_worker_id === (int) $personnel->id
            ) {
                $allowed = true;
            }
        }

        if (
            ! $allowed
            && $applicant
            && $applicant->role === 'applicant'
            && $applicant->is_active
            && (int) $application->user_id === (int) $applicant->id
        ) {
            $allowed = true;
        }

        abort_unless($allowed, 403);
        abort_unless(
            ! str_starts_with((string) $document->file_path, 'walk-in-hard-copy/'),
            404,
            'This document was received as a physical copy and has no digital file.'
        );

        $disk = Storage::disk('private_documents');
        abort_unless($disk->exists($document->file_path), 404);
        $name = basename($document->original_name ?: $document->file_path);

        return [$disk, $name];
    }

    private function streamDownload($disk, ApplicationDocument $document, string $name): StreamedResponse
    {
        return response()->streamDownload(
            function () use ($disk, $document) {
                $stream = $disk->readStream($document->file_path);
                abort_if($stream === false, 404);
                try {
                    fpassthru($stream);
                } finally {
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }
            },
            $name
        );
    }
}
