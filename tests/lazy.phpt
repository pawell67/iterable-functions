--TEST--
Lazy functions: map(), filter(), take(), skip(), chunk(), concat(), zip()
--FILE--
<?php
require __DIR__ . '/../src/functions.php';

use function iterable\{chunk, collect, concat, filter, map, skip, take, zip};

function gen(): Generator {
    yield 'a' => 1;
    yield 'b' => 2;
    yield 'a' => 3;
    yield 7 => 4;
}

/* Pairs, because the keys of an iterator can repeat. */
function entries(iterable $iterable): string {
    $entries = [];
    foreach ($iterable as $key => $value) {
        $entries[] = json_encode($key) . ' => ' . json_encode($value);
    }
    return '[' . implode(', ', $entries) . "]\n";
}

echo 'map: ', entries(map(gen(), fn($value, $key) => "$key$value"));
echo 'filter: ', entries(filter(gen(), fn($value) => $value % 2));
echo 'filter by key: ', entries(filter(gen(), fn($value, $key) => $key === 'a'));
echo 'take: ', entries(take(gen(), 2));
echo 'take 0: ', entries(take(gen(), 0));
echo 'skip: ', entries(skip(gen(), 3));
echo 'chunk: ', entries(chunk(gen(), 3));
echo 'concat: ', entries(concat(['x' => 0], gen(), new ArrayIterator([9])));
echo 'concat of nothing: ', entries(concat());
echo 'zip: ', entries(zip(gen(), ['p', 'q'], new ArrayObject(['r', 's', 't'])));
echo 'zip of nothing: ', entries(zip());
echo 'array: ', entries(map(['k' => 1], fn($value) => $value + 1));
echo 'chain: ', json_encode(collect(take(map(filter(gen(), fn($value) => $value > 1), fn($value) => $value * 10), 2))), "\n";

echo "-- the result is a Generator and can be iterated once\n";
$result = map([1, 2], fn($value) => $value);
var_dump($result instanceof Generator);
echo entries($result);
try {
    echo entries($result);
} catch (Exception $e) {
    echo $e::class, ': ', $e->getMessage(), "\n";
}

echo "-- callbacks are called in coercive typing mode\n";
echo entries(map([123], fn(string $value) => strlen($value)));
?>
--EXPECT--
map: ["a" => "a1", "b" => "b2", "a" => "a3", 7 => "74"]
filter: ["a" => 1, "a" => 3]
filter by key: ["a" => 1, "a" => 3]
take: ["a" => 1, "b" => 2]
take 0: []
skip: [7 => 4]
chunk: [0 => [1,2,3], 1 => [4]]
concat: ["x" => 0, "a" => 1, "b" => 2, "a" => 3, 7 => 4, 0 => 9]
concat of nothing: []
zip: [0 => [1,"p","r"], 1 => [2,"q","s"]]
zip of nothing: []
array: ["k" => 2]
chain: [20,30]
-- the result is a Generator and can be iterated once
bool(true)
[0 => 1, 1 => 2]
Exception: Cannot traverse an already closed generator
-- callbacks are called in coercive typing mode
[0 => 3]
