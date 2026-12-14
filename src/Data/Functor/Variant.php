<?php
declare(strict_types=1);

namespace Data\Functor\Variant;

function onImpl(callable $reflect, mixed $p, callable $f, callable $g, object $r): mixed
{
    $tag = $reflect($p);
    if ($r->type === $tag) {
        return $f($r->value);
    }
    return $g($r);
}
