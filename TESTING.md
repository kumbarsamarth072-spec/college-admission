# Student-only edition — testing and verification

## Executed checks
- Node JavaScript syntax and unit tests passed (percentages, mark ranges, zero denominator, duplicate courses, file limits).
- jQuery event registration and duplicate-course prevention passed using a test double.
- Static source checks passed: student routes, two-table schema, PDO, transaction, CSRF, session-protected photo, migration CLI and absence of admin routes.
- Python HTTP smoke test syntax check passed.
- PHP and MySQL are not available in the build environment; PHP lint, real DB import, integration tests and cloud deployment have not been executed.

## Local XAMPP checks
Use a disposable database and fictional student data. Import database.sql first; no admin account is required.
From CMD in the project folder:

```cmd
for %f in (*.php) do C:\xampp\php\php.exe -l "%f"
C:\xampp\php\php.exe tests\validation-test.php
```

For a batch file use %%f instead of %f. Node is only needed if you want to re-run the optional JavaScript unit tests (`node tests/javascript-test.cjs`).

1. Open home, resume, bio-data and application form in a fresh browser session. Check a clearly labeled sample profile appears.
2. Submit two fictional applications with different courses, valid documents, SSLC 550/625 and PUC 510/600. Expect 88.00%, 85.00%, unique references and confirmation.
3. Inspect phpMyAdmin: two application rows, six document rows. Use Search to locate a reference.
4. Resume and bio-data should show the latest submitted details in the same session, including photograph. Fresh anonymous sessions should show only samples. Attempt direct anonymous photo.php access: expect 404.
5. Try missing details, wrong email/phone, future DOB, duplicate courses, marks exceeding total, zero denominator, invalid file type and file over 2 MB. No partial applications should persist.
6. Attempt GET process.php (405), or POST with invalid CSRF token (403). Test the old admin.php and admin-login.php addresses: both should return 404 after completely replacing the folder.
7. Restart Apache/MySQL: verify MySQL records remain. A new browser session need not show the previously submitted student.
8. Use phpMyAdmin privately to inspect records. If deleting a disposable record, confirm the exact reference first; its documents are removed automatically via the foreign key.
9. Repeat submission and record checks on the real hosted HTTPS URL. Test desktop and mobile.
10. Optional: migrate copied V2 data and confirm IDs and three documents per record; repeated import should skip duplicates.

SQL checks:
```sql
SELECT reference,name,course1,puc_percentage FROM applications;
SELECT application_id,kind,mime,OCTET_LENGTH(content) AS bytes FROM documents;
```

## Optional automated HTTP smoke test
Install Python 3 only if you want automated integration tests. With Apache/MySQL running and the schema imported:

```cmd
python tests\http-smoke.py http://localhost/college-admission/
```

The script creates one disposable application using a dummy PNG, checks confirmation, resume, bio-data, private photo, anonymous access, missing old admin routes and submission protections. It prints the created reference and leaves that record for inspection in phpMyAdmin. You may delete the exact test reference there afterwards. No login credentials or admin panel required. The script has been syntax-checked only; run it on XAMPP to test PHP/MySQL end to end.
