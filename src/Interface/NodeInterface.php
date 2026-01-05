<?php

declare(strict_types=1);

namespace SortedLinkedList\Interface;

interface NodeInterface
{
    public function getValue(): int|string;
    public function getNext(): ?NodeInterface;
    public function setNext(?NodeInterface $next): void;

}