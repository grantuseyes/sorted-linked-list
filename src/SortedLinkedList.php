<?php

declare(strict_types=1);

namespace SortedLinkedList;

use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use SortedLinkedList\Enum\ListType;
use SortedLinkedList\Interface\SortedLinkedListInterface;
use SortedLinkedList\Interface\NodeInterface;
use Traversable;

/**
 * @implements IteratorAggregate<int, int|string>
 */
final class SortedLinkedList implements SortedLinkedListInterface, IteratorAggregate, Countable
{
    private ?NodeInterface $head = null;

    /**
     * @var int<0, max>
     */
    private int $count = 0;

    public function __construct(
        private readonly ListType $type
    ) {
    }

    public function insert(int|string $value): self
    {
        $this->validateType($value);

        $newNode = new Node($value);

        if ($this->head === null || $this->compare($value, $this->head->getValue()) < 0) {
            $newNode->setNext($this->head);
            $this->head = $newNode;
            $this->count++;

            return $this;
        }

        $current = $this->head;
        while ($current->getNext() !== null && $this->compare($current->getNext()->getValue(), $value) < 0) {
            $current = $current->getNext();
        }

        $newNode->setNext($current->getNext());
        $current->setNext($newNode);
        $this->count++;

        return $this;
    }

    public function remove(int|string $value): bool
    {
        $this->validateType($value);

        if ($this->head === null) {
            return false;
        }

        if ($this->compare($this->head->getValue(), $value) === 0) {
            $this->head = $this->head->getNext();
            $this->count = max(0, $this->count - 1);

            return true;
        }

        $current = $this->head;
        while ($current->getNext() !== null && $this->compare($current->getNext()->getValue(), $value) < 0) {
            $current = $current->getNext();
        }

        if ($current->getNext() !== null && $this->compare($current->getNext()->getValue(), $value) === 0) {
            $current->setNext($current->getNext()->getNext());
            $this->count = max(0, $this->count - 1);

            return true;
        }

        return false;
    }

    public function contains(int|string $value): bool
    {
        $this->validateType($value);

        $current = $this->head;
        while ($current !== null) {
            if ($this->compare($current->getValue(), $value) === 0) {
                return true;
            }
            $current = $current->getNext();
        }

        return false;
    }

    /**
     * @return array<int|string>
     */
    public function toArray(): array
    {
        $array = [];
        $current = $this->head;

        while ($current !== null) {
            $array[] = $current->getValue();
            $current = $current->getNext();
        }

        return $array;
    }

    public function getIterator(): Traversable
    {
        $current = $this->head;
        while ($current !== null) {
            yield $current->getValue();
            $current = $current->getNext();
        }
    }

    /**
     * @return int<0, max>
     */
    public function count(): int
    {
        return $this->count;
    }

    private function compare(int|string $a, int|string $b): int
    {
        return match ($this->type) {
            ListType::INTEGER => $a <=> $b,
            ListType::STRING => strcmp((string) $a, (string) $b),
        };
    }

    private function validateType(int|string $value): void
    {
        match ($this->type) {
            ListType::INTEGER => is_int($value) || throw new InvalidArgumentException('Value must be an integer.'),
            ListType::STRING => is_string($value) || throw new InvalidArgumentException('Value must be a string.'),
        };
    }
}