<?php

namespace App\Services;

use Closure;
use Illuminate\Contracts\Cache\Repository as CacheRepository;

class ApiCacheService
{
    public function __construct(protected CacheRepository $cache)
    {
    }

    public function rememberByTag(string $tag, string $key, int $ttlSeconds, Closure $callback)
    {
        $cacheKey = "api_cache:{$tag}:{$key}";

        return $this->cache->remember($cacheKey, $ttlSeconds, function () use ($tag, $cacheKey, $callback) {
            $this->registerKey($tag, $cacheKey);

            return $callback();
        });
    }

    public function invalidateTag(string $tag): void
    {
        $registryKey = $this->registryKey($tag);
        $cacheKeys = $this->cache->pull($registryKey, []);

        foreach ($cacheKeys as $cacheKey) {
            $this->cache->forget($cacheKey);
        }
    }

    public function put(string $key, mixed $value, int $ttlSeconds): void
    {
        $this->cache->put($key, $value, $ttlSeconds);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->cache->get($key, $default);
    }

    private function registerKey(string $tag, string $cacheKey): void
    {
        $registryKey = $this->registryKey($tag);
        $keys = $this->cache->get($registryKey, []);

        if (! in_array($cacheKey, $keys, true)) {
            $keys[] = $cacheKey;
            $this->cache->forever($registryKey, array_values(array_unique($keys)));
        }
    }

    private function registryKey(string $tag): string
    {
        return "api_cache_registry:{$tag}";
    }
}
