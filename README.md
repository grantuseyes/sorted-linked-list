# Sorted Linked List

A sorted linked list implementation in PHP that automatically maintains elements in sorted order.

## Requirements

- PHP 8.4 or higher

## Installation

```bash
composer require grantuseyes/sorted-linked-list
```

## Usage

### Creating a List

Create a sorted linked list by specifying the type (INTEGER or STRING):

```php
use SortedLinkedList\SortedLinkedList;
use SortedLinkedList\Enum\ListType;

// Integer list
$intList = new SortedLinkedList(ListType::INTEGER);

// String list
$stringList = new SortedLinkedList(ListType::STRING);
```

### Inserting Values

Insert values that are automatically sorted:

```php
$list = new SortedLinkedList(ListType::INTEGER);
$list->insert(5)
     ->insert(2)
     ->insert(8)
     ->insert(1);

echo $list->toArray(); // [1, 2, 5, 8]
```

### Removing Values

Remove a specific value (removes first occurrence):

```php
$list = new SortedLinkedList(ListType::INTEGER);
$list->insert(5)->insert(2)->insert(8);

$removed = $list->remove(2); // true
echo $list->toArray(); // [5, 8]

$removed = $list->remove(99); // false (not found)
```

### Checking for Values

Check if a value exists in the list:

```php
$list = new SortedLinkedList(ListType::STRING);
$list->insert('apple')->insert('banana')->insert('cherry');

if ($list->contains('banana')) {
    echo "Found banana!";
}
```

### Getting the Count

```php
$list = new SortedLinkedList(ListType::INTEGER);
$list->insert(5)->insert(2)->insert(8);

echo $list->count(); // 3
```

### Converting to Array

```php
$list = new SortedLinkedList(ListType::STRING);
$list->insert('zebra')->insert('apple')->insert('mango');

$array = $list->toArray(); // ['apple', 'mango', 'zebra']
```

### Iterating Over Values

The list is iterable and can be used in foreach loops:

```php
$list = new SortedLinkedList(ListType::INTEGER);
$list->insert(5)->insert(2)->insert(8)->insert(1);

foreach ($list as $value) {
    echo $value . "\n";
}
// Output:
// 1
// 2
// 5
// 8
```
