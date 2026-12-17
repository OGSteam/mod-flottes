<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../core/Production.php';

function ogame_production_building($type, $building, $technology, $player, $config): array
{
    $GLOBALS['productionCall'] = compact('type', 'building', 'technology', 'player', 'config');
    return ['M' => 80];
}

final class ProductionTest extends TestCase
{
    public function testForwardsRealCoordinatesAndUniverseSpeed(): void
    {
        $result = mod_flottes_production(
            'M',
            ['M' => 10, 'galaxy' => 2, 'system' => 30, 'row' => 8],
            ['NRJ' => 4],
            ['class' => 'COL'],
            ['speed_uni' => 4]
        );

        self::assertSame(['M' => 80], $result);
        self::assertSame('2:30:8', $GLOBALS['productionCall']['building']['coordinates']);
        self::assertSame(4, $GLOBALS['productionCall']['config']['speed_uni']);
        self::assertSame(['NRJ' => 4], $GLOBALS['productionCall']['technology']);
    }
}
