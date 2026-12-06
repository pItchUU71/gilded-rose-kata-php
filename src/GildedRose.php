<?php

declare(strict_types=1);

namespace GildedRose;

class GildedRose
{
    private readonly ItemUpdaterFactory $updaterFactory;

    /** @var array<int, Item|null> */
    public array $items;

    /**
     * @param array<int, Item|null>|null $items
     */
    public function __construct(?array $items)
    {
        if ($items === null) {
            throw new \TypeError('items');
        }

        $this->items = $items;
        $this->updaterFactory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterFactory->updaterFor($item)->update($item);
        }
    }
}
