<?php

class ProductController
{
    public function __construct(
        private readonly IProductRepository $repository,
        private readonly ICacheDriver $cache,
        private readonly IQueryCounter $counter,
    ) {}

    /**
     * Vrátí detail produktu jako JSON
     * Výsledek je cachován, počet dotazů na produkt je přičíntaný
     *
     * @param string $id
     * @return string
     */
    public function detail(string $id): string
    {
        $product = $this->cache->get($id);

        if ($product === null) {
            $product = $this->repository->findById($id);
            $this->cache->set($id, $product);
        }

        $this->counter->increment($id);

        return json_encode($product);
    }
}
