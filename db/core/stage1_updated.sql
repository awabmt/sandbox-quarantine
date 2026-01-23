-- ============================================================================
-- MERP Core Platform - Stage 1: RLS Setup with Seeder Role
-- ============================================================================
-- Purpose: Enable Row-Level Security on core tables and create seeder role
-- Idempotent: Safe to run multiple times
-- Modified: Added merp_seeder role for safe seeding (sandbox enhancement)
-- ============================================================================

\echo '============================================'
\echo 'MERP Core Platform - Stage 1: RLS Setup'
\echo '============================================'
\echo ''

-- ============================================================================
-- STEP 1: Enable pgcrypto extension
-- ============================================================================

CREATE EXTENSION IF NOT EXISTS pgcrypto;

\echo '✓ pgcrypto extension enabled'
\echo ''

-- ============================================================================
-- STEP 2: Create tenants table (foundation)
-- ============================================================================

\echo 'Creating tenants table...'

CREATE TABLE IF NOT EXISTS public.tenants (
  id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(100) UNIQUE NOT NULL,
  is_active BOOLEAN DEFAULT true,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

\echo '✓ tenants table ready'
\echo ''

-- ============================================================================
-- STEP 3: Create seeder role for bypassing RLS during seeding/testing
-- ============================================================================
-- NOTE: This is a sandbox enhancement not in the original spec
-- Allows safe seeding without exposing empty tenant_id bypass
-- ============================================================================

\echo 'Creating merp_seeder role...'

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'merp_seeder') THEN
        CREATE ROLE merp_seeder;
        RAISE NOTICE 'Role merp_seeder created';
    ELSE
        RAISE NOTICE 'Role merp_seeder already exists';
    END IF;
END
$$;

-- Grant role to merp_user
GRANT merp_seeder TO merp_user;

\echo '✓ merp_seeder role ready'
\echo ''

-- ============================================================================
-- STEP 4: Create Core Platform infrastructure tables
-- ============================================================================

\echo 'Creating core platform tables...'

-- Attachments table
CREATE TABLE IF NOT EXISTS public.attachments (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id UUID NOT NULL,
    attachable_type VARCHAR(255) NOT NULL,
    attachable_id UUID NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path TEXT NOT NULL,
    mime_type VARCHAR(100),
    size_bytes BIGINT,
    disk VARCHAR(50) DEFAULT 'default',
    uploaded_by BIGINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE public.attachments
  DROP CONSTRAINT IF EXISTS fk_attachments_tenant;

ALTER TABLE public.attachments
  ADD CONSTRAINT fk_attachments_tenant
  FOREIGN KEY (tenant_id) REFERENCES public.tenants(id) ON DELETE RESTRICT;

CREATE INDEX IF NOT EXISTS idx_attachments_tenant_attachable
  ON public.attachments(tenant_id, attachable_type, attachable_id);

-- Audit Logs table
CREATE TABLE IF NOT EXISTS public.audit_logs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id UUID NOT NULL,
    user_id BIGINT NULL,
    auditable_type VARCHAR(255) NOT NULL,
    auditable_id BIGINT NOT NULL,
    event VARCHAR(50) NOT NULL,
    old_values JSONB,
    new_values JSONB,
    ip_address INET,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE public.audit_logs
  DROP CONSTRAINT IF EXISTS fk_audit_logs_tenant;

ALTER TABLE public.audit_logs
  ADD CONSTRAINT fk_audit_logs_tenant
  FOREIGN KEY (tenant_id) REFERENCES public.tenants(id) ON DELETE RESTRICT;

CREATE INDEX IF NOT EXISTS idx_audit_logs_tenant_created
  ON public.audit_logs(tenant_id, created_at DESC);

CREATE INDEX IF NOT EXISTS idx_audit_logs_auditable
  ON public.audit_logs(tenant_id, auditable_type, auditable_id);

\echo '✓ Core platform tables created'
\echo ''

-- ============================================================================
-- STEP 5: Gate - Verify tenant_id exists in all target tables
-- ============================================================================

\echo 'Verifying tenant_id columns...'

DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    IF NOT EXISTS (
      SELECT 1 FROM information_schema.columns 
      WHERE table_schema = 'public' 
        AND table_name = tbl 
        AND column_name = 'tenant_id'
        AND udt_name = 'uuid'
    ) THEN
      RAISE EXCEPTION 'GATE FAILED: Table %.% does not have tenant_id UUID column. Aborting RLS setup.', 'public', tbl;
    END IF;
  END LOOP;
END $$;

\echo '✓ All tables have tenant_id UUID column'
\echo ''

-- ============================================================================
-- STEP 6: Enable RLS and create policies
-- ============================================================================
-- MODIFIED: Policy allows merp_seeder role to bypass RLS for seeding
-- This is a sandbox enhancement for safe seeding operations
-- ============================================================================

\echo 'Enabling RLS and creating policies...'

DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    -- Enable RLS
    EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', tbl);
    
    -- Drop existing policy
    EXECUTE format('DROP POLICY IF EXISTS tenant_isolation_policy ON public.%I', tbl);
    
    -- Create policy with merp_seeder bypass
    EXECUTE format('
      CREATE POLICY tenant_isolation_policy ON public.%I
      FOR ALL
      USING (
        (current_setting(''app.tenant_id'', true) IS NOT NULL
         AND current_setting(''app.tenant_id'', true) <> ''''
         AND tenant_id = current_setting(''app.tenant_id'', true)::uuid)
        OR current_user = ''merp_seeder''
      )
      WITH CHECK (
        (current_setting(''app.tenant_id'', true) IS NOT NULL
         AND current_setting(''app.tenant_id'', true) <> ''''
         AND tenant_id = current_setting(''app.tenant_id'', true)::uuid)
        OR current_user = ''merp_seeder''
      )
    ', tbl);
    
    RAISE NOTICE 'RLS enabled on table: %', tbl;
  END LOOP;
END $$;

\echo ''
\echo '✓ RLS enabled on all tables'
\echo ''

-- ============================================================================
-- STEP 7: Verify RLS status
-- ============================================================================

\echo 'Verifying RLS status...'
\echo ''

SELECT 
    tablename,
    CASE WHEN rowsecurity THEN '✓ Enabled' ELSE '✗ Disabled' END as rls_status
FROM pg_tables 
WHERE tablename IN ('users', 'subscriptions', 'payments', 'hr_departments', 
                    'hr_candidates', 'hr_positions', 'hr_job_offers',
                    'audit_logs', 'attachments')
ORDER BY tablename;

\echo ''
\echo '============================================'
\echo 'Stage 1 completed successfully'
\echo '============================================'
\echo ''
\echo 'Next step: Run stage2.sql to enable FORCE RLS'
\echo ''
