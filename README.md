# iterable-functions

Userland polyfill for the functions of the `iterable` namespace proposed in
the PHP RFC [iterable\ functions](https://wiki.php.net/rfc/iterator_functions):
lazy and terminal functions that accept any iterable (`array|Traversable`).

> **Status: experimental.** The RFC is under discussion and the API may
> change. Version 1.0 of the RFC replaced the `iterator_*` functions that this
> package provided before.

## Installation

```bash
composer require pawell67/iterable-functions
```

Requires PHP 8.2+. Each function is declared only if it does not exist, so the
native functions are used where PHP provides them.

## Functions

Lazy functions return an iterable and read from the source only when an entry
is requested:

```php
namespace iterable;

function map(iterable $iterable, callable $callback): iterable {}
function filter(iterable $iterable, callable $callback): iterable {}
function take(iterable $iterable, int $length): iterable {}
function skip(iterable $iterable, int $offset): iterable {}
function chunk(iterable $iterable, int $size): iterable {}
function concat(iterable ...$iterables): iterable {}
function zip(iterable ...$iterables): iterable {}
function range(int $start = 0, int $end = PHP_INT_MAX, int $step = 1): iterable {}
```

Terminal functions read the source and return a result. `any()`, `all()`,
`first()` and `first_key()` stop as soon as the result is known:

```php
function reduce(iterable $iterable, callable $callback, mixed $initial = null): mixed {}
function any(iterable $iterable, callable $callback): bool {}
function all(iterable $iterable, callable $callback): bool {}
function first(iterable $iterable): mixed {}
function first_key(iterable $iterable): mixed {}
function count(iterable $iterable): int {}
function collect(iterable $iterable, bool $preserve_keys = false): array {}
```

Callbacks receive `($value, $key)`; the callback of `reduce()` receives
`($carry, $value, $key)`. `map()`, `filter()`, `take()`, `skip()` and
`concat()` preserve keys; `chunk()`, `zip()` and `range()` produce lists.

The RFC describes the behavior in detail.

## Example

```php
use function iterable\{collect, filter, map, take};

// PHP 8.6 (pipe operator and partial function application)
$emails = $users
    |> filter(?, fn (User $user) => $user->active)
    |> map(?, fn (User $user) => $user->email)
    |> take(?, 100)
    |> collect(?);

// PHP 8.2+
$emails = collect(take(
    map(
        filter($users, fn (User $user) => $user->active),
        fn (User $user) => $user->email,
    ),
    100,
));
```

`count` and `range` also exist in the global namespace. In a file that imports
them with `use function`, the unqualified names refer to these functions.

## Differences from the native implementation

The code is the userland implementation given in the RFC. The native functions
differ in two ways:

- They do not fetch what they do not use. The polyfill reads the values and
  keys of the entries that `skip()` skips, the value for `first_key()` and the
  values for `count()`, because `foreach` always fetches the value.
- `concat()` and `zip()` accept named arguments here, and reject them natively.

The php-src test suite compares both implementations.

## Tests

Tests use the php-src `.phpt` format. The bundled runner supports the
`--TEST--`, `--SKIPIF--`, `--FILE--` and `--EXPECT--` sections:

```bash
php tools/run-tests.php   # or: composer test
```

## AI assistance

The design decisions in the RFC are the author's. The code (this polyfill and
the native php-src implementation) was written with the help of an AI coding
assistant (Claude) and reviewed by the author.

## License

MIT
