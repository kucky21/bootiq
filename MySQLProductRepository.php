<?php

class MySQLProductRepository implements IProductRepository
{
    public function __construct(
        private readonly IMySQLDriver $driver,
    ) {}

    public function findById(string $id): array
    {
        return $this->driver->findProduct($id);
    }
}
