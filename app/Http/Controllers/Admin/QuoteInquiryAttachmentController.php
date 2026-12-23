<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\QuoteInquiryService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuoteInquiryAttachmentController extends Controller
{
    public function __invoke(int $inquiryId, QuoteInquiryService $service): StreamedResponse
    {
        $path = $service->attachmentPath($inquiryId);
        $disk = Storage::disk('local');

        abort_unless($disk->exists($path), 404);

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = 'quote-attachment-'.$inquiryId.($extension !== '' ? '.'.$extension : '');

        return $disk->download($path, $filename);
    }
}
