<?php

namespace App\Support;

use Closure;
use Illuminate\Contracts\Cache\Repository;

/**
 * Read-through cache for service endpoints.
 *
 * Keys are namespaced with a version number that lives in the cache itself.
 * Invalidating means bumping that number: every key built from the old version
 * becomes unreachable at once and expires on its own. That works on every cache
 * driver, unlike cache tags, which the database and file stores do not support.
 */
class ServiceCache
{
    /**
     * How long a cached read stays fresh, in seconds.
     *
     * Writes invalidate immediately, so this is only a backstop for changes
     * made outside the application (a manual SQL update, another service).
     */
    public const TTL = 300;

    private const VERSION_KEY = 'services:version';

    public function __construct(private readonly Repository $cache) {}

    /**
     * Get the cached value for a key, computing and storing it on a miss.
     */
    public function remember(string $key, Closure $callback): mixed
    {
        return $this->cache->remember($this->qualify($key), self::TTL, $callback);
    }

    /**
     * Invalidate every cached service read.
     */
    public function flush(): void
    {
        // add() is a no-op when the key already exists, so this seeds the
        // counter on first use without clobbering a live version.
        $this->cache->add(self::VERSION_KEY, 1);
        $this->cache->increment(self::VERSION_KEY);
    }

    /**
     * The current namespace version. Reading never writes to the cache.
     */
    public function version(): int
    {
        return (int) ($this->cache->get(self::VERSION_KEY) ?? 1);
    }

    private function qualify(string $key): string
    {
        return 'services:v'.$this->version().':'.$key;
    }
}
