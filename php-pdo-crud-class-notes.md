# PHP PDO CRUD -- Complete Teaching Notes

**Class topic:** Performing CRUD Operations using PHP PDO and MySQL\
**Reference:** https://academy.webotapp.com/php-pdo-crud\
**Teaching approach:** Explain → Write code → Execute → Observe database
→ Explain again.

These are teacher-facing classroom notes. Use them to explain each
concept, paste the code with the student, run it, and inspect the
database together.

> **Scope:** Follow the reference tutorial's core approach: PDO
> connection, prepared statements, `execute()`, `fetch()`, `fetchAll()`,
> `rowCount()`, `lastInsertId()`, transactions, and security practices.
> The examples below use a student-management table so the logic is easy
> to demonstrate.

------------------------------------------------------------------------

## 1. Class overview

CRUD stands for:

  Letter   Operation   SQL command   Meaning
  -------- ----------- ------------- ---------------------------
  C        Create      `INSERT`      Add a new record
  R        Read        `SELECT`      Retrieve records
  U        Update      `UPDATE`      Modify an existing record
  D        Delete      `DELETE`      Remove a record

### Learning objectives

By the end of the class, the student should understand:

1.  What CRUD means and why applications need it.
2.  What PDO is and how PHP connects to MySQL.
3.  How prepared statements work.
4.  How to insert data into a database.
5.  How to retrieve one or multiple records.
6.  How to update an existing record.
7.  How to delete a record.
8.  Why database security matters.

### Suggested class duration

  Topic                                  Time
  ----------------------------- -------------
  CRUD introduction                    10 min
  PDO and database connection          20 min
  Create / INSERT                      20 min
  Read / SELECT                        25 min
  Update                               15 min
  Delete                               15 min
  Revision and questions               15 min
  **Total**                       **2 hours**

------------------------------------------------------------------------

## 2. Start by explaining CRUD

**What to tell the student:**

"Imagine we are building a student management system. We have a database
where student information is stored. Sometimes we need to add a new
student, sometimes we need to see all students, sometimes we need to
correct their information, and sometimes we need to remove a student."

These four actions are called CRUD.

  Real-life action            CRUD     SQL command
  --------------------------- -------- -------------
  Register a student          Create   INSERT
  View student details        Read     SELECT
  Change a student's course   Update   UPDATE
  Remove a student            Delete   DELETE

**Ask the student:**

-   If a student changes their email address, which CRUD operation will
    we use?\
    **Expected answer:** Update.
-   If a new student joins the academy, which operation will we use?\
    **Expected answer:** Create.

Make sure the student understands this before writing code.

------------------------------------------------------------------------

## 3. Understand the tools: PHP, MySQL and PDO

Explain how the different technologies communicate:

``` text
User / Browser
      |
      v
     PHP
      |
      v
     PDO
      |
      v
    MySQL
```

-   **PHP:** Processes the request and executes application logic.
-   **PDO:** PHP's database access interface. It provides a consistent
    way to communicate with supported databases.
-   **MySQL:** Stores the actual student records.

### What is PDO?

PDO stands for **PHP Data Objects**.

It is a PHP extension that allows PHP to communicate with databases.

Explain it like this:

"PHP needs a way to communicate with MySQL. PDO acts as the bridge
between PHP and the database."

Why use PDO?

-   It supports prepared statements.
-   It supports named placeholders such as `:name` and `:email`.
-   It supports exception-based error handling.
-   It can work with multiple database systems.

### What is a prepared statement?

A prepared statement lets us write an SQL query separately from the
actual data.

``` php
$sql = "INSERT INTO students (name, email)
        VALUES (:name, :email)";
```

Here:

-   `:name` is a placeholder.
-   `:email` is another placeholder.
-   Actual values are supplied separately.

**Teaching point:** We should not directly combine user input with SQL
queries. Prepared statements separate the SQL command from the data,
helping prevent SQL injection.

------------------------------------------------------------------------

## 4. Practical setup -- Create the database

**Tell the student:**

"Before PHP can insert or retrieve student information, we need a
database and a table where that information will be stored."

### Step 1: Open phpMyAdmin

1.  Start Apache and MySQL in XAMPP.
2.  Open `http://localhost/phpmyadmin`.
3.  Create a database named `academy_app`.
4.  Open the SQL tab.
5.  Run the following SQL.

``` sql
CREATE DATABASE academy_app;
USE academy_app;
```

If you already created the database through phpMyAdmin, you do not need
to run the `CREATE DATABASE` statement again.

### Step 2: Create the students table

``` sql
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    course VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL
);
```

Explain every column:

  Column         Explanation
  -------------- ----------------------------------
  `id`           Unique ID for every student
  `name`         Student's full name
  `email`        Student's email
  `course`       Course enrolled in
  `created_at`   When the record was created
  `updated_at`   When the record was last updated

**Important concepts:**

-   `INT`: Stores integer values.
-   `AUTO_INCREMENT`: Automatically generates the next ID.
-   `PRIMARY KEY`: Uniquely identifies each record.
-   `VARCHAR`: Stores text with a specified maximum length.
-   `NOT NULL`: Makes a value compulsory.
-   `TIMESTAMP`: Stores date and time information.

Ask:

"Why do we need an ID if every student already has a name?"

**Expected answer:** Names are not necessarily unique. An ID gives each
student a unique identity in the database.

### Step 3: Create the project folder

Inside XAMPP's `htdocs` folder, create:

``` text
php-pdo-crud/
│
├── db.php
├── create.php
├── read.php
├── update.php
└── delete.php
```

We will use these five files throughout the class.

------------------------------------------------------------------------

## 5. Step 1 -- Establishing a PDO database connection

**File: `db.php`**

Before performing CRUD operations, we need to establish a database
connection.

Explain:

"We don't want to write database connection code repeatedly in every
file. So we create one separate file called `db.php`. Whenever another
file needs the database, we include this file."

### Code -- `db.php`

``` php
<?php

// Database configuration
$host = 'localhost';
$db = 'academy_app';
$user = 'root';
$password = '';
$charset = 'utf8mb4';

// Data Source Name (DSN)
$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

// PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Establish connection
try {

    $pdo = new PDO($dsn, $user, $password, $options);

    echo "Database connected successfully!";

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    die("Database connection failed. Please try again later.");

}

?>
```

These credentials are for a typical local XAMPP installation. Change
them if your MySQL setup uses different credentials.

### Explain the code line by line

#### 1. Database configuration

``` php
$host = 'localhost';
$db = 'academy_app';
$user = 'root';
$password = '';
$charset = 'utf8mb4';
```

-   `$host`: Where the database server is running.
-   `$db`: Database name.
-   `$user`: MySQL username.
-   `$password`: MySQL password.
-   `$charset`: Character encoding.

#### 2. What is DSN?

``` php
$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
```

DSN means **Data Source Name**. It tells PDO which database driver to
use and where the database is located.

-   `mysql`: Database driver.
-   `host`: Database server.
-   `dbname`: Database name.
-   `charset`: Character encoding.

#### 3. What are PDO options?

``` php
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
```

  -----------------------------------------------------------------------
  Option                              Purpose
  ----------------------------------- -----------------------------------
  `ERRMODE_EXCEPTION`                 Throws an exception when a database
                                      error occurs

  `FETCH_ASSOC`                       Returns database records as
                                      associative arrays

  `EMULATE_PREPARES => false`         Disables emulated prepared
                                      statements
  -----------------------------------------------------------------------

Spend time on `FETCH_ASSOC`.

Instead of accessing data through numeric indexes:

``` php
$student[0];
$student[1];
```

We can access it using column names:

``` php
$student['name'];
$student['email'];
```

This makes the code easier to understand.

#### 4. What is try-catch?

``` php
try {

    $pdo = new PDO($dsn, $user, $password, $options);

} catch (PDOException $e) {

    die("Database connection failed.");

}
```

-   `try`: Executes code that might produce an error.
-   `catch`: Handles the error if an exception occurs.
-   `PDOException`: The exception type related to PDO operations.
-   `die()`: Stops PHP execution.

#### 5. What is `$pdo`?

``` php
$pdo = new PDO($dsn, $user, $password, $options);
```

This creates the PDO connection object. We will use `$pdo` whenever we
need to communicate with the database.

### Test the connection

Open:

`http://localhost/php-pdo-crud/db.php`

Expected output:

``` text
Database connected successfully!
```

Ask:

"What happens if we change the database name to something that doesn't
exist?"

**Expected answer:** The connection will fail, and the catch block will
handle the exception.

------------------------------------------------------------------------

## 6. Step 2 -- CREATE operation (INSERT)

**Objective:** Insert a new student into the database.

Explain:

"Create means adding a new record to the database. In SQL, we use the
INSERT command."

### Understand the SQL first

``` sql
INSERT INTO students (name, email, course)
VALUES ('Rahul Sharma', 'rahul@example.com', 'Full Stack');
```

-   `INSERT INTO`: Tells MySQL that we want to insert data.
-   `students`: Table name.
-   `(name, email, course)`: Columns where data will be inserted.
-   `VALUES`: The actual values.

Now explain:

"We know how INSERT works in SQL. Now let's execute the same query using
PHP PDO."

### Code -- `create.php`

``` php
<?php

require_once 'db.php';

// Student information
$name = 'Rahul Sharma';
$email = 'rahul@example.com';
$course = 'Full Stack Web Development';

// SQL query
$sql = "INSERT INTO students (name, email, course, created_at)
        VALUES (:name, :email, :course, NOW())";

try {

    // Prepare the SQL query
    $stmt = $pdo->prepare($sql);

    // Execute the query with actual values
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':course' => $course
    ]);

    // Get inserted student ID
    $studentId = $pdo->lastInsertId();

    echo "Student enrolled successfully with ID: " . $studentId;

} catch (PDOException $e) {

    echo "Error inserting record: " . $e->getMessage();

}

?>
```

### Explain each part

#### 1. Include the database connection

``` php
require_once 'db.php';
```

We are including the database connection file. `require_once` ensures
that the file is included only once.

#### 2. Create variables

``` php
$name = 'Rahul Sharma';
$email = 'rahul@example.com';
$course = 'Full Stack Web Development';
```

These variables contain the student information we want to insert.

#### 3. Write the SQL query

``` php
$sql = "INSERT INTO students (name, email, course, created_at)
        VALUES (:name, :email, :course, NOW())";
```

-   `:name` is a placeholder.
-   `:email` is a placeholder.
-   `:course` is a placeholder.
-   `NOW()` is a MySQL function that returns the current date and time.

Ask: "Why are we using placeholders instead of directly putting PHP
variables inside the SQL query?"

**Expected answer:** To separate SQL logic from data and protect against
SQL injection.

#### 4. Prepare the query

``` php
$stmt = $pdo->prepare($sql);
```

`prepare()` prepares the SQL query for execution.

-   `$pdo` is our database connection.
-   `prepare()` is the PDO method.
-   `$sql` contains the SQL query.
-   `$stmt` stores the prepared statement object.

#### 5. Execute the query

``` php
$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':course' => $course
]);
```

This provides the actual values for the placeholders.

  Placeholder   PHP variable
  ------------- --------------
  `:name`       `$name`
  `:email`      `$email`
  `:course`     `$course`

The `execute()` method executes the prepared statement.

#### 6. Get the inserted ID

``` php
$studentId = $pdo->lastInsertId();
```

MySQL automatically generates an ID because we defined the ID column as
`AUTO_INCREMENT`.

`lastInsertId()` retrieves the ID of the newly inserted record.

### Run the code

Open:

`http://localhost/php-pdo-crud/create.php`

Expected output:

``` text
Student enrolled successfully with ID: 1
```

Now open phpMyAdmin and check the `students` table. The student record
should appear.

Example result:

    id name           email               course
  ---- -------------- ------------------- ----------------------------
     1 Rahul Sharma   rahul@example.com   Full Stack Web Development

### Alternative: bindParam()

The tutorial also demonstrates binding values with `bindParam()`.

``` php
$sql = "INSERT INTO students
        (name, email, course)
        VALUES (:name, :email, :course)";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':name', $name, PDO::PARAM_STR);
$stmt->bindParam(':email', $email, PDO::PARAM_STR);
$stmt->bindParam(':course', $course, PDO::PARAM_STR);

$name = 'Priya Das';
$email = 'priya@example.com';
$course = 'AI & Python Bootcamp';

$stmt->execute();
```

Explain:

`bindParam()` binds a parameter to a PHP variable by reference. Its
value is read when `execute()` runs.

**Important distinction:**

-   `execute([...])`: Passes values directly when executing.
-   `bindParam()`: Binds a variable by reference.
-   `bindValue()`: Binds the value immediately.

For this practical, use `execute()` with an array first. It is easier to
understand.

------------------------------------------------------------------------

## 7. Step 3 -- READ operation (SELECT)

**Objective:** Retrieve student information from the database.

Explain:

"Until now, we inserted information into the database. But how do we see
the information that we have stored? We use SELECT."

There are two important ways to retrieve data:

1.  `fetch()` -- Retrieve the next single record.
2.  `fetchAll()` -- Retrieve all remaining records.

### Part A: Fetching a single record

First, understand the SQL:

``` sql
SELECT * FROM students WHERE id = 1;
```

-   `SELECT`: Retrieve data.
-   `*`: Select all columns.
-   `FROM students`: From the students table.
-   `WHERE id = 1`: Only retrieve the record whose ID is 1.

### Code -- `read.php` (single student)

``` php
<?php

require_once 'db.php';

$id = 1;

// SQL query
$sql = "SELECT id, name, email, course, created_at
        FROM students
        WHERE id = :id
        LIMIT 1";

try {

    // Prepare query
    $stmt = $pdo->prepare($sql);

    // Execute query
    $stmt->execute([':id' => $id]);

    // Fetch single record
    $student = $stmt->fetch();

    if ($student) {

        echo "Found Student: "
            . htmlspecialchars($student['name'])
            . " ("
            . htmlspecialchars($student['email'])
            . ")";

    } else {

        echo "No student found with ID {$id}.";

    }

} catch (PDOException $e) {

    error_log("Query error: " . $e->getMessage());
    echo "Unable to retrieve student information.";

}

?>
```

### Explain the important lines

#### 1. Why use WHERE?

``` sql
WHERE id = :id
```

We are searching for a particular student using their unique ID.

#### 2. What does LIMIT 1 do?

``` sql
LIMIT 1
```

It limits the result to a maximum of one record.

#### 3. What is fetch()?

``` php
$student = $stmt->fetch();
```

`fetch()` retrieves the next row from the query result.

Because we configured:

``` php
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
```

We can access the retrieved data using column names:

``` php
$student['name'];
$student['email'];
$student['course'];
```

#### 4. What is htmlspecialchars()?

``` php
htmlspecialchars($student['name']);
```

When displaying user-submitted information inside HTML, we should escape
special HTML characters. This helps prevent Cross-Site Scripting (XSS).

#### 5. Why use if-else?

``` php
if ($student) {
    // Student found
} else {
    // Student not found
}
```

Sometimes the requested ID does not exist. We need to handle both
situations.

### Test it

Open:

`http://localhost/php-pdo-crud/read.php`

Expected output:

``` text
Found Student: Rahul Sharma (rahul@example.com)
```

Now change:

``` php
$id = 1;
```

to:

``` php
$id = 100;
```

Expected output:

``` text
No student found with ID 100.
```

This is a good demonstration of conditional logic.

### Part B: Fetching multiple records

Ask:

"What if we want to display every student instead of searching for just
one student?"

For this, we use `fetchAll()`.

### Code -- `read.php` (multiple students)

Replace the previous code with:

``` php
<?php

require_once 'db.php';

$sql = "SELECT id, name, email, course
        FROM students
        ORDER BY created_at DESC";

try {

    // Execute query
    $stmt = $pdo->query($sql);

    // Fetch all records
    $students = $stmt->fetchAll();

    foreach ($students as $student) {

        echo "<li>"
            . htmlspecialchars($student['name'])
            . " — "
            . htmlspecialchars($student['course'])
            . "</li>";

    }

} catch (PDOException $e) {

    error_log("Error fetching records: " . $e->getMessage());
    echo "Unable to fetch student records.";

}

?>
```

### Explain the new concepts

#### 1. What is query()?

``` php
$stmt = $pdo->query($sql);
```

`query()` executes an SQL statement directly. We use it here because the
query has no user-supplied parameters.

#### 2. What is fetchAll()?

``` php
$students = $stmt->fetchAll();
```

It retrieves all remaining rows from the query result and returns them
as an array.

#### 3. What is foreach?

``` php
foreach ($students as $student) {
    echo $student['name'];
}
```

`foreach` loops through an array one element at a time.

Imagine the database returns three students:

``` text
Rahul Sharma
Priya Das
Amit Kumar
```

The loop executes three times, displaying one student's information on
each iteration.

#### 4. What is ORDER BY?

``` sql
ORDER BY created_at DESC
```

It sorts records by creation date, with the newest first.

### Part C: Bonus -- Search using LIKE

The tutorial also teaches searching records using the SQL `LIKE`
operator.

Explain:

"Suppose we want to find all students whose course name contains the
word Development."

``` php
$keyword = 'Development';

$sql = "SELECT * FROM students
        WHERE course LIKE :keyword";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':keyword' => "%{$keyword}%"
]);

$results = $stmt->fetchAll();
```

Explain the wildcard:

  Pattern           Meaning
  ----------------- -------------------------------
  `Development%`    Starts with Development
  `%Development`    Ends with Development
  `%Development%`   Contains Development anywhere

Important: We pass the wildcard characters in the parameter value, not
by concatenating user input into the SQL query.

------------------------------------------------------------------------

## 8. Step 4 -- UPDATE operation

**Objective:** Modify an existing student record.

Explain:

"Suppose Rahul enrolled in Full Stack Web Development, but later changes
to Advanced Full-Stack Engineering. We don't want to create a new
student. We want to modify the existing student's course."

This is where UPDATE is used.

### Understand SQL first

``` sql
UPDATE students
SET course = 'Advanced Full-Stack Engineering'
WHERE id = 1;
```

-   `UPDATE`: Specifies the table to modify.
-   `students`: Table name.
-   `SET`: Specifies which column to change.
-   `WHERE`: Identifies the record to update.

**Important teaching point:** Without `WHERE`, the UPDATE query could
change every student's course.

### Code -- `update.php`

``` php
<?php

require_once 'db.php';

// Student ID
$id = 1;

// New course
$newCourse = 'Advanced Full-Stack Engineering';

// SQL query
$sql = "UPDATE students
        SET course = :course, updated_at = NOW()
        WHERE id = :id";

try {

    // Prepare query
    $stmt = $pdo->prepare($sql);

    // Execute query
    $stmt->execute([
        ':course' => $newCourse,
        ':id' => $id
    ]);

    // Check affected rows
    $affectedRows = $stmt->rowCount();

    if ($affectedRows > 0) {

        echo "Successfully updated {$affectedRows} record(s).";

    } else {

        echo "No records were updated (either ID was not found or course was already {$newCourse}).";

    }

} catch (PDOException $e) {

    error_log("Update error: " . $e->getMessage());
    echo "Unable to update the student record.";

}

?>
```

### Explain the important lines

#### 1. Student ID

``` php
$id = 1;
```

We are identifying which student we want to update.

#### 2. New value

``` php
$newCourse = 'Advanced Full-Stack Engineering';
```

This is the new course value.

#### 3. SQL UPDATE query

``` php
$sql = "UPDATE students
        SET course = :course, updated_at = NOW()
        WHERE id = :id";
```

-   `SET course = :course`: Changes the course.
-   `updated_at = NOW()`: Stores the current update date and time.
-   `WHERE id = :id`: Only updates the selected student.

#### 4. Execute

``` php
$stmt->execute([
    ':course' => $newCourse,
    ':id' => $id
]);
```

This sends the new course and student ID to the database.

#### 5. What is rowCount()?

``` php
$affectedRows = $stmt->rowCount();
```

This returns the number of rows affected by the SQL statement.

We use it to determine whether any rows were changed.

**Important nuance:** With MySQL, an update that writes the same value
already stored can return zero affected rows. So zero does not always
mean the ID doesn't exist.

### Test it

Open:

`http://localhost/php-pdo-crud/update.php`

Expected output:

``` text
Successfully updated 1 record(s).
```

Now open phpMyAdmin and inspect the students table. The course should
have changed.

Ask:

"What happens if we change `$id = 1` to `$id = 100`?"

**Expected answer:** No record will be updated if that ID does not
exist.

------------------------------------------------------------------------

## 9. Step 5 -- DELETE operation

**Objective:** Remove a student record from the database.

Explain:

"Suppose a student record was created by mistake, or we no longer need
that record. We can remove it using DELETE."

### Understand SQL first

``` sql
DELETE FROM students WHERE id = 1;
```

-   `DELETE FROM`: Deletes records from a table.
-   `students`: Table name.
-   `WHERE id = 1`: Identifies which student to delete.

**Important warning:** Never forget the WHERE condition in a DELETE
query. Without it, all records in the table may be deleted.

### Code -- `delete.php`

``` php
<?php

require_once 'db.php';

// Student ID
$id = 1;

// SQL query
$sql = "DELETE FROM students WHERE id = :id";

try {

    // Prepare query
    $stmt = $pdo->prepare($sql);

    // Execute query
    $stmt->execute([':id' => $id]);

    // Check deleted rows
    $deletedCount = $stmt->rowCount();

    if ($deletedCount > 0) {

        echo "Record ID {$id} has been permanently deleted.";

    } else {

        echo "No record found with ID {$id}.";

    }

} catch (PDOException $e) {

    error_log("Delete error: " . $e->getMessage());
    echo "Unable to delete the student record.";

}

?>
```

### Explain line by line

#### 1. Specify the ID

``` php
$id = 1;
```

We identify the student we want to remove.

#### 2. Write DELETE query

``` php
$sql = "DELETE FROM students WHERE id = :id";
```

This query deletes only the student with the specified ID.

#### 3. Prepare statement

``` php
$stmt = $pdo->prepare($sql);
```

Prepares the SQL query.

#### 4. Execute

``` php
$stmt->execute([':id' => $id]);
```

Executes the DELETE query with the actual ID.

#### 5. Check affected rows

``` php
$deletedCount = $stmt->rowCount();
```

This tells us how many rows were deleted.

#### 6. Display result

If the student exists and is deleted, we display a success message.
Otherwise, we display that no record was found.

### Test it

Open:

`http://localhost/php-pdo-crud/delete.php`

Expected output:

``` text
Record ID 1 has been permanently deleted.
```

Open phpMyAdmin and check whether the record is gone.

------------------------------------------------------------------------

## 10. Bonus -- Database transactions with PDO

This is an additional concept from the tutorial. Teach it if the student
understands the four CRUD operations.

### What is a database transaction?

Explain:

"Imagine we are transferring ₹500 from Account A to Account B. First, we
deduct ₹500 from Account A. Then we add ₹500 to Account B. What if the
first operation succeeds but the second operation fails?"

Now the accounts will have incorrect balances.

A transaction ensures that multiple related database operations succeed
together or are rolled back.

### Three important methods

  Method                 Purpose
  ---------------------- -------------------------------------
  `beginTransaction()`   Starts a transaction
  `commit()`             Saves all changes
  `rollBack()`           Reverses changes if something fails

### Code example

This example assumes an `accounts` table exists with `id` and `balance`
columns. Use a transactional storage engine such as InnoDB.

``` php
<?php

require_once 'db.php';

try {

    // Start transaction
    $pdo->beginTransaction();

    // Deduct money from Account A
    $stmt1 = $pdo->prepare(
        "UPDATE accounts
         SET balance = balance - :amount
         WHERE id = :from_id"
    );

    $stmt1->execute([
        ':amount' => 500,
        ':from_id' => 1
    ]);

    // Add money to Account B
    $stmt2 = $pdo->prepare(
        "UPDATE accounts
         SET balance = balance + :amount
         WHERE id = :to_id"
    );

    $stmt2->execute([
        ':amount' => 500,
        ':to_id' => 2
    ]);

    // Save both operations
    $pdo->commit();

    echo "Transaction completed successfully!";

} catch (Exception $e) {

    // Reverse changes if something fails
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "Transaction failed and was rolled back.";

}

?>
```

**Explain with a real-life analogy:**

Think of an online payment. Money should not be deducted from one
account unless the corresponding credit operation also succeeds.

For a production money-transfer workflow, also validate account
existence, sufficient funds, and affected rows, and use appropriate
locking to prevent race conditions.

------------------------------------------------------------------------

## 11. Important PDO security practices

These security practices should be explained to the student, not just
memorised.

  -----------------------------------------------------------------------
  Practice                            Why it matters
  ----------------------------------- -----------------------------------
  Prepared statements                 Helps prevent SQL injection

  Disable emulated prepares           Uses native prepared statements
                                      where supported

  `htmlspecialchars()`                Helps prevent XSS when displaying
                                      user data

  Don't expose database errors        Prevents leaking internal
                                      information

  Exception error mode                Makes database errors easier to
                                      handle
  -----------------------------------------------------------------------

### Explain SQL injection

Suppose someone enters malicious SQL into a form.

**Unsafe approach:**

``` php
$sql = "SELECT * FROM students
        WHERE email = '$email'";
```

The user input is directly inserted into the SQL query.

**Safer approach:**

``` php
$sql = "SELECT * FROM students
        WHERE email = :email";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':email' => $email
]);
```

The database receives the query structure and the value separately.

**Explain this to the student:**

"Never trust data coming from a user. Even if we are building a small
application, we should develop secure coding habits from the beginning."

Prepared statements protect query parameters, but they do not replace
input validation or authorization checks. Production applications also
need those safeguards.

------------------------------------------------------------------------

## 12. Complete CRUD revision

Use this table at the end of the class.

  Operation   SQL      PDO method
  ----------- -------- ------------------------------------------
  Create      INSERT   `prepare()` + `execute()`
  Read one    SELECT   `prepare()` + `execute()` + `fetch()`
  Read all    SELECT   `query()` + `fetchAll()`
  Update      UPDATE   `prepare()` + `execute()` + `rowCount()`
  Delete      DELETE   `prepare()` + `execute()` + `rowCount()`

### The most important PDO methods

  -----------------------------------------------------------------------
  Method                              What it does
  ----------------------------------- -----------------------------------
  `new PDO()`                         Creates database connection

  `prepare()`                         Prepares SQL statement

  `execute()`                         Executes prepared statement

  `query()`                           Executes a direct SQL query

  `fetch()`                           Retrieves the next row

  `fetchAll()`                        Retrieves all remaining rows

  `lastInsertId()`                    Gets the last inserted ID

  `rowCount()`                        Returns affected row count for
                                      INSERT, UPDATE or DELETE

  `beginTransaction()`                Starts a transaction

  `commit()`                          Commits a transaction

  `rollBack()`                        Rolls back a transaction
  -----------------------------------------------------------------------

------------------------------------------------------------------------

## 13. Classroom practical -- Let the student do it

After demonstrating all four operations, don't immediately move to
another topic. Give the student this exercise.

### Student practical assignment

**Project: Student Management -- Basic PDO**

The student must demonstrate all four operations using the `students`
table.

-   [ ] Create the `academy_app` database and `students` table.
-   [ ] Create the `db.php` connection file.
-   [ ] Insert a student named Amit Kumar.
-   [ ] Retrieve Amit's information using his ID.
-   [ ] Display all students using `fetchAll()` and `foreach`.
-   [ ] Update Amit's course to PHP Backend Development.
-   [ ] Delete Amit's record using his ID.
-   [ ] Explain why prepared statements are used.

### Questions to ask the student

1.  What is CRUD?
2.  What is PDO?
3.  What is the difference between PDO and MySQL?
4.  What does `prepare()` do?
5.  What does `execute()` do?
6.  What is a placeholder?
7.  What is the difference between `fetch()` and `fetchAll()`?
8.  Why do we use `WHERE` in UPDATE and DELETE?
9.  What does `lastInsertId()` return?
10. What is SQL injection?
11. What is the difference between `query()` and `prepare()`?
12. What is the purpose of `try-catch`?

------------------------------------------------------------------------

## 14. Recommended teaching sequence

Don't paste all five files at once and explain the whole thing. The
student will end up copying code without understanding it.

Follow this sequence:

1.  **Explain the concept:** Draw the CRUD table on the board. Explain
    the four operations using a student-management example.
2.  **Set up the database:** Let the student create the database and
    table in phpMyAdmin themselves.
3.  **Write `db.php`:** Explain PDO, DSN, options, try-catch and the
    connection object.
4.  **Demonstrate INSERT:** Write the SQL query first, then convert it
    into PHP PDO code.
5.  **Demonstrate SELECT:** Start with one record using `fetch()`, then
    retrieve multiple records using `fetchAll()`.
6.  **Demonstrate UPDATE and DELETE:** Make the student identify the
    record using its ID and observe the changes in phpMyAdmin.
7.  **Give independent practice:** Ask the student to repeat the CRUD
    operations without looking at your code.

### Classroom teaching tips

-   In `db.php`, the success `echo` is useful for testing the
    connection, but remove it after testing. Otherwise, every file that
    includes `db.php` will also print that message.
-   The examples use hardcoded values deliberately. This lets the
    student understand database operations before introducing HTML forms
    and `$_POST`.
-   For production, don't display raw database exception messages to
    users. Log detailed errors and show generic messages instead.
-   Use a local test database. Be especially careful when demonstrating
    DELETE.
-   Ask the student to predict the output before running each example.
-   After each operation, inspect the database in phpMyAdmin so the
    student can connect the PHP code to the actual database change.

------------------------------------------------------------------------

## 15. What comes after this class?

Once the student understands the basic CRUD logic, the natural next step
is to connect it with HTML forms.

### Next class: HTML Forms + PHP POST

``` text
HTML Form
    |
    v
User enters data
    |
    v
PHP receives data using $_POST
    |
    v
PDO prepared statement
    |
    v
MySQL database
```

### Following class: Complete Student Management Application

-   Add student form.
-   Display students in an HTML table.
-   Edit student details.
-   Delete student with confirmation.
-   Basic validation and success messages.

------------------------------------------------------------------------

## Final teaching objective

Today's goal should not be to finish a student-management application.
It should be to make the student understand what happens behind the
scenes when PHP communicates with a database.

If the student can independently explain and write `prepare()`,
`execute()`, `fetch()` and `fetchAll()`, you've achieved the most
important objective of this class.

**Reference:** [WebotApp Academy -- PHP PDO CRUD
Tutorial](https://academy.webotapp.com/php-pdo-crud)
