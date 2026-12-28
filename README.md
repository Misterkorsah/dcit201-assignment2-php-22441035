# DCIT 201 Assignment 2 – PHP OOP

**Name:** Emmanuel Arku Korsah  
**Student ID:** 22441035  
**Course:** DCIT 201 – Programming I  
**University:** University of Ghana

## GitHub Repository

https://github.com/Misterkorsah/dcit201-assignment2-php-22441035

## Requirements

- PHP 8.4 or later
- PHP CLI

## How to Run

Open PowerShell in the relevant question folder and run:

    C:\xampp\php\php.exe index.php

## Question 1: Encapsulation

Implemented a StudentRecord class with private student scores, validated student details, score management, average calculation and grade determination.

The tests demonstrate valid and invalid scores, private property protection and the readonly student ID.

## Question 2: Inheritance

Implemented a Product parent class and the FoodItem, ElectronicItem and SmartPhone subclasses.

The tests demonstrate inheritance, method overriding, expiry checking, discounts and final methods.

## Question 3: Polymorphism

Implemented a PaymentMethod interface with MobileMoney, CardPayment, CashPayment and BankTransfer classes.

The checkout function accepts different payment methods through the same interface and calculates their respective fees.

Total fees for the test transactions: GHS 10.50.

## Question 4: Abstraction

Implemented an Exportable interface, Timestampable trait and abstract ReportExporter class.

Created CsvExporter and MarkdownExporter classes.

The program generates CSV and Markdown reports and saves them in the output folder.

## Testing

All four question programs were executed successfully using the PHP command-line interpreter.

### Question 1
- Tested valid and invalid scores.
- Tested average and grade calculations.
- Tested private property protection.
- Tested readonly student ID.

### Question 2
- Tested product inheritance.
- Tested expiry dates.
- Tested product discounts.
- Tested final method restrictions.

### Question 3
- Tested Mobile Money, Card, Cash and Bank Transfer.
- Tested payment fee calculations.
- Tested invalid phone number rejection.
- Total fees: GHS 10.50.

### Question 4
- Tested CSV report generation.
- Tested Markdown report generation.
- Tested saving report files.
- Tested abstract class restrictions.

## AI Tool Disclosure

I used ChatGPT to explain object-oriented programming concepts and help clarify PHP errors encountered during development and testing.