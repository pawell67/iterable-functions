--TEST--
Loading the polyfill twice (or next to a native implementation) does not redeclare functions
--FILE--
<?php
require __DIR__ . '/../src/functions.php';
require __DIR__ . '/../src/functions.php';

foreach (['map', 'filter', 'take', 'skip', 'chunk', 'concat', 'zip', 'range',
        'reduce', 'any', 'all', 'first', 'first_key', 'count', 'collect'] as $name) {
    if (!function_exists("iterable\\$name")) {
        echo "missing: $name\n";
    }
}
echo "ok\n";
?>
--EXPECT--
ok
