<?php

class FileQueryCounter implements IQueryCounter
{
    public function __construct(
        private readonly string $filePath,
    ) {}

    public function increment(string $productId): void
    {
        $counts = $this->load();
        $counts[$productId] = ($counts[$productId] ?? 0) + 1;
        $this->save($counts);
    }

    private function load(): array
    {
        return is_file($this->filePath) ? json_decode(file_get_contents($this->filePath), true): [];
    }

    private function save(array $counts): void
    {
        file_put_contents($this->filePath, json_encode($counts), LOCK_EX);
    }
}
