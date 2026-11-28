<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\ContextTopmenu\Test\Unit\Plugin\Theme\Block\Html;

use Infrangible\ContextTopmenu\Plugin\Theme\Block\Html\Topmenu;
use Magento\Framework\App\Http\Context;
use Magento\Theme\Block\Html\Topmenu as Subject;
use PHPUnit\Framework\TestCase;

/**
 * Tests the visitor context in the cache key of the top menu.
 */
class TopmenuTest extends TestCase
{
    /** The cache key of Magento's top menu block. */
    private const CACHE_KEY_INFO = [
        'BLOCK_TPL',
        'default',
        'frontend/Magento/luma/en_US/Magento_Theme/templates/html/topmenu.phtml',
        'base_url' => 'https://example.com/',
        'template' => 'Magento_Theme::html/topmenu.phtml'
    ];

    /**
     * Tests that visitors with different contexts get different cache keys, and keep Magento's key parts.
     *
     * @return void
     */
    public function testAfterGetCacheKeyInfo(): void
    {
        $subject = $this->createStub(Subject::class);

        $wholesaleKey = $this->createPlugin('wholesale')->afterGetCacheKeyInfo($subject, self::CACHE_KEY_INFO);
        $retailerKey = $this->createPlugin('retailer')->afterGetCacheKeyInfo($subject, self::CACHE_KEY_INFO);

        self::assertSame(self::CACHE_KEY_INFO + [3 => 'VARY_wholesale'], $wholesaleKey);
        self::assertSame(self::CACHE_KEY_INFO + [3 => 'VARY_retailer'], $retailerKey);
    }

    /**
     * Tests that the key stays Magento's for visitors with the default context (guests in the default currency).
     *
     * @return void
     */
    public function testAfterGetCacheKeyInfoDefaultContext(): void
    {
        self::assertSame(
            self::CACHE_KEY_INFO,
            $this->createPlugin(null)->afterGetCacheKeyInfo($this->createStub(Subject::class), self::CACHE_KEY_INFO)
        );
    }

    /**
     * Returns the plugin with the vary string of the visitor context.
     *
     * @param string|null $varyString
     *
     * @return Topmenu
     */
    private function createPlugin(?string $varyString): Topmenu
    {
        $httpContext = $this->createStub(Context::class);
        $httpContext->method('getVaryString')->willReturn($varyString);

        return new Topmenu($httpContext);
    }
}
