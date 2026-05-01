<?php
/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

declare(strict_types=1);

namespace PrestaShop\PrestaShop\Adapter\CartRule;

use CartRule;
use PrestaShop\PrestaShop\Core\FeatureFlag\FeatureFlagSettings;
use PrestaShop\PrestaShop\Core\FeatureFlag\FeatureFlagStateCheckerInterface;
use PrestaShopCollection;

/**
 * Handles disabling of cart rules when their eligibility conditions are no longer met.
 */
class CartRuleDisablerService
{
    public function __construct(
        private readonly FeatureFlagStateCheckerInterface $featureFlagStateChecker,
    ) {
    }

    /**
     * Disables all active free gift discounts that use the given product as their gift.
     * Called when a product becomes ineligible as a free gift (minimum quantity changed,
     * required customization added) or when the product is deleted.
     */
    public function disableCartRulesThatUsedProductAsGift(int $productId): void
    {
        if (!$this->featureFlagStateChecker->isEnabled(FeatureFlagSettings::FEATURE_FLAG_DISCOUNT)) {
            return;
        }

        $cartRules = new PrestaShopCollection(CartRule::class);
        $cartRules->where('gift_product', '=', $productId);
        $cartRules->where('active', '=', 1);

        foreach ($cartRules as $cartRule) {
            /* @var CartRule $cartRule */
            $cartRule->active = false;
            $cartRule->update();
        }
    }
}
