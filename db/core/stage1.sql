-- db/core/stage1.sql
-- Core Platform Database Foundation – Stage 1 (RLS ENABLE, NO FORCE)

-- Enable pgcrypto extension
CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- Create tenants table (foundation). Not part of Target Tables / RLS scope.
CREATE TABLE IF NOT EXISTS public.tenants (
  id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  name VARCHAR(255) NOT NULL,
  slug VARCHAR(100) UNIQUE NOT NULL,
  is_active BOOLEAN DEFAULT true,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Core Platform infrastructure tables only

-- NOTE (sandbox constraint):
-- attachments.attachable_id is UUID in this stage. If any legacy tables use BIGINT ids,
-- do NOT attach them until MERP core spec revisits this decision.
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
    uploaded_by BIGINT,  -- BIGINT for compatibility with existing sandbox tables
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add FK and Indexes for attachments
ALTER TABLE public.attachments
  DROP CONSTRAINT IF EXISTS fk_attachments_tenant;

ALTER TABLE public.attachments
  ADD CONSTRAINT fk_attachments_tenant
  FOREIGN KEY (tenant_id) REFERENCES public.tenants(id) ON DELETE RESTRICT;

CREATE INDEX IF NOT EXISTS idx_attachments_tenant_attachable
  ON public.attachments(tenant_id, attachable_type, attachable_id);

-- NOTE (sandbox constraint):
-- audit_logs.user_id is BIGINT for sandbox compatibility. If users.id is UUID in target MERP,
-- this must be revised in MERP core spec.
CREATE TABLE IF NOT EXISTS public.audit_logs (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    tenant_id UUID NOT NULL,
    user_id BIGINT NULL,  -- BIGINT for compatibility with existing sandbox tables
    auditable_type VARCHAR(255) NOT NULL,
    auditable_id BIGINT NOT NULL,  -- NOTE: auditable_id kept BIGINT for sandbox compatibility. If modules use UUID ids, this must be revisited in MERP core spec.
    event VARCHAR(50) NOT NULL,
    old_values JSONB,
    new_values JSONB,
    ip_address INET,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add FK and Indexes for audit_logs
ALTER TABLE public.audit_logs
  DROP CONSTRAINT IF EXISTS fk_audit_logs_tenant;

ALTER TABLE public.audit_logs
  ADD CONSTRAINT fk_audit_logs_tenant
  FOREIGN KEY (tenant_id) REFERENCES public.tenants(id) ON DELETE RESTRICT;

CREATE INDEX IF NOT EXISTS idx_audit_logs_tenant_created
  ON public.audit_logs(tenant_id, created_at DESC);

CREATE INDEX IF NOT EXISTS idx_audit_logs_auditable
  ON public.audit_logs(tenant_id, auditable_type, auditable_id);

-- Note: user_id kept as BIGINT for compatibility with existing tables in sandbox.
-- No changes to legacy ID types are within the scope of this document.

-- Gate: Verify tenant_id exists in all target tables before enabling RLS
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

-- Enable RLS and create policies (FAIL-CLOSED: no rows without tenant context)
DO $$
DECLARE
  tbl TEXT;
  tables_list TEXT[] := ARRAY['users', 'subscriptions', 'payments', 'hr_departments', 
                               'hr_candidates', 'hr_positions', 'hr_job_offers',
                               'audit_logs', 'attachments'];
BEGIN
  FOREACH tbl IN ARRAY tables_list
  LOOP
    EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', tbl);
    
    EXECUTE format('DROP POLICY IF EXISTS tenant_isolation_policy ON public.%I', tbl);
    
    EXECUTE format('
      CREATE POLICY tenant_isolation_policy ON public.%I
      FOR ALL
      USING (
        current_setting(''app.tenant_id'', true) IS NOT NULL
        AND current_setting(''app.tenant_id'', true) <> ''''
        AND tenant_id = current_setting(''app.tenant_id'', true)::uuid
      )
      WITH CHECK (
        current_setting(''app.tenant_id'', true) IS NOT NULL
        AND current_setting(''app.tenant_id'', true) <> ''''
        AND tenant_id = current_setting(''app.tenant_id'', true)::uuid
      )
    ', tbl);
  END LOOP;
END $$;
