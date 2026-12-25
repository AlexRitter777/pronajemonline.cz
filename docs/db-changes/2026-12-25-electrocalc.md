# 2026-12-25: `electrocalc` (electricity settlement)

Manual migration for the new `/settlements?type=electro` section.

- **Table:** `electrocalc` (no other tables change)
- **Applied locally:** 2026-12-25, MySQL 9.3.0
- **Production:** [ ] applied, date: ________

## Before → after

| Column | Before | After | Why |
|---|---|---|---|
| `result` | did not exist | `double DEFAULT NULL` | Stores the settlement balance. RedBean runs with `freeze(true)`, so saving fails without the column. |
| `electro_price_k_wh` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | A price per kWh such as 6.45 was rounded to 6. |
| `electro_price_month` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | Same for the monthly price. |
| `initial_value_one` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | Meter readings can have decimals. |
| `end_value_one` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | Same. |
| `advanced_payments` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | Advance payments with decimals were rounded to whole crowns. |

## 1. Before the migration

Back up the table and check that its current state matches the "Before" column:

```sql
SHOW CREATE TABLE electrocalc;
SELECT COUNT(*) FROM electrocalc;
```

## 2. Migration

Run it **before** deploying the new code:

```sql
ALTER TABLE electrocalc
    ADD COLUMN result double DEFAULT NULL AFTER advanced_payments_desc,
    MODIFY COLUMN electro_price_k_wh double DEFAULT NULL,
    MODIFY COLUMN electro_price_month double DEFAULT NULL,
    MODIFY COLUMN initial_value_one double DEFAULT NULL,
    MODIFY COLUMN end_value_one double DEFAULT NULL,
    MODIFY COLUMN advanced_payments double DEFAULT NULL;
```

Existing values do not change. Decimals already lost in old records are not restored, so those records keep their rounded prices. `result` stays `NULL` for old records: the settlement page always recalculates the balance from the input data.

## 3. Verification

```sql
SHOW COLUMNS FROM electrocalc
WHERE Field IN ('result', 'electro_price_k_wh', 'electro_price_month', 'initial_value_one', 'end_value_one', 'advanced_payments');
SELECT COUNT(*) FROM electrocalc;
```

All six columns must be `double`, and the row count must match the count from before the migration.

## Rollback

Lossy: it drops the saved balances and rounds all decimals in prices, readings and advance payments.

```sql
ALTER TABLE electrocalc
    DROP COLUMN result,
    MODIFY COLUMN electro_price_k_wh int unsigned DEFAULT NULL,
    MODIFY COLUMN electro_price_month int unsigned DEFAULT NULL,
    MODIFY COLUMN initial_value_one int unsigned DEFAULT NULL,
    MODIFY COLUMN end_value_one int unsigned DEFAULT NULL,
    MODIFY COLUMN advanced_payments int unsigned DEFAULT NULL;
```
