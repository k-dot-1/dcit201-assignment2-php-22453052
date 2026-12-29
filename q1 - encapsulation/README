# DCIT 201 Assignment 2 (PHP)

**Name:** Kelvin Owusu Lawson  
**Student ID:** 22453052  
**Repository:** https://github.com/k-dot-1/dcit201-assignment2-php-22453052

You need PHP 8.1 or newer. To run a question, go into its folder and run `php index.php`.

## Question 1: Encapsulation

```
cd q1-encapsulation
php index.php
```

### Output

```
Student: Kelvin Owusu Lawson (22453052)
Average with no scores: 0

DCIT 201, 85: added
MATH 223, 72.5: added
DCIT 203, 64: added
CBAS 210, 120 (too high): rejected
CBAS 210, -5 (too low): rejected
DCIT 201 again (duplicate): rejected
dcit201 (bad code): rejected

Score for DCIT 201: 85
Course count: 3
Average: 73.83
Grade DCIT 201: A
Grade MATH 223: B
Grade DCIT 203: C
Grade STAT 111 (not added): N/A

Error: Name cannot be empty
Error: Student ID must be exactly 8 digits
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

### In my README

`private` controls **where** a property can be used. A private property can only be read or changed inside its own class.

`readonly` controls **how many times** a property can be set. It is set once, and after that it cannot change.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because it must still change when we add scores, but only through `addScore()`, which checks each score first. If `$scores` was public, someone could put 500 in it directly.

## Question 2: Inheritance

```
cd q2-inheritance
php index.php
```

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00, Expires: 2026-11-01
Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months
Samsung Galaxy A15 (PH-001) - GHS 2,000.00, Warranty: 24 months, Storage: 128GB

FD-001 expired on 2026-12-29? No
FD-002 expired on 2026-12-29? Yes

After 10% discount: Samsung Galaxy A15 (PH-001) - GHS 1,800.00, Warranty: 24 months, Storage: 128GB
New price: GHS 1,800.00
Error: Discount must be from 0 to 100

Is the phone a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### In your README

`$name` is `protected`, so child classes can use it, including `SmartPhone`, which is two levels below `Product`. `$sku` is `private`, so only code written inside `Product` can use it. If `SmartPhone` tried `$this->sku`, PHP would give a warning that the property is undefined. The child can still get the value by calling `getSku()`.

I tried to override `getSku()` by adding this to `FoodItem`:

```php
public function getSku(): string
{
    return "X";
}
```

The error was (folder path shortened):

```
PHP Fatal error:  Cannot override final method Product::getSku() in .../FoodItem.php on line 20
```

This happens because `getSku()` is marked `final` in `Product`. A final method cannot be rewritten by any child class, so every product returns its SKU the same way.

## Question 3: Polymorphism

```
cd q3-polymorphism
php index.php
```

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50

Error: Phone number must be 10 digits starting with 0
```

### In my README

`checkout()` accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()`, and PHP runs the version that belongs to the object it was given. So the code in `checkout()` stays the same but the results are different.

To add a gift voucher, I would create a new class, for example `GiftVoucher implements PaymentMethod`, write `getName()` and `getFee()`, and create an object of it where it is needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

```
cd q4-abstraction
php index.php
```

### Output

```
Student ID,Name,Score
22453052,Kelvin Lawson,85
22000001,Ama Mensah,78
22000002,Kofi Boateng,64
Records: 3
Generated on 2026-12-29

Saved to: output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22453052 | Kelvin Lawson | 85 |
| 22000001 | Ama Mensah | 78 |
| 22000002 | Kofi Boateng | 64 |

Records: 3

Generated on 2026-12-29

Saved to: output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

### In my README

`export()` is `final` because the steps (header, rows, footer) must be the same for every exporter, so a child class cannot change the order. `formatHeader()` and `formatRow()` are `abstract` because CSV and Markdown format these differently, so each child class has to write its own.

- The **interface** `Exportable` says what an exporter must be able to do. `saveReport()` only depends on this.
- The **abstract class** `ReportExporter` holds the shared code and the order of the steps. It cannot be instantiated.
- The **trait** `Timestampable` is a small piece of reusable code (`stamp()`) that any class can use, even if it is not an exporter.

## AI statement

I used an AI tool (Claude by Anthropic). I wrote the PHP code, made the AI run the code and corrected any mistakes .
