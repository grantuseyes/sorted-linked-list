<?php

declare(strict_types=1);

namespace SortedLinkedList\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SortedLinkedList\Enum\ListType;
use SortedLinkedList\SortedLinkedList;

final class SortedLinkedListTest extends TestCase
{
    // ==================== Integer List Tests ====================

    public function testInsertIntegersSortsInAscendingOrder(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8)->insert(1)->insert(9);

        $this->assertSame([1, 2, 5, 8, 9], $list->toArray());
    }

    public function testInsertIntegersWithNegativeValues(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(-5)->insert(3)->insert(-10)->insert(0)->insert(7);

        $this->assertSame([-10, -5, 0, 3, 7], $list->toArray());
    }

    public function testInsertIntegerDuplicates(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(3)->insert(5)->insert(5)->insert(1);

        $this->assertSame([1, 3, 5, 5, 5], $list->toArray());
    }

    public function testRemoveIntegerFromList(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8)->insert(1);

        $result = $list->remove(2);

        $this->assertTrue($result);
        $this->assertSame([1, 5, 8], $list->toArray());
    }

    public function testRemoveIntegerFromHead(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8);

        $result = $list->remove(2);

        $this->assertTrue($result);
        $this->assertSame([5, 8], $list->toArray());
    }

    public function testRemoveIntegerFromTail(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8);

        $result = $list->remove(8);

        $this->assertTrue($result);
        $this->assertSame([2, 5], $list->toArray());
    }

    public function testRemoveNonExistentInteger(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8);

        $result = $list->remove(99);

        $this->assertFalse($result);
        $this->assertSame([2, 5, 8], $list->toArray());
    }

    public function testRemoveIntegerWithDuplicatesRemovesOnlyOne(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(5)->insert(5)->insert(2);

        $result = $list->remove(5);

        $this->assertTrue($result);
        $this->assertSame([2, 5, 5], $list->toArray());
    }

    public function testRemoveAllIntegers(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(3)->insert(5)->insert(5)->insert(1)->insert(5);

        $list->remove(5);
        $list->remove(5);
        $list->remove(5);
        $list->remove(5);

        $this->assertSame([1, 3], $list->toArray());
    }

    public function testContainsIntegerReturnsTrue(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8);

        $this->assertTrue($list->contains(5));
        $this->assertTrue($list->contains(2));
        $this->assertTrue($list->contains(8));
    }

    public function testContainsIntegerReturnsFalse(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8);

        $this->assertFalse($list->contains(99));
        $this->assertFalse($list->contains(0));
    }

    public function testCountIntegerList(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $this->assertSame(0, $list->count());

        $list->insert(5)->insert(2)->insert(8);
        $this->assertSame(3, $list->count());

        $list->insert(1);
        $this->assertSame(4, $list->count());

        $list->remove(2);
        $this->assertSame(3, $list->count());
    }

    public function testCountAfterMultipleRemoves(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(5)->insert(5)->insert(3)->insert(1);

        $this->assertSame(5, $list->count());

        $list->remove(5);
        $list->remove(5);
        $list->remove(5);

        $this->assertSame(2, $list->count());
    }

    public function testIntegerListIsIterable(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2)->insert(8)->insert(1);

        $values = [];
        foreach ($list as $value) {
            $values[] = $value;
        }

        $this->assertSame([1, 2, 5, 8], $values);
    }

    // ==================== String List Tests ====================

    public function testInsertStringsSortsLexicographically(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('zebra')->insert('apple')->insert('mango')->insert('banana');

        $this->assertSame(['apple', 'banana', 'mango', 'zebra'], $list->toArray());
    }

    public function testInsertStringsWithDifferentCases(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('Zebra')->insert('apple')->insert('Apple')->insert('zebra');

        $this->assertSame(['Apple', 'Zebra', 'apple', 'zebra'], $list->toArray());
    }

    public function testInsertStringDuplicates(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('apple')->insert('banana')->insert('apple')->insert('apple');

        $this->assertSame(['apple', 'apple', 'apple', 'banana'], $list->toArray());
    }

    public function testRemoveStringFromList(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('zebra')->insert('apple')->insert('mango');

        $result = $list->remove('apple');

        $this->assertTrue($result);
        $this->assertSame(['mango', 'zebra'], $list->toArray());
    }

    public function testRemoveNonExistentString(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('zebra')->insert('apple');

        $result = $list->remove('orange');

        $this->assertFalse($result);
        $this->assertSame(['apple', 'zebra'], $list->toArray());
    }

    public function testRemoveAllStringDuplicates(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('apple')->insert('banana')->insert('apple')->insert('cherry')->insert('apple');

        $list->remove('apple');
        $list->remove('apple');
        $list->remove('apple');

        $this->assertSame(['banana', 'cherry'], $list->toArray());
    }

    public function testContainsStringReturnsTrue(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('zebra')->insert('apple')->insert('mango');

        $this->assertTrue($list->contains('apple'));
        $this->assertTrue($list->contains('zebra'));
        $this->assertTrue($list->contains('mango'));
    }

    public function testContainsStringReturnsFalse(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('zebra')->insert('apple');

        $this->assertFalse($list->contains('orange'));
        $this->assertFalse($list->contains(''));
    }

    public function testStringListIsIterable(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('zebra')->insert('apple')->insert('mango');

        $values = [];
        foreach ($list as $value) {
            $values[] = $value;
        }

        $this->assertSame(['apple', 'mango', 'zebra'], $values);
    }

    // ==================== Type Validation Tests ====================

    public function testInsertStringIntoIntegerListThrowsException(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Value must be an integer.');

        $list->insert('string');
    }

    public function testInsertIntegerIntoStringListThrowsException(): void
    {
        $list = new SortedLinkedList(ListType::STRING);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Value must be a string.');

        $list->insert(123);
    }

    public function testRemoveStringFromIntegerListThrowsException(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Value must be an integer.');

        $list->remove('string');
    }

    public function testRemoveIntegerFromStringListThrowsException(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('apple')->insert('banana');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Value must be a string.');

        $list->remove(123);
    }

    public function testContainsStringInIntegerListThrowsException(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(5)->insert(2);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Value must be an integer.');

        $list->contains('string');
    }

    // ==================== Edge Case Tests ====================

    public function testEmptyListToArray(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $this->assertSame([], $list->toArray());
    }

    public function testEmptyListCount(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $this->assertSame(0, $list->count());
    }

    public function testEmptyListContains(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $this->assertFalse($list->contains(5));
    }

    public function testEmptyListRemove(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $this->assertFalse($list->remove(5));
    }

    public function testEmptyListIsIterable(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        $values = [];
        foreach ($list as $value) {
            $values[] = $value;
        }

        $this->assertSame([], $values);
    }

    public function testInsertZero(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(0)->insert(-5)->insert(5);

        $this->assertSame([-5, 0, 5], $list->toArray());
    }

    public function testInsertEmptyString(): void
    {
        $list = new SortedLinkedList(ListType::STRING);
        $list->insert('')->insert('apple')->insert('');

        $this->assertSame(['', '', 'apple'], $list->toArray());
    }

    public function testLargeNumberOfElements(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);

        for ($i = 100; $i > 0; $i--) {
            $list->insert($i);
        }

        $this->assertSame(100, $list->count());
        $this->assertSame(range(1, 100), $list->toArray());
    }

    public function testMultipleRemoveCalls(): void
    {
        $list = new SortedLinkedList(ListType::INTEGER);
        $list->insert(1)->insert(2)->insert(2)->insert(3)->insert(3)->insert(3);

        $list->remove(2);
        $list->remove(2);
        $list->remove(3);
        $list->remove(3);
        $list->remove(3);

        $this->assertSame([1], $list->toArray());
        $this->assertSame(1, $list->count());
    }
}

