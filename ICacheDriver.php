<?php

interface ICacheDriver
{
    public function has(string $key): bool;
    public function get(string $key): ?array;
    public function set(string $key, array $value): void;
}
