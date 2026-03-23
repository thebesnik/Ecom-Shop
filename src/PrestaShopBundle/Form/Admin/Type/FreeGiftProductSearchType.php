<?php
/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

declare(strict_types=1);

namespace PrestaShopBundle\Form\Admin\Type;

use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Product search input dedicated to free gift selection in discounts.
 * Uses a dedicated endpoint that returns eligibility information for each product.
 */
class FreeGiftProductSearchType extends TranslatorAwareType
{
    private RouterInterface $router;

    private string $languageIsoCode;

    public function __construct(
        TranslatorInterface $translator,
        array $locales,
        RouterInterface $router,
        string $employeeIsoCode
    ) {
        parent::__construct($translator, $locales);
        $this->router = $router;
        $this->languageIsoCode = $employeeIsoCode;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        parent::configureOptions($resolver);

        $router = $this->router;
        $languageIsoCode = $this->languageIsoCode;

        $resolver->setDefaults([
            'error_bubbling' => false,
            'required' => false,
            'label' => false,
            'placeholder' => $this->trans('Search product', 'Admin.Catalog.Help'),
            'min_length' => 3,
            'limit' => 1,
            'identifier_field' => 'id',
            'remote_url' => $router->generate('admin_discounts_search_gift_products', [
                'languageCode' => $languageIsoCode,
                'query' => '__QUERY__',
            ]),
        ]);
    }

    public function getParent(): string
    {
        return EntitySearchInputType::class;
    }
}
