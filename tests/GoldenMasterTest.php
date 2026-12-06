<?php

declare(strict_types=1);

namespace GildedRose\Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * Golden master: compares the evolution of a very large number of items over several days
 * with a reference output generated from the original code.
 *
 * To regenerate the reference (only when a behavior change is intended):
 * GOLDEN_UPDATE=1 ./vendor/bin/phpunit --filter GoldenMasterTest
 */
class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];

    private const DAYS = 3;

    public function testBehaviorMatchesTheGoldenMaster(): void
    {
        $reference = __DIR__ . '/resources/golden-master.txt';
        $actual = self::simulate();

        if (getenv('GOLDEN_UPDATE') === '1') {
            if (!is_dir(dirname($reference))) {
                mkdir(dirname($reference), 0777, true);
            }
            file_put_contents($reference, $actual);
        }

        $expected = str_replace(["\r\n", "\r"], "\n", file_get_contents($reference));
        self::assertSame($expected, $actual);
    }

    private static function simulate(): string
    {
        $out = '';
        foreach (self::NAMES as $name) {
            for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $out .= self::simulateOne($name, $sellIn, $quality);
                }
            }
        }
        // Sulfuras is legendary: its quality is 80.
        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            $out .= self::simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, 80);
        }

        return $out;
    }

    private static function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);
        $out = (string) $item;
        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $out .= ' -> ' . $item->sellIn . ',' . $item->quality;
        }
        $out .= "\n";

        return $out;
    }
}
