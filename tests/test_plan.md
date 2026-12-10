# Test Plan and Results

## Result legend

- **PASS** - executed and met the expected result.
- **FAIL** - executed and did not meet the expected result.
- **BLOCKED** - execution could not safely proceed because a required isolated environment or access was unavailable.
- **REVIEWED ONLY** - inspected in code; not executed.
- **NOT RUN** - no execution or code-review claim is made for that case.

## Verification performed for this preparation

| ID | Check | Result | Evidence |
|---|---|---|---|
| PHP-01 | PHP syntax check across project | **PASS** | PHP 8.2 CLI linted all 68 `.php` files; zero syntax errors. |
| DB-01 | Compare live database structure with current schema | **PASS** | Read-only inspection found the four expected tables, columns, and primary/unique/foreign-key/check constraints; no rows were changed. |
| AUTO-01 | Run automated test suite | **BLOCKED** | No PHPUnit/Pest configuration, test files, or other automated test runner is present. |
| SEC-01 | Authentication, password hashing, CSRF, session settings and SQL access patterns | **REVIEWED ONLY** | Code inspection only; no end-to-end security tests were run. |
| IN-01 | Submit array-valued fields to student and book validators | **PASS** | PHP CLI exercised both validators; malformed values returned validation errors without warnings. |
| WEB-01 | Request `/test` and `/db-test` without authentication | **PASS** | Both endpoints returned HTTP 302 redirects to librarian login in a local PHP development server. |

No manual CRUD, borrowing, return, fine, report or API scenario below has been executed in this preparation. Data-changing tests require a separate disposable database; the existing database was not modified. No failures were observed in the checks that were run, but this does not establish that the unrun behavior tests pass.

## Manual behavior cases

| ID | Test | Type | Expected result | Status |
|---|---|---|---|---|
| LP-01 | Open login page | Happy | Login form loads with HTTP 200 | PASS |
| LP-02 | Login with valid local librarian credentials | Happy | Session is created and dashboard or protected page loads | NOT RUN |
| LP-03 | Incorrect password | Failure | Generic invalid-login message; no session | NOT RUN |
| LP-04 | Unknown email | Failure | Generic invalid-login message; no session | NOT RUN |
| LP-05 | Inactive or non-librarian user | Failure | Login is rejected | NOT RUN |
| LP-06 | Missing login fields or invalid CSRF | Failure | Input or CSRF error is displayed | NOT RUN |
| AU-01 | Access `/dashboard` without login | Failure | Redirect to `/login` | NOT RUN |
| AU-02 | Logout with valid CSRF | Happy | Session is destroyed and login loads | NOT RUN |
| AU-03 | Protected route after logout | Failure | Redirect to `/login` | NOT RUN |
| AU-04 | Access `/test` or `/db-test` without login | Failure | Redirect to librarian login | PASS |
| ST-01 | Add valid student | Happy | Student row is created | NOT RUN |
| ST-02 | Duplicate student number or email | Failure | Existing-identifier validation error | NOT RUN |
| ST-03 | Invalid student email | Failure | Invalid-email validation error | NOT RUN |
| ST-04 | Delete student with borrowing history | Failure | Deletion is rejected; history remains | NOT RUN |
| BK-01 | Add valid book | Happy | Book row is created | NOT RUN |
| BK-02 | Duplicate ISBN | Failure | Duplicate-ISBN validation error | NOT RUN |
| BK-03 | Available copies exceed total copies | Failure | Stock validation error | NOT RUN |
| BK-04 | Delete book with borrowing history | Failure | Deletion is rejected; history remains | NOT RUN |
| BR-01 | Record a valid borrowing | Happy | Borrowing is created; available copies decrease; due date is 14 days later | NOT RUN |
| BR-02 | Borrow as inactive student | Failure | Borrowing is rejected | NOT RUN |
| BR-03 | Borrow inactive or unavailable book | Failure | Borrowing is rejected | NOT RUN |
| BR-04 | Borrow with outstanding fine | Failure | Borrowing is rejected | NOT RUN |
| BR-05 | Student submits a borrow request | Happy | Request is pending; stock, active-loan counts and fines remain unchanged | NOT RUN |
| BR-06 | Student submits the same pending request twice | Failure | Duplicate request is rejected | NOT RUN |
| BR-07 | Librarian approves a pending request | Happy | Existing request activates as a loan; stock decreases exactly once; due date is 14 days later | NOT RUN |
| BR-08 | Librarian rejects a pending request | Happy | Request is rejected; stock and fine records remain unchanged | NOT RUN |
| BR-09 | Approve a request after stock reaches zero | Failure | Approval is refused and request remains pending | NOT RUN |
| BR-10 | Student accesses another student's requests or librarian actions | Failure | Student sees only their own records; librarian actions are denied | NOT RUN |
| RT-01 | Return borrowed book | Happy | Status changes to returned; available copies increase once | NOT RUN |
| RT-02 | Return already returned borrowing | Failure | Duplicate-return error | NOT RUN |
| FN-01 | Return on time | Happy | No fine assessed | NOT RUN |
| FN-02 | Late return | Happy | Fine equals overdue days times 100 RWF | NOT RUN |
| FN-03 | Partial fine payment | Happy | Paid amount and outstanding balance update correctly | NOT RUN |
| FN-04 | Full fine payment | Happy | Paid amount equals fine and payment timestamp is set | NOT RUN |
| FN-05 | Overpayment, zero or negative payment | Failure | Payment is rejected | NOT RUN |
| DB-02 | Dashboard totals | Happy | Totals match direct SQL aggregates | NOT RUN |
| RP-01 | Apply report filters | Happy | Correct records are returned | NOT RUN |
| RP-02 | Report pagination | Happy | Pages navigate correct result subsets | NOT RUN |
| AP-01 | Request API without login | Failure | HTTP 401 JSON response | NOT RUN |
| AP-02 | Request API with login | Happy | HTTP 200 JSON response with dashboard fields | NOT RUN |

Run the cases against a separately provisioned disposable database and record each result here. Do not seed or otherwise reset the existing database.