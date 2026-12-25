# 2026-12-25: `depositcalc` (deposit settlement)

Manual migration for the new `/settlements?type=deposit` section.

- **Table:** `depositcalc` (no other tables change)
- **Applied locally:** 2026-12-25, MySQL 9.3.0
- **Production:** [ ] applied, date: ________

## Before → after

| Column | Before | After | Why |
|---|---|---|---|
| `result` | did not exist | `double DEFAULT NULL` | Stores the settlement balance. RedBean runs with `freeze(true)`, so saving fails without the column. |
| `deposit` | `int unsigned DEFAULT NULL` | `double DEFAULT NULL` | A deposit with decimals was rounded to whole crowns. |
| `deposit_items` | `varchar(191) DEFAULT NULL` | `text` (nullable) | All rows are stored in one string. Six item names can take over 260 characters, and strict mode rejects the insert. |
| `damage_desc` | `varchar(191) DEFAULT NULL` | `text` (nullable) | Same: up to ten descriptions of up to 80 bytes. |

The character set and collation of the text columns stay `utf8mb4` / `utf8mb4_unicode_520_ci`.

## 1. Before the migration

Back up the table and check that its current state matches the "Before" column:

```sql
SHOW CREATE TABLE depositcalc;
SELECT COUNT(*) FROM depositcalc;
```

## 2. Migration

Run it **before** deploying the new code:

```sql
ALTER TABLE depositcalc
    ADD COLUMN result double DEFAULT NULL AFTER deposit,
    MODIFY COLUMN deposit double DEFAULT NULL,
    MODIFY COLUMN deposit_items text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci,
    MODIFY COLUMN damage_desc text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci;
```

Existing values do not change. `result` stays `NULL` for old records: the settlement page always recalculates the balance from the input data.

**Results of old records may change.** The old formula added `Vada/poškození` items to the deposit instead of deducting them. The new code deducts them, so old settlements with such an item show a lower balance than before. To list them:

```sql
SELECT id, user_id, created_at FROM depositcalc WHERE deposit_items LIKE '%Vada/poškození%';
```

## 3. Verification

```sql
SHOW FULL COLUMNS FROM depositcalc
WHERE Field IN ('result', 'deposit', 'deposit_items', 'damage_desc');
SELECT COUNT(*) FROM depositcalc;
```

`result` and `deposit` must be `double`, `deposit_items` and `damage_desc` must be `text`, and the row count must match the count from before the migration.

## Rollback

Lossy: it drops the saved balances and rounds deposits. It fails if any stored text is longer than 191 characters.

```sql
ALTER TABLE depositcalc
    DROP COLUMN result,
    MODIFY COLUMN deposit int unsigned DEFAULT NULL,
    MODIFY COLUMN deposit_items varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
    MODIFY COLUMN damage_desc varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci DEFAULT NULL;
```
