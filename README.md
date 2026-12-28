# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

## Student Information
- Name: Ralph Caesar Johnson Jnr.
- Student ID: 22479745
- Course: DCIT 201 - Programming I
- Academic Year: 2026/2027

## Repository
Repository URL: To be added after publishing on GitHub.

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

## AI Tool Usage

Microsoft Copilot was used to assist with understanding the
assignment requirements, setting
up the PHP environment, and troubleshooting errors.
