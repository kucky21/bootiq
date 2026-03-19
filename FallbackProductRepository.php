<?php

class FallbackProductRepository implements IProductRepository
{
    public function __construct(
        private readonly IProductRepository $primary,
        private readonly IProductRepository $fallback,
    ) {}

    public function findById(string $id): array
    {
        try {
            return $this->primary->findById($id);
        } catch (\Exception $e) {
            return $this->fallback->findById($id);
        }
    }
}
