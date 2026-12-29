# DCIT 201 Assignment 2

## Object-Oriented Programming Principles in PHP

**Name:** Mohammed Mubarak Abdul-Nasir

**Student ID:** 22439622

**GitHub Repository:** https://github.com/MrBumbles-Me/dcit201-assignment2-php-22467023

## How to Run the Questions

Run these commands from the main project folder:

### Question 1 - Encapsulation

php q1-encapsulation/index.php

### Question 2 - Inheritance

php q2-inheritance/index.php

### Question 3 - Polymorphism

php q3-polymorphism/index.php

### Question 4 - Abstraction

php q4-abstraction/index.php

## Question 1 - Encapsulation Output

STUDENT ACADEMIC RECORD
Name: Ayman Wumbei
Student ID: 22467023

ADD SCORES
bool(true)
bool(true)

INVALID TESTS
bool(false)
bool(false)
bool(false)

ACADEMIC RESULTS
DCIT 201 Score: 85
Course Count: 2
Average: 81.5
DCIT 201 Grade: A
MATH 123 Grade: B+
Unregistered Course Grade: N/A

ENCAPSULATION TESTS
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access private property StudentRecord::$scores
Readonly student ID protected: Cannot modify readonly property StudentRecord::$studentId

## Question 2 - Inheritance Output

CAMPUS SHOP PRODUCTS

Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2025-12-01
Milo 500g (FD-002) - GHS 85.00 - Expiry Date: 2027-12-01
HP Laptop (EL-001) - GHS 4,500.00 - Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,200.00 - Warranty: 12 months - Storage: 256GB

EXPIRY CHECKS
Jasmine Rice expired: bool(true)
Milo expired: bool(false)

SMARTPHONE DISCOUNT
Samsung Galaxy (SP-001) - GHS 2,880.00 - Warranty: 12 months - Storage: 256GB

INHERITANCE CHECKS
bool(true)
SmartPhone parent class: ElectronicItem

## Question 3 - Polymorphism Output

CHECKOUT PAYMENT METHODS

Amount: GHS 200.00
Payment Method: MTN Mobile Money
Fee: GHS 2.00
Total: GHS 202.00

Amount: GHS 200.00
Payment Method: Card ending in 3456
Fee: GHS 5.00
Total: GHS 205.00

Amount: GHS 200.00
Payment Method: Cash Payment
Fee: GHS 0.00
Total: GHS 200.00

Amount: GHS 200.00
Payment Method: GCB Bank Transfer
Fee: GHS 3.50
Total: GHS 203.50

TOTAL FEES: GHS 10.50

INVALID PHONE NUMBER TEST
Invalid phone number rejected: Phone number must contain 10 digits and start with 0.

## Question 4 - Abstraction Output

CSV REPORT

Name,Course,Score
Ayman,DCIT 201,85
Ama,MATH 123,78
Kwame,DCIT 203,90

Total Records: 3
Generated on 2026-12-28

MARKDOWN REPORT

# Student Report

| Name  | Course   | Score |
| ----- | -------- | ----- |
| Ayman | DCIT 201 | 85    |
| Ama   | MATH 123 | 78    |
| Kwame | DCIT 203 | 90    |

Total Records: 3
Generated on 2026-12-28

SAVING REPORTS
output/student-report.csv
output/student-report.md

ABSTRACT CLASS TEST
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter

## Question 1 - README Questions

**1. What is the difference between private and readonly?**

Private means a property can only be accessed inside its class. Readonly means a property can be read from outside the class but cannot be changed after it has been initialized.

**2. Why is studentId public readonly while scores is private?**

The student ID is public readonly because other parts of the program need to read it, but it should not be changed. The scores array is private so that scores can only be added through the addScore() method, which checks that the values are valid.

## Question 2 - README Questions

**1. Why can SmartPhone access $this->name but not $this->sku?**

SmartPhone can access $this->name because it is protected in the Product class. Protected properties can be accessed by child classes. However, $this->sku is private, so it can only be accessed inside the Product class.

**2. What happens when you try to override getSku() in FoodItem?**

PHP produces an error because getSku() was declared final in the Product class. A final method cannot be overridden by a child class.

## Question 3 - README Questions

**1. How does checkout() produce different results for different payment methods without changing its code?**

The checkout() function accepts any object that implements the PaymentMethod interface. Each payment class has its own way of calculating fees and displaying its name. This allows checkout() to work with different payment methods without changing its code.

**2. What would you add for a Gift Voucher payment method, and what would you leave unchanged?**

I would create a new GiftVoucher class that implements the PaymentMethod interface and define its own payment name and fee. I would leave the checkout() function, the interface, and the existing payment classes unchanged.

## Question 4 - README Questions

**1. Why is export() final while formatHeader() and formatRow() are abstract?**

The export() method is final to prevent child classes from changing the main export process. The formatHeader() and formatRow() methods are abstract because each exporter must provide its own way of formatting the report.

**2. What are the differences between an interface, an abstract class, and a trait?**

An interface defines methods that a class must implement. An abstract class provides shared properties and methods while allowing child classes to complete certain methods. A trait allows methods to be reused in different classes without inheritance.

## AI Usage Statement

I used ChatGPT as an AI tool to help me understand the assignment requirements, and understand some parts of the PHP code, and identify and help correct errors.

I reviewed and tested the code myself to ensure that it works and that I understand how it operates.
