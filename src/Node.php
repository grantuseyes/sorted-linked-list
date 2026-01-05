<?php

declare(strict_types=1);

namespace SortedLinkedList;

use SortedLinkedList\Interface\NodeInterface;

final class Node implements NodeInterface
{
    private ?NodeInterface $next = null;

    public function __construct(
        private readonly int|string $value
    ) {
    }

    public function getValue(): int|string
    {
        return $this->value;
    }

    public function getNext(): ?NodeInterface
    {
        return $this->next;
    }

    public function setNext(?NodeInterface $next): void
    {
        $this->next = $next;
    }
}