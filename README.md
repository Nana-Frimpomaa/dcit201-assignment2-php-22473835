# DCIT 201: Programming I, Assignment 2
## Object-Oriented Programming Principles in PHP

- **Name:** Nana Efua Frimpomaa
- **Student ID:** 22473835
- **Repository:** https://github.com/Nana-Frimpomaa/dcit201-assignment2-php-22473835

| Folder | Principle | What it models |
|---|---|---|
| `q1-encapsulation` | Encapsulation | Student academic record |
| `q2-inheritance` | Inheritance | Campus shop products |
| `q3-polymorphism` | Polymorphism | Checkout payment methods |
| `q4-abstraction` | Abstraction | Report exporters (CSV and Markdown) |

## How to run

You need PHP 8.1 or newer, because the code uses enums, readonly properties and constructor property promotion. It was tested with PHP 8.4. Every file starts with `declare(strict_types=1);`, and each question runs on its own from the command line:

```bash
cd q1-encapsulation
php index.php

cd ../q2-inheritance
php index.php

cd ../q3-polymorphism
php index.php

cd ../q4-abstraction
php index.php
```

Question 4 also writes `output/lab-scores.csv` and `output/lab-scores.md` inside `q4-abstraction`. Both files are committed.

---

## Question 1: Encapsulation (Student Academic Record)

### Output

```
Created record for Ama Mensah (10943567)
(the extra spaces around the name were trimmed)

--- Adding valid scores ---
DCIT 201 with 82                                accepted
DCIT 203 with 76.5                              accepted
MATH 223 with 68                                accepted
UGRC 110 with 41                                accepted
STAT 111 with 100 (top of the range)            accepted

--- Scores that should be rejected ---
DCIT 205 with 105 (above 100)                   rejected
DCIT 205 with -5 (below 0)                      rejected
DCIT 201 again (duplicate course)               rejected
dcit 205 (lower case letters)                   rejected
DCIT205 (no space)                              rejected
DCT 205 (only 3 letters)                        rejected
DCIT 2050 (4 digits)                            rejected

--- Scores, average and grades ---
Courses recorded: 5
Score for DCIT 203: 76.5
Score for DCIT 999: NULL (not added)
Average: 73.5
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C+
Grade for UGRC 110: F
Grade for STAT 111: A
Grade for DCIT 999: N/A
Average for Kofi Boateng with no scores: 0

--- Grade boundaries ---
80=A, 79=B+, 75=B+, 74=B, 70=B, 69=C+, 65=C+, 64=C, 60=C, 59=D+, 55=D+, 54=D, 50=D, 49=E, 45=E, 44=F, 0=F

--- Things that should fail ---
Empty name: Name cannot be empty.
Name is still: Ama Mensah
Bad student ID: Student ID must be exactly 8 digits, got '2247383'.
Reading $scores: Cannot access private property StudentRecord::$scores
Writing $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
Student ID is still: 10943567
```

Average check: (82 + 76.5 + 68 + 41 + 100) / 5 = 367.5 / 5 = 73.5.

### Difference between `private` and `readonly`

They control two different things:

- **`private`** controls **who can see the property**. A private property can only be read or written by code inside the class itself. Code outside the class, and even subclasses, cannot touch it at all. Trying to read `$record->scores` from `index.php` gives `Cannot access private property StudentRecord::$scores`.
- **`readonly`** controls **how many times the property can be written**. It can be set exactly once, from inside the class, normally in the constructor. After that, nobody can change it, not even the class's own methods. Reading it is controlled by its visibility, so a `public readonly` property can be read by anyone but never changed. Trying `$record->studentId = '99999999'` gives `Cannot modify readonly property StudentRecord::$studentId`.

In short, `private` means "only I can see it" and `readonly` means "nobody can change it after it is set".

### Why `$studentId` is public readonly but `$scores` is private

- **`$studentId` is `public readonly`.** Other code genuinely needs to read a student's ID: to display it, search for it or link records together. Hiding it would only force us to write a getter that does nothing extra. What must never happen is the ID changing, because the record would then belong to a different student. `readonly` guarantees that, and the constructor checks the 8-digit format once before it is stored. So it is safe to make it public.
- **`$scores` is `private`.** The scores must change over time as courses are added, so `readonly` would not work. However, every change has to be checked: the course code format, the 0 to 100 range, and no duplicate courses. If `$scores` were public, any code could write `$record->scores['DCIT 201'] = 150;` and skip every rule. Making it private forces all changes through `addScore()`, which enforces the rules. Reading also goes through `getScore()`, `getAverage()` and `getGrade()`, so the array itself is never handed out to be changed.

---

## Question 2: Inheritance (Campus Shop Products)

### Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-12-20
Electric Kettle (EL-001) - GHS 250.00 | Warranty: 6 months
Galaxy A15 (EL-002) - GHS 2400.00 | Warranty: 12 months | Storage: 128GB

--- Expiry check (today is 2026-12-28) ---
FD-001 expired? no (expiry 2027-06-30)
FD-002 expired? yes (expiry 2026-12-20)
FD-002 expired on its expiry day 2026-12-20? no

--- Discount on the phone ---
Before: Galaxy A15 (EL-002) - GHS 2400.00 | Warranty: 12 months | Storage: 128GB
After 15% off: Galaxy A15 (EL-002) - GHS 2040.00 | Warranty: 12 months | Storage: 128GB

--- Is a SmartPhone a Product? ---
$phone instanceof SmartPhone: true
$phone instanceof ElectronicItem: true
$phone instanceof Product: true
$rice instanceof ElectronicItem: false
get_parent_class($phone): ElectronicItem
get_parent_class('ElectronicItem'): Product
Full chain: SmartPhone -> ElectronicItem -> Product

--- Things that should fail ---
Discount of 120%: Discount must be between 0 and 100 percent.
Bad expiry date: Date must be a real date in Y-m-d format, got '28/12/2026'.
Reading ->sku from outside: Cannot access private property Product::$sku
Reading it through getSku() instead: EL-002
```

The discount check: 2400.00 × (1 − 15/100) = 2040.00. `applyDiscount()` is written once in `Product` and marked `final`, so `SmartPhone` inherits it unchanged.

### Class hierarchy

```
                 Product
          (name, price, sku)
            /            \
      FoodItem        ElectronicItem
   (expiryDate)      (warrantyMonths)
                            |
                       SmartPhone
                       (storageGb)
```

### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is declared `protected` in `Product`. A protected property can be used by the class itself **and by every class that extends it**, at any depth. `SmartPhone` extends `ElectronicItem`, which extends `Product`, so `$this->name` works inside `SmartPhone`.

`$sku` is declared `private` in `Product`. A private property belongs only to the class that declared it, and subclasses cannot see it at all. The object still holds an SKU (Product's own methods such as `getSku()` and `getSummary()` use it), but code written in `SmartPhone` cannot reach it. To check this, I added a method to a class extending `SmartPhone` that reads both properties:

```php
echo 'name: ' . $this->name . PHP_EOL;
echo 'sku: ' . var_export($this->sku, true) . PHP_EOL;
```

The output was:

```
name: Galaxy A15

Warning: Undefined property: TestPhone::$sku in try_sku.php on line 9
sku: NULL
```

From inside the subclass, PHP acts as if `$sku` does not exist. Subclasses must use the public method `getSku()` instead. This keeps the SKU under `Product`'s control.

### Trying to override `getSku()` in `FoodItem`

I added this method to `FoodItem`:

```php
public function getSku(): string
{
    return 'FOOD-' . parent::getSku();
}
```

Running `php index.php` gave:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 43
```

**Explanation.** In `Product`, `getSku()` is declared `final public function`. The `final` keyword means no subclass may override the method. PHP checks this when the class is loaded, so the program stops with a fatal error before any of it runs. This is deliberate: the SKU is the shop's stock code, and every product must report it the same way, so no subclass can change or fake it. I removed the method again so the project runs.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output

```
--- checkout() for GHS 200 ---
Amount: GHS 200.00 | Method: Mobile Money (MTN, 024****567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4242 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Other networks ---
Amount: GHS 50.00 | Method: Mobile Money (Telecel, 020****233) | Fee: GHS 0.50 | Total: GHS 50.50
Amount: GHS 50.00 | Method: Mobile Money (AirtelTigo, 057****567) | Fee: GHS 0.50 | Total: GHS 50.50
Network::tryFrom('Vodafone'): NULL

--- Things that should fail ---
Rejected: Mobile money number must be 10 digits starting with 0, got '12345'.
Rejected: Mobile money number must be 10 digits starting with 0, got '1241234567'.
Rejected: Mobile money number must be 10 digits starting with 0, got '02412345ab'.
Rejected: Card number must be 12 to 19 digits.
```

The fees for GHS 200: Mobile Money 1% = 2.00, Card 2.5% = 5.00, Cash = 0.00 and Bank Transfer flat = 3.50, for a total of GHS 10.50.

### How `checkout()` gives a different result for each object

`checkout()` only knows that it receives a `PaymentMethod`, the interface. The interface promises that whatever object arrives has `getName()` and `getFee()`. Inside, `checkout()` simply calls `$method->getFee($amount)` and `$method->getName()`.

Which code actually runs is decided **at run time by the object itself**, not by `checkout()`. When the object is a `CardPayment`, PHP runs `CardPayment::getFee()` (2.5%). When it is a `BankTransfer`, PHP runs `BankTransfer::getFee()` (a flat 3.50), and so on. That is polymorphism: one call, many forms. Each class carries its own behaviour, so `checkout()` never needs `if`, `switch` or `instanceof` to work out what it was given.

### Adding a new payment type such as a gift voucher

**What I would add:** one new class, for example:

```php
class GiftVoucher implements PaymentMethod
{
    public function __construct(private string $code) {}

    public function getName(): string
    {
        return "Gift Voucher ({$this->code})";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
```

Then I would create `new GiftVoucher('XMAS-2026')` wherever payment methods are set up.

**What I would not need to change:** `checkout()`, the `PaymentMethod` interface, and the four existing payment classes. None of them would need a single edited line. `checkout()` already accepts any `PaymentMethod`, so it works with the voucher automatically. The code is open for extension but closed for modification.

---

## Question 4: Abstraction (Report Exporters)

### Output

```
=== CsvExporter (.csv) ===
Student ID,Name,Lab 1,Lab 2,Total
10943567,Ama Mensah,18,17,35
10987654,Kofi Boateng,15,19,34
10912345,"Adjoa Asante, Jr.",20,16,36
10956789,Yaw Darko,12,14,26
Records: 4 | Generated on 2026-12-28
Saved to: output/lab-scores.csv

=== MarkdownExporter (.md) ===
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- | --- |
| 10943567 | Ama Mensah | 18 | 17 | 35 |
| 10987654 | Kofi Boateng | 15 | 19 | 34 |
| 10912345 | Adjoa Asante, Jr. | 20 | 16 | 36 |
| 10956789 | Yaw Darko | 12 | 14 | 26 |

_Records: 4 | Generated on 2026-12-28_
Saved to: output/lab-scores.md

=== Checks ===
CsvExporter is Exportable: true, uses Timestampable: true
MarkdownExporter is Exportable: true, uses Timestampable: true
Stamp on its own: Generated on 2026-12-28

=== Things that should fail ===
new ReportExporter(): Cannot instantiate abstract class ReportExporter
```

The two saved files are committed in [`q4-abstraction/output/`](q4-abstraction/output/). The comma in "Adjoa Asante, Jr." is put in quotes in the CSV, so a spreadsheet keeps it as one cell.

### Why `export()` is final while `formatHeader()` and `formatRow()` are abstract

`export()` holds the **steps that are the same for every format**: build the header from the keys of the first row, add one line per row, then add the footer. If a subclass could override `export()`, it could skip the footer, change the order or forget the header, and reports would no longer be consistent. Making it `final` locks the steps in place. This pattern is called the *Template Method*.

`formatHeader()` and `formatRow()` are the **parts that differ** between formats. CSV joins values with commas; Markdown writes a title heading and `| ... |` table lines. `ReportExporter` cannot know how a future format should look, so it declares them `abstract`: no body, and every concrete exporter *must* provide them. That is also why `ReportExporter` itself cannot be created (`Cannot instantiate abstract class ReportExporter`), because it is unfinished on its own. `formatFooter()` sits in between: it has a sensible default, which `MarkdownExporter` extends to add a blank line and italics.

### Roles of the interface, the abstract class and the trait

| | `Exportable` (interface) | `ReportExporter` (abstract class) | `Timestampable` (trait) |
|---|---|---|---|
| **What it is** | A contract: *what* an exporter can do | A partly-built exporter: *how* exporting works, with gaps | A reusable piece of code that is copied into classes |
| **Contains** | Only method signatures: `export()`, `getFileExtension()` | Properties (`$title`, `$date`), a constructor, the `final export()`, the default `formatFooter()` and abstract methods | One finished method, `stamp()` |
| **Relationship** | "can do" (`CsvExporter` *can be exported*) | "is a" (`CsvExporter` *is a* `ReportExporter`) | "has" (the exporter *has* the stamp ability) |
| **Who depends on it** | `saveReport(Exportable $e, ...)` only needs the contract | `CsvExporter` and `MarkdownExporter` extend it | `ReportExporter` uses it with `use Timestampable;` |
| **How many per class** | A class can implement many interfaces | A class can extend only one class | A class can use many traits |

Because `saveReport()` asks only for `Exportable`, it would accept *any* exporter, including one that doesn't extend `ReportExporter` at all. The abstract class removes repeated code between CSV and Markdown. The trait adds timestamping without taking up the single parent-class slot, so any unrelated class could reuse it too.

---

## Use of AI tools

