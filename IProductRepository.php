<?php

interface IProductRepository
{
    public function findById(string $id): array;
}
