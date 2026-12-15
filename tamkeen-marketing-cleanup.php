<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function resolved(string $path): ?string
{
    $real = realpath($path);
    return $real === false ? null : str_replace('\\', '/', $real);
}

function regularFiles(string $directory): iterable
{
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if ($file->isFile() && !$file->isLink()) {
            yield str_replace(DIRECTORY_SEPARATOR, '/', $file->getPathname());
        }
    }
}

function referencePatterns(array $paths): array
{
    $names = array_values(array_unique(array_map(static fn (string $path): string => strtolower(basename($path)), $paths)));
    sort($names, SORT_STRING);
    $references = [];

    // A shorter name that is also a prefix of another name is ambiguous.
    for ($index = 0, $last = count($names) - 1; $index < $last; $index++) {
        if (str_starts_with($names[$index + 1], $names[$index])) {
            $references[$names[$index]] = true;
        }
    }

    $patterns = [];
    foreach (array_chunk(array_diff($names, array_keys($references)), 100) as $group) {
        $escaped = array_map(static fn (string $name): string => preg_quote($name, '~'), $group);
        $patterns[] = '~(?=(' . implode('|', $escaped) . '))~';
    }
    return [$patterns, $references];
}

function scanText(string $text, array $patterns, array &$references): void
{
    $decoded = html_entity_decode(rawurldecode($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $decoded = preg_replace_callback('~(?:\\\\u[0-9a-fA-F]{4})+~', static function (array $match): string {
        return json_decode('"' . $match[0] . '"') ?? $match[0];
    }, $decoded);
    if ($decoded === null) {
        throw new RuntimeException('Unable to decode text while scanning references.');
    }

    $variants = array_unique([strtolower($text), strtolower($decoded), strtolower(str_replace('+', ' ', $decoded))]);
    foreach ($variants as $variant) {
        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $variant, $matches) === false) {
                throw new RuntimeException('Unable to scan references: ' . preg_last_error_msg());
            }
            foreach ($matches[1] as $name) {
                $references[$name] = true;
            }
        }
    }
}

function scanDatabase(PDO $pdo, array $patterns, array &$references): void
{
    $columns = $pdo->query("SELECT c.TABLE_NAME, c.COLUMN_NAME
        FROM information_schema.COLUMNS AS c
        JOIN information_schema.TABLES AS t USING (TABLE_SCHEMA, TABLE_NAME)
        WHERE c.TABLE_SCHEMA = DATABASE() AND t.TABLE_TYPE = 'BASE TABLE'
          AND c.DATA_TYPE IN ('char','varchar','tinytext','text','mediumtext','longtext','json','enum','set','binary','varbinary','tinyblob','blob','mediumblob','longblob')
        ORDER BY c.TABLE_NAME, c.ORDINAL_POSITION")->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_COLUMN);
    if (!isset($columns['users'], $columns['migrations'])) {
        throw new RuntimeException('The configured database is missing the Laravel user or migration tables.');
    }

    $identifier = static fn (string $name): string => chr(96) . str_replace(chr(96), chr(96) . chr(96), $name) . chr(96);
    $bufferedQuery = defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')
        ? constant('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')
        : PDO::MYSQL_ATTR_USE_BUFFERED_QUERY;
    $pdo->setAttribute($bufferedQuery, false);
    foreach ($columns as $table => $names) {
        $statement = $pdo->query('SELECT ' . implode(',', array_map($identifier, $names)) . ' FROM ' . $identifier($table));
        $block = '';
        while ($row = $statement->fetch(PDO::FETCH_NUM)) {
            $block .= implode("\n", $row) . "\n";
            if (strlen($block) >= 131072) {
                scanText($block, $patterns, $references);
                $block = '';
            }
        }
        scanText($block, $patterns, $references);
        $statement->closeCursor();
    }
}

function fingerprint(string $path): array
{
    clearstatcache(true, $path);
    $size = filesize($path);
    $hash = hash_file('sha256', $path);
    if ($size === false || $hash === false) {
        throw new RuntimeException('Unable to read image: ' . $path);
    }
    return ['bytes' => $size, 'sha256' => $hash];
}

function saveReport(string $path, array $report): void
{
    $temporary = tempnam(dirname($path), '.unused-images-');
    if ($temporary === false) {
        throw new RuntimeException('Unable to create a temporary report.');
    }
    try {
        $data = json_encode($report, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (file_put_contents($temporary, $data . "\n") === false || !rename($temporary, $path)) {
            throw new RuntimeException('Unable to save report: ' . $path);
        }
    } finally {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }
}

try {
    $options = getopt('', ['report:', 'delete', 'help'], $end);
    if (isset($options['help'])) {
        echo "Run from the marketing Laravel project root.\n",
             "Preview: php ", basename(__FILE__), " --report=/private/path/unused-images.json\n",
             "Delete:  php ", basename(__FILE__), " --report=/private/path/unused-images.json --delete\n";
        exit;
    }
    if ($end !== $argc || !is_string($options['report'] ?? null)) {
        throw new RuntimeException('Specify a single --report file. Use --help for examples.');
    }

    $project = resolved(getcwd());
    if ($project === '/home/ejaabi/sites/ejaabe2026') {
        throw new RuntimeException('Run on the marketing copy of the project.');
    }
    if (!is_file($project . '/artisan') || !is_file($project . '/vendor/autoload.php')) {
        throw new RuntimeException('Run from the Laravel project root after installing Composer dependencies.');
    }

    $reportDirectory = resolved(dirname($options['report']));
    $public = resolved($project . '/public');
    if ($reportDirectory === null || $public === null || $reportDirectory === $public || str_starts_with($reportDirectory, $public . '/')) {
        throw new RuntimeException('Choose an existing directory outside the public web root for the report.');
    }
    $reportPath = $reportDirectory . '/' . basename($options['report']);
    if (is_link($reportPath) || (file_exists($reportPath) && !is_file($reportPath))) {
        throw new RuntimeException('The report path must be a regular file.');
    }

    $delete = isset($options['delete']);
    $previous = null;
    if ($delete) {
        if (!is_file($reportPath)) {
            throw new RuntimeException('Generate and review a preview report first.');
        }
        $previous = json_decode(file_get_contents($reportPath), true, 512, JSON_THROW_ON_ERROR);
    }

    require $project . '/vendor/autoload.php';
    $app = require $project . '/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $connection = $app->make('db')->connection();
    if ($connection->getDriverName() !== 'mysql' || in_array('168.231.127.159', (array) $connection->getConfig('host'), true)) {
        throw new RuntimeException('Use the marketing MySQL or MariaDB database.');
    }

    $pdo = $connection->getPdo();
    $identity = $pdo->query('SELECT DATABASE(), @@hostname, @@port')->fetch(PDO::FETCH_NUM);
    $target = ['project' => $project, 'database' => $identity[0], 'server' => $identity[1], 'port' => (int) $identity[2]];
    if ($delete && (($previous['target'] ?? null) !== $target || !is_array($previous['candidates'] ?? null))) {
        throw new RuntimeException('The report belongs to a different project or database.');
    }

    $roots = ['public/store', 'storage/app/public', 'storage/app/images'];
    $images = [];
    foreach ($roots as $root) {
        $directory = $project . '/' . $root;
        if (resolved($directory) !== $directory) {
            continue;
        }
        foreach (regularFiles($directory) as $path) {
            $relative = substr($path, strlen($project) + 1);
            if (preg_match('~^public/store/(?:scorm|temp)/|^storage/app/public/bin/~i', $relative)) {
                continue;
            }
            if (preg_match('~\.(?:avif|bmp|gif|heic|ico|jpe?g|png|svg|tiff?|webp)$~i', $relative)) {
                $images[] = $relative;
            }
        }
    }

    echo 'Database: ', $target['database'], "\n", 'Images scanned: ', count($images), "\n";
    $candidates = [];
    if ($images) {
        [$patterns, $references] = referencePatterns($images);
        scanDatabase($pdo, $patterns, $references);

        foreach (['app', 'bootstrap', 'config', 'database', 'lang', 'public', 'resources', 'routes', 'storage/app/public', 'storage/app/images'] as $root) {
            $directory = $project . '/' . $root;
            if (resolved($directory) !== $directory) {
                continue;
            }
            foreach (regularFiles($directory) as $path) {
                if (preg_match('~\.(?:php|phtml|html?|m?js|cjs|jsx|tsx?|vue|css|scss|sass|less|xml|svg|json|map|txt|md|csv|ini|ya?ml)$~i', $path)) {
                    $contents = file_get_contents($path);
                    if ($contents === false) {
                        throw new RuntimeException('Unable to read: ' . $path);
                    }
                    scanText($contents, $patterns, $references);
                }
            }
        }

        foreach ($images as $relative) {
            $path = $project . '/' . $relative;
            if (!isset($references[strtolower(basename($relative))]) && resolved($path) === $path) {
                $candidates[$relative] = fingerprint($path);
            }
        }
    }
    ksort($candidates);
    $bytes = array_sum(array_column($candidates, 'bytes'));
    printf("Candidates: %d (%.2f MiB)\n", count($candidates), $bytes / 1048576);

    if (!$delete) {
        saveReport($reportPath, ['target' => $target, 'bytes' => $bytes, 'candidates' => $candidates]);
        echo 'Review: ', $reportPath, "\n";
        exit;
    }

    $removed = 0;
    $freed = 0;
    $errors = 0;
    foreach ($candidates as $relative => $expected) {
        if (($previous['candidates'][$relative] ?? null) !== $expected) {
            continue;
        }
        $path = $project . '/' . $relative;
        clearstatcache(true, $path);
        if (resolved($path) !== $path || fingerprint($path) !== $expected) {
            continue;
        }
        if (!unlink($path)) {
            $errors++;
            continue;
        }
        $removed++;
        $freed += $expected['bytes'];
        echo 'Deleted: ', $relative, "\n";
    }
    printf("Deleted: %d (%.2f MiB in file sizes). Errors: %d\n", $removed, $freed / 1048576, $errors);
    exit($errors === 0 ? 0 : 1);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}

