<?php

namespace App\Services;

use RuntimeException;

class BsiLogo
{
    public function dataUri(): string
    {
        if (extension_loaded('gd')) {
            $path = public_path('images/bsi-logo-crop.png');
            $logo = file_get_contents($path);

            if ($logo === false) {
                throw new RuntimeException('Logo BSI tidak dapat dibaca: '.$path);
            }

            return 'data:image/png;base64,'.base64_encode($logo);
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 114 100">'
            .'<path d="M91 8l4 10 10 4-10 4-4 10-4-10-10-4 10-4z" fill="#C9962B"/>'
            .'<text x="10" y="72" fill="#00693E" font-family="Arial,sans-serif" font-size="56" font-weight="700">BSI</text>'
            .'<text x="7" y="88" fill="#00693E" font-family="Arial,sans-serif" font-size="8" font-weight="700">BANK SYARIAH INDONESIA</text>'
            .'</svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
