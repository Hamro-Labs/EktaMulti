# Content Migration Plan

This document outlines the process of migrating website content from the old vertical schema (one row per language) to the new horizontal schema (one row for both Nepali and English) in the `content` table.

## 1. Schema Differences

### Old Schema (Vertical)
- `section`: The page or section identifier.
- `field`: The specific content key within that section.
- `lang`: Language code (`ne` or `en`).
- `content`: The text content.

### New Schema (Horizontal)
- `page`: The page identifier (e.g., `index`, `about`).
- `related`: A unique key for the content (e.g., `hero_title`).
- `nepali_content`: Nepali translation.
- `english_content`: English translation.

## 2. Migration Strategy

1.  **Preparation**: Truncate the current `content` table to ensure a clean start.
2.  **Transformation**: Group the old data by `section` and `field` to pair Nepali and English translations.
3.  **Mapping**:
    - `section` -> Maps to `page` (with specific adjustments for 'index' sections).
    - `field` -> Maps to `related` or combined with section if necessary.
4.  **Insertion**: Insert the paired records into the new table.

## 3. Data Mapping Table

| Old Section | Old Field | Target Page | Target Related |
|-------------|-----------|-------------|----------------|
| hero        | title     | index       | hero_title     |
| stats       | members   | index       | stats_members  |
| services    | [field]   | index       | services_[field]|
| about       | [field]   | about       | about_[field]  |
| contact     | [field]   | contact     | contact_[field]|

## 4. Execution
A PHP script `migration_script.php` will be created to automate this process using the database configuration.