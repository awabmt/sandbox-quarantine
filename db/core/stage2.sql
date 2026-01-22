-- db/core/stage2.sql
-- Core Platform Database Foundation – Stage 2 (FORCE RLS)

DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    EXECUTE format('ALTER TABLE public.%I FORCE ROW LEVEL SECURITY', tbl);
  END LOOP;
END $$;
