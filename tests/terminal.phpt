--TEST--
Terminal functions: reduce(), any(), all(), first(), first_key(), count(), collect()
--FILE--
<?php
require __DIR__ . '/../src/functions.php';

use function iterable\{all, any, collect, count, first, first_key, reduce};

function gen(): Generator {
    yield 'a' => 1;
    yield 'b' => 2;
    yield 'a' => 3;
}

echo "-- reduce\n";
var_dump(reduce(gen(), fn($carry, $value, $key) => "$carry $key=$value", 'start'));
var_dump(reduce(gen(), fn($carry, $value) => $carry + $value));
var_dump(reduce([], fn($carry, $value) => $carry + $value));
var_dump(reduce([], fn($carry, $value) => $carry + $value, 5));

echo "-- any, all\n";
var_dump(any(gen(), fn($value, $key) => $key === 'b'));
var_dump(any(gen(), fn($value) => $value > 3));
var_dump(any([], fn() => true));
var_dump(all(gen(), fn($value) => $value > 0));
var_dump(all(gen(), fn($value) => $value > 1));
var_dump(all([], fn() => false));

echo "-- first, first_key\n";
var_dump(first(gen()), first_key(gen()));
var_dump(first([]), first_key([]));
var_dump(first(['x' => 'y']), first_key(['x' => 'y']));

echo "-- count\n";
var_dump(count(gen()), count([]), count(new ArrayIterator([1, 2])));

echo "-- collect\n";
echo json_encode(collect(gen())), "\n";
echo json_encode(collect(gen(), true)), "\n";
echo json_encode(collect(['x' => 1, 'y' => 2])), "\n";
echo json_encode(collect([])), "\n";
?>
--EXPECT--
-- reduce
string(17) "start a=1 b=2 a=3"
int(6)
NULL
int(5)
-- any, all
bool(true)
bool(false)
bool(false)
bool(true)
bool(false)
bool(true)
-- first, first_key
int(1)
string(1) "a"
NULL
NULL
string(1) "y"
string(1) "x"
-- count
int(3)
int(0)
int(2)
-- collect
[1,2,3]
{"a":3,"b":2}
[1,2]
[]
