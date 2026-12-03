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

namespace ApiPlatform\Metadata\Resource\Factory;

use ApiPlatform\Metadata\Resource\ViewResolver;

/**
 * Resolves the views from the complete resource metadata.
 *
 * @internal
 */
final class ViewResolverFactory implements ViewResolverFactoryInterface
{
    private ?ViewResolver $viewResolver = null;

    public function __construct(
        private readonly ResourceNameCollectionFactoryInterface $resourceNameCollectionFactory,
        private readonly ResourceMetadataCollectionFactoryInterface $resourceMetadataCollectionFactory,
    ) {
    }

    public function create(): ViewResolver
    {
        if ($this->viewResolver) {
            return $this->viewResolver;
        }

        $operations = [];
        foreach ($this->resourceNameCollectionFactory->create() as $resourceClass) {
            foreach ($this->resourceMetadataCollectionFactory->create($resourceClass) as $resource) {
                foreach ($resource->getOperations() ?? [] as $operation) {
                    $operations[] = $operation;
                }
            }
        }

        return $this->viewResolver = new ViewResolver($operations);
    }
}
