<?php

declare(strict_types=1);

namespace GildedRose;

class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        self::increaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        self::increaseQuality($item);
    }
}
