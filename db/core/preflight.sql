-- db/core/preflight.sql
-- Fail-fast preflight checks (must abort on any violation)

DO $$
BEGIN
  -- pgcrypto availability (must exist in available extensions)
  IF NOT EXISTS (SELECT 1 FROM pg_available_extensions WHERE name = 'pgcrypto') THEN
    RAISE EXCEPTION 'CRITICAL: pgcrypto is not available on this PostgreSQL instance.';
  END IF;

  -- Current user must NOT be superuser
  IF EXISTS (SELECT 1 FROM pg_user WHERE usename = current_user AND usesuper = true) THEN
    RAISE EXCEPTION 'CRITICAL: current_user=% is superuser. Aborting.', current_user;
  END IF;

  -- Current user must NOT have BYPASSRLS
  IF EXISTS (SELECT 1 FROM pg_user WHERE usename = current_user AND usebypassrls = true) THEN
    RAISE EXCEPTION 'CRITICAL: current_user=% has BYPASSRLS. Aborting.', current_user;
  END IF;

  -- row_security must be ON (enforce RLS policies)
  IF current_setting('row_security', true) IS DISTINCT FROM 'on' THEN
    RAISE EXCEPTION 'CRITICAL: row_security is %, expected on. Aborting.', current_setting('row_security', true);
  END IF;
END $$;
