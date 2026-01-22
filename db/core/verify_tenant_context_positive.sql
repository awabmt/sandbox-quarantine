-- db/core/verify_tenant_context_positive.sql
-- Proves "positive" tenant context works (not only fail-closed)
-- Fail-fast and auto-pick an existing tenant

DO $$
DECLARE
  tid uuid;
BEGIN
  SELECT id INTO tid FROM public.tenants ORDER BY created_at NULLS LAST, id LIMIT 1;
  IF tid IS NULL THEN
    RAISE EXCEPTION 'No tenants found in public.tenants. Create at least one tenant before running this check.';
  END IF;

  PERFORM set_config('app.tenant_id', tid::text, false);
END $$;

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

RESET app.tenant_id;
