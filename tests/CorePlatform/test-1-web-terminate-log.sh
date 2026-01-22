#!/bin/bash

# Test 1: Web terminate() Log Verification
# Objective: Verify that TenantMiddleware logs RESET execution after each protected request

set -e

echo "=========================================="
echo "Test 1: Web terminate() Log Verification"
echo "=========================================="
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
LOG_FILE="storage/logs/laravel.log"
EXPECTED_LOG="[CorePlatform][TenantMiddleware] Tenant context RESET executed"
TEST_ROUTE="/dashboard"

echo "📋 Test Configuration:"
echo "  - Log File: $LOG_FILE"
echo "  - Expected Log: $EXPECTED_LOG"
echo "  - Test Route: $TEST_ROUTE"
echo ""

# Step 1: Check if log file exists
echo "Step 1: Checking log file..."
if [ ! -f "$LOG_FILE" ]; then
    echo -e "${YELLOW}⚠️  Log file does not exist yet. Creating...${NC}"
    mkdir -p storage/logs
    touch "$LOG_FILE"
fi
echo -e "${GREEN}✅ Log file exists${NC}"
echo ""

# Step 2: Clear existing logs (optional)
echo "Step 2: Clearing existing logs..."
read -p "Clear existing logs? (y/n): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    > "$LOG_FILE"
    echo -e "${GREEN}✅ Logs cleared${NC}"
else
    echo -e "${YELLOW}⚠️  Keeping existing logs${NC}"
fi
echo ""

# Step 3: Make a request to protected route
echo "Step 3: Making request to protected route..."
echo "  URL: http://localhost:8000$TEST_ROUTE"
echo ""
echo "  Please open your browser and visit:"
echo -e "  ${YELLOW}http://localhost:8000$TEST_ROUTE${NC}"
echo ""
echo "  Or use curl:"
echo -e "  ${YELLOW}curl -I http://localhost:8000$TEST_ROUTE${NC}"
echo ""
read -p "Press Enter after making the request..."
echo ""

# Step 4: Check for log entry
echo "Step 4: Checking for log entry..."
if grep -q "$EXPECTED_LOG" "$LOG_FILE"; then
    echo -e "${GREEN}✅ PASS: Log entry found!${NC}"
    echo ""
    echo "Log entries:"
    grep "$EXPECTED_LOG" "$LOG_FILE" | tail -5
    echo ""
    
    # Check for tenant_id in log
    if grep "$EXPECTED_LOG" "$LOG_FILE" | grep -q "tenant_id"; then
        echo -e "${GREEN}✅ tenant_id present in log${NC}"
    else
        echo -e "${YELLOW}⚠️  tenant_id not present (may be null for unauthenticated requests)${NC}"
    fi
    
    # Check for request_id in log
    if grep "$EXPECTED_LOG" "$LOG_FILE" | grep -q "request_id"; then
        echo -e "${GREEN}✅ request_id present in log${NC}"
    else
        echo -e "${YELLOW}⚠️  request_id not present${NC}"
    fi
    
    echo ""
    echo -e "${GREEN}=========================================="
    echo "Test 1: PASSED ✅"
    echo "==========================================${NC}"
    exit 0
else
    echo -e "${RED}❌ FAIL: Log entry not found!${NC}"
    echo ""
    echo "Expected log entry:"
    echo "  $EXPECTED_LOG"
    echo ""
    echo "Last 10 lines of log file:"
    tail -10 "$LOG_FILE"
    echo ""
    echo -e "${RED}=========================================="
    echo "Test 1: FAILED ❌"
    echo "==========================================${NC}"
    exit 1
fi
