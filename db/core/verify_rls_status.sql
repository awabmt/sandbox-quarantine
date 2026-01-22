-- db/core/verify_rls_status.sql
-- Verify RLS and FORCE RLS status for all tables

SELECT
  c.relname AS table_name,
  c.relrowsecurity AS rls_enabled,
  c.relforcerowsecurity AS rls_forced
FROM pg_class c
JOIN pg_namespace n ON n.oid = c.relnamespace
WHERE n.nspname = 'public'
  AND c.relkind = 'r'
  AND c.relname IN (
    'users', 'subscriptions', 'payments', 'hr_departments',
    'hr_candidates', 'hr_positions', 'hr_job_offers',
    'audit_logs', 'attachments'
  )
ORDER BY c.relname;
