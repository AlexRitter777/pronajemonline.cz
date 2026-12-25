# 2026-12-24: `easyservicescalc` (simplified services settlement)

Manual migration for the new `/settlements?type=simple-services` section.

- **Table:** `easyservicescalc` (no other tables change)
- **Applied locally:** 2026-12-24, MySQL 9.3.0
- **Production:** [ ] applied, date: ________

## Before → after

| Column | Before | After | Why |
|---|---|---|---|
| `result` | did not exist | `double DEFAULT NULL` | Stores the settlement balance. RedBean runs with `freeze(true)`, so saving fails without the column. |
| `advanced_payments` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | Advance payments with decimals were rounded to whole crowns. |
| `pausalni_naklad` | `varchar(191) DEFAULT NULL` | `text DEFAULT NULL` | Up to 15 expense names joined with `^` do not fit into 191 characters. |
| `services_cost` | `varchar(191) DEFAULT NULL` | `text DEFAULT NULL` | Same for the amounts. |

The text columns keep `utf8mb4` / `utf8mb4_unicode_520_ci`.

## 1. Before the migration

Back up the table and check that its current state matches the "Before" column:

```sql
SHOW CREATE TABLE easyservicescalc;
SELECT COUNT(*) FROM easyservicescalc;
```

If production uses a different character set or collation, adjust the statement below.

## 2. Migration

Run it **before** deploying the new code:

```sql
ALTER TABLE easyservicescalc
    ADD COLUMN result double DEFAULT NULL AFTER advanced_payments_desc,
    MODIFY COLUMN advanced_payments double DEFAULT NULL,
    MODIFY COLUMN pausalni_naklad text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
    MODIFY COLUMN services_cost text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL;
```

Existing values do not change. `result` stays `NULL` for old records: the settlement page always recalculates the balance from the input data, so it is displayed correctly.

## 3. Verification

```sql
SHOW COLUMNS FROM easyservicescalc
WHERE Field IN ('result', 'advanced_payments', 'pausalni_naklad', 'services_cost');
SELECT COUNT(*) FROM easyservicescalc;
```

The row count must match the count from before the migration.

## Rollback

Lossy: it drops the saved balances and rounds decimals in advance payments. If any text is already longer than 191 characters, the statement fails in strict mode.

```sql
ALTER TABLE easyservicescalc
    DROP COLUMN result,
    MODIFY COLUMN advanced_payments int unsigned DEFAULT NULL,
    MODIFY COLUMN pausalni_naklad varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
    MODIFY COLUMN services_cost varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL;
```
