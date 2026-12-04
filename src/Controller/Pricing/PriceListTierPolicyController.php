<?php

declare(strict_types=1);

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace BackOfficeDefaultTwigBundle\Controller\Pricing;

use BackOfficeDefaultTwigBundle\Service\PriceList\PriceListTierPolicySetting;
use BackOfficeDefaultTwigBundle\Service\PriceList\PriceListWriteGate;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Thelia\Core\Security\AccessManager;

/**
 * The shop rule for a quantity tier met with a promotion or a customer discount.
 */
#[Route('/admin/pricing/price-lists/tier-policy', name: 'admin.pricing.price_list.tier_policy', methods: ['POST'])]
final readonly class PriceListTierPolicyController
{
    public const LABEL = 'Price list tier rule';

    public function __construct(
        private PriceListWriteGate $gate,
        private PriceListTierPolicySetting $setting,
        private UrlGeneratorInterface $urls,
        private TranslatorInterface $translator,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $value = (string) $request->request->get('tier_policy', '');

        return $this->gate->run(
            $request,
            AccessManager::UPDATE,
            self::LABEL,
            $this->urls->generate('admin.pricing.price_list.list'),
            null,
            'The tier rule was saved.',
            function () use ($value): string {
                $this->setting->write($value, $this->translator->trans('This tier rule does not exist.'));

                return \sprintf('Price list tier rule set to %s', $value);
            },
        );
    }
}
