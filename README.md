# MERP System Documentation

This repository is governed by the official MERP specification.

## Single Source of Truth
The official and final approved documentation for this system is:
**[MERP.1.2026.md](docs/MERP.1.2026.md)**

All development, architecture, and design decisions must strictly adhere to the standards defined in the above document.

### Key Standards:
- **Database**: PostgreSQL with mandatory Row-Level Security (RLS).
- **Tenant Isolation**: Strict use of `tenant_id` column.
- **Design System**: 8px grid system with locked design tokens.

---
*Authorized by: Abdullah Saad, CEO MERP Company*
