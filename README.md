# DCIT 201: Programming I, Assignment 2

**Name:** Gilbert Ofori Nti
**Student ID:** 10978730
**Repository:** https://github.com/OFORI001/dcit201-assignment2-php-10978730

## How to run

Requires PHP 8.1 or later. From the repository folder:

```
cd q1-encapsulation && php index.php && cd ..
cd q2-inheritance && php index.php && cd ..
cd q3-polymorphism && php index.php && cd ..
cd q4-abstraction && php index.php && cd ..
```

## Question 1: Encapsulation

### Output

```
10978730: Gilbert Ofori Nti
Average with no scores: 0
Add DCIT 201 (82): added
Add MATH 223 (74.5): added
Add STAT 221 (48): added
Add UGRC 210 (101): rejected
Add UGRC 220 (-1): rejected
Add DCIT 201 (60): rejected
Add dcit201 (70): rejected
Courses: 3
Score for DCIT 201: 82
Average: 68.17
Grade DCIT 201: A
Grade MATH 223: B
Grade STAT 221: E
Grade DCIT 999: N/A
Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **where** a property can be accessed: only inside the class that declares it. `readonly` controls **how often** it can be written: once, and never again.

`$studentId` is `public readonly` because other code needs to read it, but it must never change. `$scores` is `private` because it does change (courses get added), and every change must go through `addScore()` so that it is checked. It cannot be `readonly`, since adding an item to a readonly array is a modification and throws an Error.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2200.00, 24-month warranty, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% off: Galaxy A15 (PH-001) - GHS 1980.00, 24-month warranty, 128GB storage
Caught: Discount must be between 0 and 100.
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`$name` is `protected`, so it is visible inside `Product` and all its subclasses, including `SmartPhone`. `$sku` is `private`, so it is visible only inside `Product`. A subclass reads it through `getSku()`.

I tried adding `getSku()` to `FoodItem` and got:

```
PHP Fatal error:  Cannot override final method Product::getSku() in Products.php
```

`getSku()` is declared `final`, so no subclass may redefine it. PHP stops while compiling the class, so try/catch cannot handle it.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone must be 10 digits starting with 0.
```

### In your README

`checkout()` depends only on the `PaymentMethod` interface. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the class of the object it was actually given, so the result differs while the function stays the same.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` with its own `getName()` and `getFee()`, then create an object of it. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

### Output

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64
Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 64 |

Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is `final` because the order of steps (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are `abstract` because only the formatting differs, so each subclass must supply it.

- The **interface** `Exportable` states what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared state and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is reusable code that any class can include, without it being a parent class.

## AI tool statement

I used Claude (an AI tool by Anthropic). It exlained the concept and heled debugged the PHP code, the test programs.