<?php
/**
 * One-click local image downloader for Mahadev Travel Services.
 * Visit http://localhost/dashboard/mahadev-travel-services/download-images.php once in your browser
 * to download all external images into organized category/subcategory folders inside assets/image/.
 */
set_time_limit(300);
ob_start();
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Download Local Assets | Mahadev Travel Services';
$metaDescription = 'Download external travel images into local assets/image folders.';
$activeMenu = '';

function mts_fetch_and_save(string $url, string $destPath): array
{
    $dir = dirname($destPath);
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        return ['ok' => false, 'status' => 'Failed to create folder: ' . $dir];
    }

    if (is_file($destPath) && filesize($destPath) > 0) {
        return ['ok' => true, 'status' => 'Already exists (' . number_format(filesize($destPath) / 1024, 1) . ' KB)'];
    }

    $binary = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 25,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; MahadevTravelDownloader/1.0)',
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $data = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($data !== false && $code >= 200 && $code < 300 && strlen($data) > 100) {
            $binary = $data;
        }
    }

    if ($binary === false && ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 25,
                'header'  => "User-Agent: Mozilla/5.0\r\n",
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);
        $data = @file_get_contents($url, false, $ctx);
        if ($data !== false && strlen($data) > 100) {
            $binary = $data;
        }
    }

    if ($binary === false) {
        return ['ok' => false, 'status' => 'Download failed'];
    }

    if (file_put_contents($destPath, $binary) === false) {
        return ['ok' => false, 'status' => 'Write failed'];
    }

    return ['ok' => true, 'status' => 'Downloaded (' . number_format(strlen($binary) / 1024, 1) . ' KB)'];
}

$downloadQueue = [];

// 1. Tour Packages (International & Domestic subcategories)
foreach ($tourPackages as $pkg) {
    $downloadQueue[] = [
        'category' => 'Packages / ' . ($pkg['category'] ?? 'Other'),
        'path'     => $pkg['local_image'],
        'url'      => $pkg['remote_image'],
    ];
}

// 2. Country Flags (Visa Countries + International Package Countries)
$allFlagCodes = array_unique(array_merge(
    array_map(static fn($c) => $c['flag_code'], $touristVisaCountries),
    ['ae', 'th', 'id', 'bt', 'fr', 'gb', 'it', 'de', 'mu', 'vn', 'cn', 'sg']
));
foreach ($allFlagCodes as $code) {
    $downloadQueue[] = [
        'category' => 'Visa & Package Flags',
        'path'     => 'assets/image/flags/' . $code . '.png',
        'url'      => 'https://flagcdn.com/w80/' . $code . '.png',
    ];
}

// 3. Popular Indian Destinations
$indiaDests = [
    ['assets/image/destinations/india/rajasthan.jpg', 'https://images.unsplash.com/photo-1477587458883-47145ed94245?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/andaman-nicobar.jpg', 'https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/leh-ladakh.jpg', 'https://images.unsplash.com/photo-1581793745862-99fde7fa73d2?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/madhya-pradesh.jpg', 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/gujarat.jpg', 'https://images.unsplash.com/photo-1599661046289-e31897846e41?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/himachal-pradesh.jpg', 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/karnataka.jpg', 'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/goa.jpg', 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/kashmir.jpg', 'https://images.unsplash.com/photo-1595815771614-ade9d652a65d?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/kerala.jpg', 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/uttarakhand.jpg', 'https://images.unsplash.com/photo-1593693397690-362cb9666fc2?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/uttar-pradesh.jpg', 'https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/maharashtra.jpg', 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?auto=format&fit=crop&w=400&q=80'],
    ['assets/image/destinations/india/promo-india.jpg', 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=800&q=80'],
];
foreach ($indiaDests as $d) {
    $downloadQueue[] = [
        'category' => 'Destinations / India',
        'path'     => $d[0],
        'url'      => $d[1],
    ];
}

// 4. Flight Banners
$downloadQueue[] = [
    'category' => 'Flights',
    'path'     => 'assets/image/flights/domestic-flights.jpg',
    'url'      => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80',
];
$downloadQueue[] = [
    'category' => 'Flights',
    'path'     => 'assets/image/flights/international-flights.jpg',
    'url'      => 'https://images.unsplash.com/photo-1569154941061-e231b4725ef1?auto=format&fit=crop&w=1200&q=80',
];

$results = [];
$okCount = 0;
foreach ($downloadQueue as $item) {
    $res = mts_fetch_and_save($item['url'], __DIR__ . '/' . $item['path']);
    if ($res['ok']) {
        $okCount++;
    }
    $results[] = [
        'category' => $item['category'],
        'path'     => $item['path'],
        'ok'       => $res['ok'],
        'status'   => $res['status'],
    ];
}
?>
<main id="main-content">
    <section class="page-banner">
        <div class="container">
            <h1>Local Image Downloader</h1>
            <p class="lead">Downloaded <?= $okCount ?> of <?= count($results) ?> images into <code>assets/image/</code> category folders.</p>
        </div>
    </section>

    <section class="section-pad bg-ivory">
        <div class="container">
            <div class="alert <?= $okCount === count($results) ? 'alert-success' : 'alert-warning' ?> mb-4">
                <strong><?= $okCount === count($results) ? 'All images ready!' : 'Completed with some skipped/failed items.' ?></strong>
                All pages now automatically load these local files from <code>assets/image/</code>.
                <a href="index.php" class="alert-link ms-2">Go to Home &rarr;</a>
            </div>

            <div class="mts-card p-3 bg-white table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Category / Subfolder</th>
                            <th>Local File Path</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td class="small fw-semibold"><?= htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="small"><code><?= htmlspecialchars($row['path'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td>
                                    <span class="badge <?= $row['ok'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
