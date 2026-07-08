# Database Standards

Use MySQL.

Use Foreign Keys.

Normalize database.

Every table shall contain

id

created_by

created_at

updated_by

updated_at

deleted_by

deleted_at

is_deleted

Never permanently delete records.

Always use soft delete.

Business status shall be separate.

Use indexes.

Avoid duplicate data.

Use transactions where necessary.

Never use cascade delete unless approved.

All lookup data shall use master tables.

Use unsignedBigInteger for foreign keys.

Follow Laravel naming conventions.
