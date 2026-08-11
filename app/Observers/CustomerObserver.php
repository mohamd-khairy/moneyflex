<?php

namespace App\Observers;

use App\Models\Customer;
use App\Support\ServiceCache;

class CustomerObserver
{
    public function __construct(private readonly ServiceCache $cache) {}

    /**
     * Cached service payloads embed the customer, so renaming a customer makes
     * every cached service that belongs to them stale.
     */
    public function saved(Customer $customer): void
    {
        $this->cache->flush();
    }

    /**
     * The services table cascades on delete in the database, which never fires
     * Eloquent events for the rows it removes. Without this, deleting a
     * customer would leave their services in the cache.
     */
    public function deleted(Customer $customer): void
    {
        $this->cache->flush();
    }
}
