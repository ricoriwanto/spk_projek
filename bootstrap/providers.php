<?php

use App\Providers\AppServiceProvider;
use Barryvdh\DomPDF\ServiceProvider as DomPDFServiceProvider;
use Maatwebsite\Excel\ExcelServiceProvider;

return [
    DomPDFServiceProvider::class,
    // ExcelServiceProvider::class, // TODO: Upgrade to compatible version
    AppServiceProvider::class,
];
