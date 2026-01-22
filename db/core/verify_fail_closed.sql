-- db/core/verify_fail_closed.sql
-- Expect ZERO rows when app.tenant_id is NOT set (fail-closed)

-- Gate: Ensure RLS is enabled before testing
DO $$
BEGIN
  IF EXISTS (
    SELECT 1 FROM pg_class c
    JOIN pg_namespace n ON n.oid=c.relnamespace
    WHERE n.nspname='public'
      AND c.relname IN ('users','subscriptions','payments','hr_departments','hr_candidates','hr_positions','hr_job_offers','audit_logs','attachments')
      AND c.relrowsecurity = false
  ) THEN
    RAISE EXCEPTION 'RLS is not enabled on all target tables. Run stage1.sql first.';
  END IF;
END $$;

RESET app.tenant_id;

SELECT 'users' AS table_name, count(*) AS visible_rows FROM public.users
UNION ALL
SELECT 'subscriptions', count(*) FROM public.subscriptions
UNION ALL
SELECT 'payments', count(*) FROM public.payments
UNION ALL
SELECT 'hr_departments', count(*) FROM public.hr_departments
UNION ALL
SELECT 'hr_candidates', count(*) FROM public.hr_candidates
UNION ALL
SELECT 'hr_positions', count(*) FROM public.hr_positions
UNION ALL
SELECT 'hr_job_offers', count(*) FROM public.hr_job_offers
UNION ALL
SELECT 'audit_logs', count(*) FROM public.audit_logs
UNION ALL
SELECT 'attachments', count(*) FROM public.attachments;
