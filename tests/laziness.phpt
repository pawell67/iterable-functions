--TEST--
Nothing is read before the result is used, and nothing is read in advance
--FILE--
<?php
require __DIR__ . '/../src/functions.php';

use function iterable\{all, any, chunk, collect, concat, filter, first, first_key, map, skip, take, zip};

function numbers(): Generator {
    for ($i = 1; ; $i++) {
        echo "read $i\n";
        yield $i;
    }
}

echo "-- creating the iterables reads nothing\n";
$results = [
    map(numbers(), fn($value) => $value),
    filter(numbers(), fn($value) => true),
    take(numbers(), 1),
    skip(numbers(), 1),
    chunk(numbers(), 1),
    concat(numbers()),
    zip(numbers()),
];
unset($results);

echo "-- take\n";
echo json_encode(collect(take(numbers(), 2))), "\n";
echo "-- take 0\n";
echo json_encode(collect(take(numbers(), 0))), "\n";
echo "-- one entry at a time through a chain\n";
foreach (take(map(numbers(), function ($value) { echo "map $value\n"; return $value; }), 2) as $value) {
    echo "got $value\n";
}
echo "-- any\n";
var_dump(any(numbers(), fn($value) => $value === 2));
echo "-- all\n";
var_dump(all(numbers(), fn($value) => $value < 2));
echo "-- first\n";
var_dump(first(numbers()));
echo "-- first_key\n";
var_dump(first_key(numbers()));
echo "-- zip ends at the first argument without entries\n";
echo json_encode(collect(zip(['a'], numbers()))), "\n";
echo json_encode(collect(zip(numbers(), ['a']))), "\n";
?>
--EXPECT--
-- creating the iterables reads nothing
-- take
read 1
read 2
[1,2]
-- take 0
[]
-- one entry at a time through a chain
read 1
map 1
got 1
read 2
map 2
got 2
-- any
read 1
read 2
bool(true)
-- all
read 1
read 2
bool(false)
-- first
read 1
int(1)
-- first_key
read 1
int(0)
-- zip ends at the first argument without entries
read 1
[["a",1]]
read 1
read 2
[[1,"a"]]
