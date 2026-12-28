# DCIT 201 Assignment 2 – Object-Oriented Programming in PHP

**Name:** Ralph Caesar Johnson Jnr.  
**Student ID:** 22479745  
**Course:** DCIT 201 – Programming I  
**Academic Year:** 2026/2027
**GitHub Repository:** https://github.com/SkiftNope/dcit201-assignment2-php-22479745




## Project Description
This project demonstrates four principles of Object-Oriented
Programming in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

## Question 1: Encapsulation

### Description
This question implements a StudentRecord class that stores
student information and course scores securely.

The class demonstrates encapsulation through private properties,
readonly properties, validation methods, and controlled access
to student information.

### How to Run

Open a terminal in the project directory and enter:

cd q1-encapsulation

C:\xampp\php\php.exe index.php

### Output

------STUDENT ACADEMIC RECORD-----

Student ID: 22578789
Student Name: Kwesi Appiah

----ADDING VALID SCORES----
bool(true)
bool(true)
bool(true)

----TESTING INVALID SCORES-----
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

----ACADEMIC SUMMARY----
Total Courses: 3
Average Score: 76.33
DCIT 201 Grade: A
DCIT 203 Grade: B+
MATH 121 Grade: C+
Missing Course Grade: N/A

----TESTING ENCAPSULATION-----
Empty Name Error: Student name cannot be empty.
Private Scores Error: Cannot access private property StudentRecord::$scores
Readonly ID Error: Cannot modify readonly property StudentRecord::$studentId
Invalid Student ID Error: Student ID must contain exactly 8 digits.

### Difference Between Private and Readonly

The private keyword controls access to a property. A private
property can only be accessed directly within the class where
it is declared.

The readonly keyword prevents a property from being modified
after it has been initialized.

The studentId property is public and readonly because other
parts of the program should be able to view the student's ID,
but they should not be able to change it.

The scores property is private because course scores must
only be accessed or modified through the methods provided
by the StudentRecord class. This prevents unauthorized
modifications and ensures that scores are validated before
being stored.

## Question 2: Inheritance (Campus Shop Products)

### Description

This question demonstrates inheritance in PHP using a campus shop system.

The `Product` class is the parent class. `FoodItem` and `ElectronicItem` inherit from `Product`, while `SmartPhone` inherits from `ElectronicItem`.

The program demonstrates how child classes can reuse properties and methods from their parent classes.

### How to Run

Open the terminal in the project directory and enter:

1. `cd q2-inheritance`
2. `C:\xampp\php\php.exe index.php`

### Program Output

**Product Summaries**

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-10-15

Fresh Milk (FD-002) - GHS 35.00 | Expiry Date: 2027-06-30

HP Laptop (EL-001) - GHS 5000.00 | Warranty: 12 months

Samsung Galaxy A55 (SP-001) - GHS 4500.00 | Warranty: 12 months | Storage: 128 GB

**Expiry Check**

Rice expired? bool(true)

Milk expired? bool(false)

**Discount Test**

Phone before discount: Samsung Galaxy A55 (SP-001) - GHS 4500.00 | Warranty: 12 months | Storage: 128 GB

Phone after 10% discount: Samsung Galaxy A55 (SP-001) - GHS 4050.00 | Warranty: 12 months | Storage: 128 GB

**Inheritance Test**

Is SmartPhone a Product? bool(true)

Is SmartPhone an ElectronicItem? bool(true)

Direct parent of SmartPhone: ElectronicItem

### Why SmartPhone Can Access $this->name but Not $this->sku

The `SmartPhone` class can access `$this->name` because the property is declared `protected` in the `Product` class.

Protected properties are accessible within the class where they are declared and its subclasses.

However, `$this->sku` is declared `private` in `Product`.

Private properties can only be accessed directly within the class where they are declared. Therefore, `SmartPhone` cannot directly access `$this->sku`.

Instead, it can retrieve the SKU using the inherited public method `getSku()`.

### Attempting to Override getSku()

To test the `final` keyword, I temporarily added a `getSku()` method to the `FoodItem` class.

When I ran the program, PHP displayed the following error:

**PHP Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 32**

### Explanation of the Error

The error occurred because `getSku()` was declared as a `final` method in the `Product` class.

In PHP, a final method cannot be overridden by a child class.

This ensures that subclasses cannot replace the original implementation of `getSku()`.

After recording the error, I removed the temporary method to restore the working program.

## Question 3: Polymorphism (Checkout Payment Methods)

### Description

This question demonstrates polymorphism in PHP using an online checkout system.

The program supports four payment methods: Mobile Money, Card Payment, Cash Payment and Bank Transfer.

All four payment classes implement the `PaymentMethod` interface. Each class provides its own implementation of the `getName()` and `getFee()` methods.

The `checkout()` function accepts any payment object that implements the interface and processes the payment without checking its specific class.

### How to Run

Open the terminal in the project directory and enter:

`cd q3-polymorphism`
`C:\xampp\php\php.exe index.php`

### Program Output

**Mobile Money Payment**

Payment Method: MTN Mobile Money

Amount: GHS 200.00

Fee: GHS 2.00

Total: GHS 202.00

**Card Payment**

Payment Method: Card Payment ending in 3456

Amount: GHS 200.00

Fee: GHS 5.00

Total: GHS 205.00

**Cash Payment**

Payment Method: Cash Payment

Amount: GHS 200.00

Fee: GHS 0.00

Total: GHS 200.00

**Bank Transfer**

Payment Method: GCB Bank Transfer

Amount: GHS 200.00

Fee: GHS 3.50

Total: GHS 203.50

**Total Fees**

Total Fees: GHS 10.50

**Invalid Mobile Money Number Test**

Testing invalid mobile money number:

Error: Invalid phone number

### How checkout() Gives Different Results for Each Object

The `checkout()` function gives different results because of polymorphism.

All four payment classes implement the `PaymentMethod` interface, but each class has its own implementation of `getName()` and `getFee()`.

When an object is passed to `checkout()`, PHP automatically calls the methods belonging to that particular object.

This allows one function to handle different payment methods without changing its code.

### Supporting a New Payment Type

To support a new payment type such as a gift voucher, I would need to create a new `GiftVoucher` class that implements the `PaymentMethod` interface.

The new class would define its own `getName()` and `getFee()` methods.

I would not need to change the existing `checkout()` function because it already accepts any object that implements the `PaymentMethod` interface.

## Question 4: Abstraction (Report Exporters)

### Description

This question demonstrates abstraction in PHP using a report exporting system.

The program exports student lab scores into two different formats: CSV and Markdown.

An interface called `Exportable` defines the methods that every exporter must implement. An abstract class called `ReportExporter` provides the common export process, while the `CsvExporter` and `MarkdownExporter` classes provide their own formatting.

A `Timestampable` trait is also used to add the report generation date.

### How to Run

Open the terminal in the project directory and enter:

`cd q4-abstraction`
`C:\xampp\php\php.exe index.php`

### Program Output

**CSV Report**

Name,Student ID,Course,Score
Ama,22479211,DCIT 201,85
Kojo,22479481,DCIT 201,72
Esi,22476789,DCIT 201,90

Total Records: 3
Generated on 2026-12-28

**Markdown Report**

# Student Lab Scores

| Name | Student ID | Course | Score |
| --- | --- | --- | --- |
| Ama | 22479211 | DCIT 201 | 85 |
| Kojo | 22479481 | DCIT 201 | 72 |
| Esi | 22476789 | DCIT 201 | 90 |

Total Records: 3
Generated on 2026-12-28

**Saved Files**

CSV File: output/student_scores.csv
Markdown File: output/student_scores.md

**Abstract Class Test**

Cannot instantiate ReportExporter because it is an abstract class.

### Why export() Is Final While formatHeader() and formatRow() Are Abstract

The `export()` method is final because the main export process should remain the same for every exporter. It handles the header, rows and footer, so child classes should not change this process.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting. For example, the CSV exporter separates values with commas, while the Markdown exporter creates a table.

### Roles of the Interface, Abstract Class and Trait

The `Exportable` interface defines the methods that every exporter must have. It ensures that all exporters provide an `export()` method and a `getFileExtension()` method.

The `ReportExporter` abstract class provides the common functionality shared by the exporters. It contains the title, date, footer method and final export process. It also requires child classes to implement their own header and row formatting methods.

The `Timestampable` trait provides the reusable `stamp()` method, which adds the generation date to the report.

Together, these three features help organise the code, encourage reuse and allow different report formats to follow the same export process.

## AI Tool Usage

Microsoft Copilot was used to assist with understanding the
assignment requirements, setting
up the PHP environment, and troubleshooting errors.
ChatGPT was used to explain object-oriented programming concepts, provide code examples, assist with debugging and help document the project in the README file.