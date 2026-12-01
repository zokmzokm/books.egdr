<?php
namespace App\Support;

use Illuminate\Http\Request;

final class ReaderApp
{
    public static function is(Request $request): bool
    {
        return str_contains($request->userAgent() ?? '', 'EGDRReaderAndroid/');
    }
}
