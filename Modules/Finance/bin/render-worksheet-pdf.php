<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__, 3).'/vendor/autoload.php';

echo \Modules\Finance\Services\WorksheetPdf::renderDocument(stream_get_contents(STDIN));
