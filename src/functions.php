<?php

/*
 * Userland polyfill for the functions of the iterable namespace proposed in
 * https://wiki.php.net/rfc/iterator_functions. The code is the userland
 * implementation given in the RFC.
 *
 * Each function is declared only if it does not exist, so that the native
 * functions are used where PHP provides them.
 *
 * This file does not declare strict_types on purpose: the native functions
 * call their callbacks in coercive typing mode.
 */

namespace iterable;

if (!\function_exists('iterable\\map')) {
    function map(iterable $iterable, callable $callback): iterable {
        foreach ($iterable as $key => $value) {
            yield $key => $callback($value, $key);
        }
    }
}

if (!\function_exists('iterable\\filter')) {
    function filter(iterable $iterable, callable $callback): iterable {
        foreach ($iterable as $key => $value) {
            if ($callback($value, $key)) {
                yield $key => $value;
            }
        }
    }
}

if (!\function_exists('iterable\\take')) {
    function take(iterable $iterable, int $length): iterable {
        if ($length < 0) {
            throw new \ValueError('iterable\\take(): Argument #2 ($length) must be greater than or equal to 0');
        }
        return (function () use ($iterable, $length) {
            if ($length === 0) {
                return;
            }
            foreach ($iterable as $key => $value) {
                yield $key => $value;
                if (--$length === 0) {
                    return;
                }
            }
        })();
    }
}

if (!\function_exists('iterable\\skip')) {
    function skip(iterable $iterable, int $offset): iterable {
        if ($offset < 0) {
            throw new \ValueError('iterable\\skip(): Argument #2 ($offset) must be greater than or equal to 0');
        }
        return (function () use ($iterable, $offset) {
            foreach ($iterable as $key => $value) {
                if ($offset > 0) {
                    $offset--;
                    continue;
                }
                yield $key => $value;
            }
        })();
    }
}

if (!\function_exists('iterable\\chunk')) {
    function chunk(iterable $iterable, int $size): iterable {
        if ($size < 1) {
            throw new \ValueError('iterable\\chunk(): Argument #2 ($size) must be greater than 0');
        }
        return (function () use ($iterable, $size) {
            $chunk = [];
            foreach ($iterable as $value) {
                $chunk[] = $value;
                if (\count($chunk) === $size) {
                    yield $chunk;
                    $chunk = [];
                }
            }
            if ($chunk !== []) {
                yield $chunk;
            }
        })();
    }
}

if (!\function_exists('iterable\\concat')) {
    function concat(iterable ...$iterables): iterable {
        foreach ($iterables as $iterable) {
            foreach ($iterable as $key => $value) {
                yield $key => $value;
            }
        }
    }
}

if (!\function_exists('iterable\\zip')) {
    function zip(iterable ...$iterables): iterable {
        if ($iterables === []) {
            return;
        }
        $iterator = static function (iterable $iterable): \Iterator {
            if (\is_array($iterable)) {
                return new \ArrayIterator($iterable);
            }
            while ($iterable instanceof \IteratorAggregate) {
                $iterable = $iterable->getIterator();
            }
            return $iterable instanceof \Iterator ? $iterable : new \IteratorIterator($iterable);
        };
        $iterators = [];
        for ($first = true; ; $first = false) {
            $values = [];
            foreach ($iterables as $i => $iterable) {
                if ($first) {
                    $iterators[$i] = $iterator($iterable);
                    $iterators[$i]->rewind();
                } else {
                    $iterators[$i]->next();
                }
                if (!$iterators[$i]->valid()) {
                    return;
                }
                $values[] = $iterators[$i]->current();
            }
            yield $values;
        }
    }
}

if (!\function_exists('iterable\\range')) {
    function range(int $start = 0, int $end = PHP_INT_MAX, int $step = 1): iterable {
        if ($step === 0) {
            throw new \ValueError('iterable\\range(): Argument #3 ($step) cannot be 0');
        }
        return (function () use ($start, $end, $step) {
            for ($i = $start; $step > 0 ? $i <= $end : $i >= $end; $i += $step) {
                yield $i;
                // Stop before $i + $step would pass $end or overflow.
                if ($step > 0 ? $end - $i < $step : $end - $i > $step) {
                    return;
                }
            }
        })();
    }
}

if (!\function_exists('iterable\\reduce')) {
    function reduce(iterable $iterable, callable $callback, mixed $initial = null): mixed {
        $carry = $initial;
        foreach ($iterable as $key => $value) {
            $carry = $callback($carry, $value, $key);
        }
        return $carry;
    }
}

if (!\function_exists('iterable\\any')) {
    function any(iterable $iterable, callable $callback): bool {
        foreach ($iterable as $key => $value) {
            if ($callback($value, $key)) {
                return true;
            }
        }
        return false;
    }
}

if (!\function_exists('iterable\\all')) {
    function all(iterable $iterable, callable $callback): bool {
        foreach ($iterable as $key => $value) {
            if (!$callback($value, $key)) {
                return false;
            }
        }
        return true;
    }
}

if (!\function_exists('iterable\\first')) {
    function first(iterable $iterable): mixed {
        foreach ($iterable as $value) {
            return $value;
        }
        return null;
    }
}

if (!\function_exists('iterable\\first_key')) {
    function first_key(iterable $iterable): mixed {
        foreach ($iterable as $key => $value) {
            return $key;
        }
        return null;
    }
}

if (!\function_exists('iterable\\count')) {
    function count(iterable $iterable): int {
        $count = 0;
        foreach ($iterable as $value) {
            $count++;
        }
        return $count;
    }
}

if (!\function_exists('iterable\\collect')) {
    function collect(iterable $iterable, bool $preserve_keys = false): array {
        $array = [];
        if ($preserve_keys) {
            foreach ($iterable as $key => $value) {
                $array[$key] = $value;
            }
        } else {
            foreach ($iterable as $value) {
                $array[] = $value;
            }
        }
        return $array;
    }
}
