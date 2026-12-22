# DCIT 201 · Assignment 2 · PHP

**Nana Antwi Gyasi** · Student ID **22492029**  
[Public repository](https://github.com/Savy-Antwi/dcit201-assignment2-php-22492029)

## Running the tests

Use PHP 8.1 or later with the command-line interface and start each command block in the repository root. The commands follow the assignment brief. The programs have not yet been written or run.

## Question 1 · Encapsulation — Student academic record

```sh
cd q1-encapsulation
php index.php
```

### Output

Pending — paste the complete console output after running this test.

### In your README

`private` controls who can access a property. `readonly` controls whether it can be reassigned after initialization. Anyone can read `$studentId` to identify the record, but nobody can replace the ID once it is set. The scores need to change as courses are added, so `$scores` is private. Going through `addScore()` prevents callers from bypassing the course format, score range and duplicate checks.

## Question 2 · Inheritance — Campus shop products

```sh
cd q2-inheritance
php index.php
```

### Output

Pending — paste the complete console output after running this test.

### In your README

`SmartPhone` inherits from `ElectronicItem`, which inherits from `Product`. Because `$name` is protected, methods in `SmartPhone` can read `$this->name`. Only `Product` can access its private `$sku` directly. A smartphone can read that value through `getSku()`.

**Override error** — Pending. Temporarily override `getSku()` in `FoodItem`, run the test, copy the PHP error here and remove the override.

PHP rejects the override because `Product` declares `getSku()` as final. A food item can customize its summary, but it must inherit the original SKU getter.

## Question 3 · Polymorphism — Checkout payment methods

```sh
cd q3-polymorphism
php index.php
```

### Output

Pending — paste the complete console output after running this test.

### In your README

`checkout()` asks the supplied `PaymentMethod` for its name and fee. PHP runs the methods on the actual object. For GHS 200, a mobile money payment adds GHS 2.00 while a card adds GHS 5.00. The calculation in `checkout()` stays the same.

To support a gift voucher, add a class that implements `PaymentMethod`, define its `getName()` and `getFee()`, then pass a voucher object to `checkout()`. The checkout function and existing payment classes need no edits.

## Question 4 · Abstraction — Report exporters

```sh
cd q4-abstraction
php index.php
```

### Output

Pending — include both printed reports, the saved paths and the caught error.

### In your README

`export()` is final so every exporter follows the same order — header, one line per row, then footer. The abstract methods `formatHeader()` and `formatRow()` leave the layout to each exporter. CSV needs commas, while Markdown needs a table header and pipe-separated cells.

- The **interface** `Exportable` tells `saveReport()` which operations it can call to get the report text and file extension.
- The **abstract class** `ReportExporter` holds the title and date and shares the export steps and footer.
- The **trait** `Timestampable` supplies the reusable `stamp()` method. Other classes can use it without inheriting from `ReportExporter`.

## AI use

I used ChatGPT to organize this README, draft the run instructions and explain the object-oriented programming concepts and expected errors. No assignment source code or test output was generated in this step.
