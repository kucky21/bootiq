<?php

class ElasticSearchProductRepository implements IProductRepository
{
    public function __construct(
        private readonly IElasticSearchDriver $driver,
    ) {}

    public function findById(string $id): array
    {
        return $this->driver->findById($id);
    }
}
