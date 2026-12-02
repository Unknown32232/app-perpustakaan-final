<?php

return [
    // Denda per hari keterlambatan (rupiah). Bisa diubah lewat .env.
    'denda_per_hari' => (int) env('DENDA_PER_HARI', 1000),
];