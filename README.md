# DCIT 201: Programming I, Assignment 2

**Name:** Edem Wynn Ankora  
**Student ID:** 22461432  
**Repository:** https://github.com/Wynntre/dcit201-assignment2-php-22461432

## How to run

PHP 8.1 or later is needed. From the top folder of the repository:

```bash
cd q1-encapsulation && php index.php && cd ..
cd q2-inheritance && php index.php && cd ..
cd q3-polymorphism && php index.php && cd ..
cd q4-abstraction && php index.php && cd ..
```

## Question 1: Encapsulation

### Output

```text
Record for Edem Wynn Ankora (22461432)
Average with no scores: 0

Valid scores:
addScore('DCIT 201', 85): added
addScore('MATH 223', 72.5): added
addScore('STAT 112', 64): added

Invalid scores:
addScore('DCIT 205', 105): rejected
addScore('DCIT 205', -1): rejected
addScore('DCIT 201', 90): rejected
addScore('dcit201', 70): rejected

Score for DCIT 201: 85
Courses: 3
Average: 73.83

Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 112: C
Grade for DCIT 999: N/A

Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### Answer

`private` controls **who can access** a property: only code inside the same class can read or change it. `readonly` controls **how often it can be written**: once, from inside the class, and never again.

`$studentId` is `public readonly` because other code needs to read it, but it must never change after the record is created. `readonly` guarantees that without needing a getter.

`$scores` is `private` because it does change (scores get added), but every change must pass the checks in `addScore()`. If it were public, any code could put an invalid score straight into the array. `readonly` would not work here, since a readonly array cannot be added to after it is first set.

## Question 2: Inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage

Checking expiry on 2026-12-28:
Rice: not expired
Milk: expired

After a 10% discount:
Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
SKU: PH-001, price: 1800

SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Bad discount: Discount must be from 0 to 100.
Bad date: Expiry date must be in Y-m-d format.
```

### Answer

`$name` is `protected`, so `Product` and all its subclasses, including `SmartPhone`, can use `$this->name`. `$sku` is `private`, so only code written inside `Product` can use it. In `SmartPhone`, `$this->sku` does not refer to that property, and PHP gives `Warning: Undefined property`. Subclasses read the SKU through `getSku()`.

I tried adding this to `FoodItem`:

```php
public function getSku(): string
{
    return "X";
}
```

The error was:

```text
PHP Fatal error:  Cannot override final method Product::getSku() in .../q2-inheritance/FoodItem.php on line 19
```

`getSku()` is declared `final` in `Product`, which means no subclass may replace it. PHP stops with a fatal error before the program runs. I removed the method afterwards.

## Question 3: Polymorphism

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Rejected '024123': Phone number must be 10 digits starting with 0.
Rejected '2412345678': Phone number must be 10 digits starting with 0.
```

### Answer

`checkout()` accepts any object that implements `PaymentMethod`. It only calls `getName()` and `getFee()`. Each class has its own version of these methods, and PHP runs the one belonging to the object that was passed in. So the result changes while the function stays the same.

To support a gift voucher, I would add a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, and then create an object of it where it is needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```text
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3
Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3
Generated on 2026-12-28

Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
Error: There are no rows to export.
```

### Answer

`export()` is `final` because the steps (header, rows, footer) must be the same for every report, so no subclass may change them. `formatHeader()` and `formatRow()` are `abstract` because the formatting differs, so each subclass is forced to write its own.

- **Interface (`Exportable`)**: says what an exporter can do (`export()` and `getFileExtension()`), with no code. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: holds what the exporters share (title, date, footer and the export steps) and leaves the formatting to subclasses. It cannot be instantiated.
- **Trait (`Timestampable`)**: a reusable method, `stamp()`, that any class can include, whether or not it is related to reports.

## Use of AI

I used an AI tool, Claude (by Anthropic). I used it to help install php through my linux terminal and how to run the index file in the abstraction folder smoothly.
