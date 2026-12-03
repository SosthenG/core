<?php

/*
 * This file is part of the API Platform project.
 *
 * (c) Kévin Dunglas <dunglas@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace ApiPlatform\Laravel\Metadata;

use ApiPlatform\Laravel\Eloquent\Metadata\ModelMetadata;
use ApiPlatform\Metadata\Resource\Factory\CachedViewResolverFactory;
use ApiPlatform\Metadata\Resource\Factory\ViewResolverFactoryInterface;
use ApiPlatform\Metadata\Resource\ViewResolver;

/**
 * @internal
 */
final class CacheViewResolverFactory implements ViewResolverFactoryInterface
{
    use MetadataCacheTrait;

    /**
     * @var array<string, ViewResolver>
     */
    private array $localCache = [];

    public function __construct(
        private readonly ViewResolverFactoryInterface $decorated,
        private readonly string $cacheStore,
        private readonly ?ModelMetadata $modelMetadata = null,
    ) {
    }

    public function create(): ViewResolver
    {
        return $this->cached(CachedViewResolverFactory::CACHE_KEY, fn (): ViewResolver => $this->decorated->create());
    }
}
