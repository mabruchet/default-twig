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

namespace BackOfficeDefaultTwigBundle\Service\PriceList;

use Thelia\Domain\Pricing\PriceList\PriceListTierPolicy;
use Thelia\Model\ConfigQuery;

/**
 * The shop setting that says how a quantity tier of a price list combines with the promotion and the customer discount.
 */
final readonly class PriceListTierPolicySetting
{
    /** The text that names each policy. */
    public const LABELS = [
        'lowest' => 'The lowest price wins',
        'tier' => 'The tier prevails, neither promotion nor discount',
        'compose' => 'A tier in percent applies to the promotion price, a tier in price replaces the catalogue price and the promotion does not play; the customer discount applies afterwards',
    ];

    /**
     * @return array<string, string> the value of each policy and the text that names it
     */
    public function choices(): array
    {
        $choices = [];
        foreach (PriceListTierPolicy::cases() as $policy) {
            $choices[$policy->value] = self::LABELS[$policy->value];
        }

        return $choices;
    }

    public function current(): string
    {
        return PriceListTierPolicy::fromShopConfiguration()->value;
    }

    /**
     * @throws PriceListRefusedException
     */
    public function write(string $value, string $refusal): void
    {
        $policy = PriceListTierPolicy::tryFrom($value) ?? throw new PriceListRefusedException($refusal);

        ConfigQuery::write(PriceListTierPolicy::CONFIG_KEY, $policy->value);
    }
}
