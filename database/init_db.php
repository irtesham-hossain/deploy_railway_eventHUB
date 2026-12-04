<?php
/**
 * Creates the EventHub tables and demo data on an empty database.
 * Used by the Docker image (Railway) on start-up; does nothing if the
 * tables already exist, so restarts keep your data.
 *
 *   php database/init_db.php          import only if the database is empty
 *   php database/init_db.php --force  drop and re-import (fresh demo dates)
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/config.php';

$force = in_array('--force', $argv, true);
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

$pdo = null;
for ($try = 1; $try <= 30; $try++) {
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        break;
    } catch (PDOException $e) {
        fwrite(STDERR, "init_db: database not ready ($try/30): {$e->getMessage()}\n");
        sleep(2);
    }
}
if (!$pdo) {
    fwrite(STDERR, "init_db: giving up; the site will show the database error page.\n");
    exit(1);
}

$hasUsers = (bool) $pdo->query("SHOW TABLES LIKE 'users'")->fetchColumn();
if ($hasUsers && !$force) {
    echo "init_db: tables already exist, nothing to do.\n";
    exit(0);
}

$pdo->exec("SET time_zone = '" . (new DateTime())->format('P') . "'");
$pdo->exec("SET SESSION sql_mode = REPLACE(@@SESSION.sql_mode, 'ONLY_FULL_GROUP_BY', '')");

$statements = split_sql(file_get_contents(__DIR__ . '/eventhub_hosting.sql'));
foreach ($statements as $i => $sql) {
    try {
        $pdo->exec($sql);
    } catch (PDOException $e) {
        fwrite(STDERR, 'init_db: statement ' . ($i + 1) . " failed: {$e->getMessage()}\n" . substr($sql, 0, 200) . "\n");
        exit(1);
    }
}
echo 'init_db: imported ' . count($statements) . " statements.\n";

/** Split a dump into statements, ignoring ; inside quotes and -- comments. */
function split_sql(string $text): array
{
    $out = [];
    $buf = '';
    $quote = null;
    $len = strlen($text);
    for ($i = 0; $i < $len; $i++) {
        $c = $text[$i];
        if ($quote !== null) {
            $buf .= $c;
            if ($c === '\\' && $i + 1 < $len) {
                $buf .= $text[++$i];
            } elseif ($c === $quote) {
                if ($i + 1 < $len && $text[$i + 1] === $quote) {
                    $buf .= $text[++$i];      // doubled quote inside a string
                } else {
                    $quote = null;
                }
            }
            continue;
        }
        if ($c === '-' && substr($text, $i, 3) === '-- ' || ($c === '#' && trim($buf) === '')) {
            $end = strpos($text, "\n", $i);
            $i = $end === false ? $len : $end;
            $buf .= "\n";
            continue;
        }
        if ($c === "'" || $c === '"' || $c === '`') {
            $quote = $c;
        } elseif ($c === ';') {
            if (trim($buf) !== '') {
                $out[] = trim($buf);
            }
            $buf = '';
            continue;
        }
        $buf .= $c;
    }
    if (trim($buf) !== '') {
        $out[] = trim($buf);
    }
    return $out;
}
