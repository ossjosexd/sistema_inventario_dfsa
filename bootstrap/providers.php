<?php

use App\Providers\AppServiceProvider;
use Maatwebsite\Excel\ExcelServiceProvider;
use Barryvdh\DomPDF\ServiceProvider;

return [
    AppServiceProvider::class,
    
    // Providers para exportación de reportes
    ExcelServiceProvider::class,
    ServiceProvider::class, // DomPDF
];