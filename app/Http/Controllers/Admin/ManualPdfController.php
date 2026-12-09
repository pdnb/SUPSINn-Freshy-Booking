<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ManualPdfController extends Controller
{
    public const PATH = 'docs/manuals/SRU-Shop-admin-manual.pdf';

    public function __invoke(): BinaryFileResponse
    {
        $path = base_path(self::PATH);

        abort_unless(is_file($path), 404);

        return response()->download($path, 'คู่มือการใช้งานระบบแอดมิน-SRU-Shop.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
