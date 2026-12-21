--TEST--
range()
--FILE--
<?php
require __DIR__ . '/../src/functions.php';

use function iterable\{collect, range, take};

$ranges = [[0, 3], [1, 1], [3, 1], [1, 10, 4], [0, 6, 2], [5, 1, -2], [10, 1, -4], [1, 5, -1], [-2, 2],
    [PHP_INT_MAX - 1], [PHP_INT_MAX - 5, PHP_INT_MAX, 4], [PHP_INT_MIN + 1, PHP_INT_MIN, -1],
    [PHP_INT_MIN, PHP_INT_MAX, PHP_INT_MAX], [PHP_INT_MAX, PHP_INT_MIN, PHP_INT_MIN]];
foreach ($ranges as $args) {
    $result = collect(range(...$args));
    echo json_encode($args), ': ', json_encode($result), "\n";
    foreach ($result as $value) {
        if (!is_int($value)) {
            echo "not an int\n";
        }
    }
}
echo json_encode(collect(take(range(), 3))), "\n";
echo json_encode(collect(take(range(5), 3))), "\n";
echo json_encode(collect(take(range(0, PHP_INT_MIN, -3), 3))), "\n";
echo json_encode(collect(range(step: -1))), "\n";
?>
--EXPECT--
[0,3]: [0,1,2,3]
[1,1]: [1]
[3,1]: []
[1,10,4]: [1,5,9]
[0,6,2]: [0,2,4,6]
[5,1,-2]: [5,3,1]
[10,1,-4]: [10,6,2]
[1,5,-1]: []
[-2,2]: [-2,-1,0,1,2]
[9223372036854775806]: [9223372036854775806,9223372036854775807]
[9223372036854775802,9223372036854775807,4]: [9223372036854775802,9223372036854775806]
[-9223372036854775807,-9223372036854775808,-1]: [-9223372036854775807,-9223372036854775808]
[-9223372036854775808,9223372036854775807,9223372036854775807]: [-9223372036854775808,-1,9223372036854775806]
[9223372036854775807,-9223372036854775808,-9223372036854775808]: [9223372036854775807,-1]
[0,1,2]
[5,6,7]
[0,-3,-6]
[]
