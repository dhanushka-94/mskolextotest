-- Safe: widens activity_logs.description so long admin logs (e.g. order delete) do not fail.
-- Does not drop data. Run on the site DB (Laravel mysql connection).

ALTER TABLE `activity_logs`
  MODIFY `description` TEXT NOT NULL;
