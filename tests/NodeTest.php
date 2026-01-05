<?php

declare(strict_types=1);

namespace SortedLinkedList\Tests;

use PHPUnit\Framework\TestCase;
use SortedLinkedList\Node;

final class NodeTest extends TestCase
{
    public function testNodeStoresIntegerValue(): void
    {
        $node = new Node(42);

        $this->assertSame(42, $node->getValue());
    }

    public function testNodeStoresStringValue(): void
    {
        $node = new Node('hello');

        $this->assertSame('hello', $node->getValue());
    }

    public function testNodeStoresNegativeInteger(): void
    {
        $node = new Node(-100);

        $this->assertSame(-100, $node->getValue());
    }

    public function testNodeStoresZero(): void
    {
        $node = new Node(0);

        $this->assertSame(0, $node->getValue());
    }

    public function testNodeStoresEmptyString(): void
    {
        $node = new Node('');

        $this->assertSame('', $node->getValue());
    }

    public function testNodeNextIsNullByDefault(): void
    {
        $node = new Node(42);

        $this->assertNull($node->getNext());
    }

    public function testNodeCanSetNextNode(): void
    {
        $node1 = new Node(1);
        $node2 = new Node(2);

        $node1->setNext($node2);

        $this->assertSame($node2, $node1->getNext());
    }

    public function testNodeCanChainMultipleNodes(): void
    {
        $node1 = new Node(1);
        $node2 = new Node(2);
        $node3 = new Node(3);

        $node1->setNext($node2);
        $node2->setNext($node3);

        $this->assertSame($node2, $node1->getNext());
        $this->assertSame($node3, $node2->getNext());
        $this->assertNull($node3->getNext());
    }

    public function testNodeCanSetNextToNull(): void
    {
        $node1 = new Node(1);
        $node2 = new Node(2);

        $node1->setNext($node2);
        $this->assertSame($node2, $node1->getNext());

        $node1->setNext(null);
        $this->assertNull($node1->getNext());
    }

    public function testNodeWithStringValueLinking(): void
    {
        $node1 = new Node('apple');
        $node2 = new Node('banana');
        $node3 = new Node('cherry');

        $node1->setNext($node2);
        $node2->setNext($node3);

        $this->assertSame('apple', $node1->getValue());
        $this->assertSame('banana', $node1->getNext()?->getValue());
        $this->assertSame('cherry', $node1->getNext()->getNext()?->getValue());
    }
}

