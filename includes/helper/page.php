<?php

function page_title($title)
{
    return $title . ' | EMU Japan';
}

function page_heading($heading = null)
{
    return $heading ?: 'EMU Japan';
}
/**
 * Menghasilkan array data breadcrumb secara otomatis berdasarkan parameter URL saat ini.
 * 
 * @param array|null $customItems Jika ingin mengatur breadcrumb manual di halaman tertentu.
 * @param array|null $material Data materi aktif (opsional, untuk mengambil judul asli).
 * @return array
 */
function generate_breadcrumbs($customItems = null, $material = null) {
    // Jika ada halaman yang mendefinisikan breadcrumb secara manual, langsung pakai itu
    if (!empty($customItems)) {
        return $customItems;
    }

    $baseUrl = defined('BASEURL') ? BASEURL : '/emu-japan';
    $params = $_GET['params'] ?? [];
    $items = [];

    // 1. Selalu awali dengan halaman Home
    $items[] = [
        'title' => 'Home',
        'url'   => $baseUrl . '/'
    ];

    // Jika sedang di beranda, cukup kembalikan 'Home' saja
    if (empty($params) || (count($params) === 1 && empty($params[0]))) {
        return $items;
    }

    // 2. Bangun navigasi dari segmen URL secara bertahap
    $currentPath = $baseUrl;
    $totalParams = count($params);

    foreach ($params as $index => $segment) {
        if (empty($segment)) continue;

        $currentPath .= '/' . $segment;
        $isLast = ($index === $totalParams - 1);

        // Format nama segmen (contoh: 'materials' -> 'Materials')
        $title = ucwords(str_replace('-', ' ', $segment));

        // Kasus Khusus: Jika di halaman detail materi dan data materi tersedia, gunakan judul materi asli
        if ($isLast && $segment !== 'materials' && !empty($material['title'])) {
            $title = $material['title'];
        }

        $items[] = [
            'title' => $title,
            'url'   => $currentPath
        ];
    }

    return $items;
}