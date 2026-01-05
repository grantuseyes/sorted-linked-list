<?php

declare(strict_types=1);

namespace SortedLinkedList\Interface;

interface SortedLinkedListInterface
{
    public function insert(int|string $value): self;
    public function remove(int|string $value): bool;
    public function contains(int|string $value): bool;
    /**
     * @return array<int|string>
     */
    public function toArray(): array;
}