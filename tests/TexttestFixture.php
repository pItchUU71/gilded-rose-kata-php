<?php

declare(strict_types=1);

namespace GildedRose\Tests;

use GildedRose\GildedRose;
use GildedRose\Item;

require __DIR__ . '/../vendor/autoload.php';

class TexttestFixture
{
    /**
     * @param list<string> $args
     */
    public static function main(array $args): void
    {
        echo 'OMGHAI!', PHP_EOL;

        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Elixir of the Mongoose', 5, 7),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Sulfuras, Hand of Ragnaros', -1, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            new Item('Conjured Mana Cake', 3, 6),
        ];

        $app = new GildedRose($items);

        $days = 2;
        if (count($args) > 1) {
            $days = ((int) $args[1]) + 1;
        }

        for ($i = 0; $i < $days; $i++) {
            echo '-------- day ', $i, ' --------', PHP_EOL;
            echo 'name, sellIn, quality', PHP_EOL;
            foreach ($items as $item) {
                echo $item, PHP_EOL;
            }
            echo PHP_EOL;
            $app->updateQuality();
        }
    }
}

TexttestFixture::main($argv);
