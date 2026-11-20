<?php
/**
 * Returns a cache-busted URL for a local asset, e.g. asset('/src/styles/output.css')
 * -> "/src/styles/output.css?v=1763712345". The version is the file's modification time,
 * so browsers and CDNs fetch the new file after every deploy instead of a stale copy.
 */
if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $file = dirname(__DIR__) . $path;
        $version = @filemtime($file);
        $url = $version ? $path . '?v=' . $version : $path;
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    }
}
