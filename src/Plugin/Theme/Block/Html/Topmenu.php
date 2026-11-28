<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContextTopmenu\Plugin\Theme\Block\Html;

use Magento\Framework\App\Http\Context;
use Magento\Theme\Block\Html\Topmenu as Subject;

/**
 * Caches the top menu per visitor context (customer group, login, currency and the other values of the page cache).
 */
class Topmenu
{
    /**
     * @param Context $httpContext
     */
    public function __construct(protected Context $httpContext)
    {
    }

    /**
     * Adds the vary string of the visitor context to the cache key of the top menu.
     *
     * @param Subject $subject
     * @param array $result
     *
     * @phpstan-param array<int|string, mixed> $result
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetCacheKeyInfo(Subject $subject, array $result): array
    {
        $varyString = $this->httpContext->getVaryString();

        if ($varyString !== null) {
            $result[] = sprintf('VARY_%s', $varyString);
        }

        return $result;
    }
}
