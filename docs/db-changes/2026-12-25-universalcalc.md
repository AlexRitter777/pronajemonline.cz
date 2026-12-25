# 2026-12-25: `universalcalc` (universal settlement)

Manual migration for the new `/settlements?type=universal` section.

- **Table:** `universalcalc` (no other tables change)
- **Applied locally:** 2026-12-25, MySQL 9.3.0
- **Production:** [ ] applied, date: ________

## Before → after

| Column | Before | After | Why |
|---|---|---|---|
| `result` | did not exist | `double DEFAULT NULL` | Stores the settlement balance. RedBean runs with `freeze(true)`, so saving fails without the column. |
| `advanced_payments_desc` | did not exist | `varchar(191) DEFAULT NULL` | The form has a note about advance payments, but there was no column for it. |
| `meter_number_universal` | `int unsigned DEFAULT NULL` | `varchar(191) DEFAULT NULL` | Meter numbers can contain letters and leading zeros. |

The character set and collation of the text columns are `utf8mb4` / `utf8mb4_unicode_520_ci`, as in the rest of the table.

## 1. Before the migration

Back up the table and check that its current state matches the "Before" column:

```sql
SHOW CREATE TABLE universalcalc;
SELECT COUNT(*) FROM universalcalc;
```

## 2. Migration

Run it **before** deploying the new code:

```sql
ALTER TABLE universalcalc
    ADD COLUMN advanced_payments_desc varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL AFTER advanced_payments,
    ADD COLUMN result double DEFAULT NULL AFTER advanced_payments_desc,
    MODIFY COLUMN meter_number_universal varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL;
```

Existing values do not change. Leading zeros already lost in old meter numbers are not restored. `result` stays `NULL` for old records: the settlement page always recalculates the balance from the input data.

Electricity is no longer offered as a type of the universal settlement, because it has its own settlement. Old records with `Vyúčtování spotřeby elektřiny` can still be opened and edited, so no data has to be changed.

## 3. Verification

```sql
SHOW FULL COLUMNS FROM universalcalc
WHERE Field IN ('result', 'advanced_payments_desc', 'meter_number_universal');
SELECT COUNT(*) FROM universalcalc;
```

`result` must be `double`, the other two columns `varchar(191)`, and the row count must match the count from before the migration.

## Rollback

Lossy: it drops the saved balances and the notes. It fails if any meter number is not a plain number.

```sql
ALTER TABLE universalcalc
    DROP COLUMN result,
    DROP COLUMN advanced_payments_desc,
    MODIFY COLUMN meter_number_universal int unsigned DEFAULT NULL;
```
