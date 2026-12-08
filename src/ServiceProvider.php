<?php

declare(strict_types=1);

namespace FrostyMedia\WpRestCop;

use FrostyMedia\WpRestCop\RestApi\MeterMaid;
use FrostyMedia\WpRestCop\RestApi\Rules\IpRules;
use TheFrosty\WpUtilities\Plugin\DefaultServiceProvider;

/**
 * Class ServiceProvider
 * Container entries for the plugin, plus wp-utilities' defaults (incl. `self::REQUEST`).
 * @package FrostyMedia\WpRestCop
 */
class ServiceProvider extends DefaultServiceProvider
{

    public const string IP_RULES = 'ip_rules';
    public const string METER_MAID = 'meter_maid';

    /**
     * Container entries (shared factories).
     * @return array<string, callable>
     */
    public function getDefinitions(): array
    {
        return [
            ...parent::getDefinitions(),
            self::IP_RULES => static fn(): IpRules => new IpRules(),
            self::METER_MAID => static fn(): MeterMaid => new MeterMaid(),
        ];
    }
}
