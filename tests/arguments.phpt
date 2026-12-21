--TEST--
Arguments are validated when the function is called
--FILE--
<?php
require __DIR__ . '/../src/functions.php';

use function iterable\{chunk, range, skip, take};

function source(): Generator {
    echo "read\n";
    yield 1;
}

foreach ([
    fn() => take(source(), -1),
    fn() => skip(source(), -1),
    fn() => chunk(source(), 0),
    fn() => range(0, 1, 0),
] as $call) {
    try {
        $call();
        echo "no exception\n";
    } catch (ValueError $e) {
        echo $e::class, ': ', $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
ValueError: iterable\take(): Argument #2 ($length) must be greater than or equal to 0
ValueError: iterable\skip(): Argument #2 ($offset) must be greater than or equal to 0
ValueError: iterable\chunk(): Argument #2 ($size) must be greater than 0
ValueError: iterable\range(): Argument #3 ($step) cannot be 0
