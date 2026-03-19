<?php

interface IQueryCounter
{
    public function increment(string $productId): void;
}
