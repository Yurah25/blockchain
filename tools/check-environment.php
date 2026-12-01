<?php
// Run: php tools/check-environment.php
$required = ['intl', 'mbstring', 'fileinfo', 'openssl', 'session'];
$loaded = array_map('strtolower', get_loaded_extensions());
$ok = true;

echo "CertiChain environment check\n";
echo 'PHP: ' . PHP_VERSION . "\n";

foreach ($required as $ext) {
    $found = in_array(strtolower($ext), $loaded, true);
    echo ($found ? '[OK] ' : '[MISSING] ') . $ext . "\n";
    if (! $found) {
        $ok = false;
    }
}

$mysqlFound = in_array('mysqli', $loaded, true) || in_array('pdo_mysql', $loaded, true);
echo ($mysqlFound ? '[OK] ' : '[MISSING] ') . "mysqli atau pdo_mysql\n";
if (! $mysqlFound) {
    $ok = false;
}

exit($ok ? 0 : 1);
