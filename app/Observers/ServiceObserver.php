<?php

namespace App\Observers;

use App\Models\Service;
use App\Support\ServiceCache;

class ServiceObserver
{
    public function __construct(private readonly ServiceCache $cache) {}

    /**
     * Covers both creates and updates.
     */
    public function saved(Service $service): void
    {
        $this->cache->flush();
    }

    public function deleted(Service $service): void
    {
        $this->cache->flush();
    }
}
