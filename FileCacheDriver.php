<?php

class FileCacheDriver implements ICacheDriver
{
    public function __construct(
        private readonly string $directory,
    ) {}

    public function has(string $key): bool
    {
        return is_file($this->path($key));
    }

    public function get(string $key): ?array
    {
        $path = $this->path($key);

        return is_file($path) ? json_decode(file_get_contents($path), true) : null;
    }

    public function set(string $key, array $value): void
    {
        file_put_contents($this->path($key), json_encode($value));
    }

    private function path(string $key): string
    {
        return rtrim($this->directory, '/') . '/' . md5($key) . '.json';
    }
}
