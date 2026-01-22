#!/bin/bash

# Test 2: API JSON Responses Verification
# Objective: Verify that TenantMiddleware returns JSON (not HTML redirect) for API requests

set -e

echo "=============================================="
echo "Test 2: API JSON Responses Verification"
echo "=============================================="
echo ""

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
BASE_URL="http://localhost:8000"
API_ENDPOINT="/api/users"
TEMP_FILE="/tmp/api_response.txt"

echo "📋 Test Configuration:"
echo "  - Base URL: $BASE_URL"
echo "  - API Endpoint: $API_ENDPOINT"
echo ""

# Test 2.1: Unauthenticated Request (401 JSON)
echo "=========================================="
echo "Test 2.1: Unauthenticated Request"
echo "=========================================="
echo ""

echo "Making unauthenticated API request..."
HTTP_CODE=$(curl -s -o "$TEMP_FILE" -w "%{http_code}" \
    -H "Accept: application/json" \
    "$BASE_URL$API_ENDPOINT")

echo "  HTTP Status Code: $HTTP_CODE"
echo ""

# Check HTTP status code
if [ "$HTTP_CODE" == "401" ]; then
    echo -e "${GREEN}✅ PASS: HTTP 401 Unauthorized${NC}"
else
    echo -e "${RED}❌ FAIL: Expected 401, got $HTTP_CODE${NC}"
fi
echo ""

# Check response is JSON
echo "Response body:"
cat "$TEMP_FILE"
echo ""
echo ""

if grep -q '"message"' "$TEMP_FILE" && grep -q '"status"' "$TEMP_FILE"; then
    echo -e "${GREEN}✅ PASS: Response is JSON${NC}"
else
    echo -e "${RED}❌ FAIL: Response is not JSON${NC}"
fi
echo ""

# Check for redirect HTML (should NOT exist)
if grep -qi "<html" "$TEMP_FILE" || grep -qi "redirect" "$TEMP_FILE"; then
    echo -e "${RED}❌ FAIL: Response contains HTML/redirect${NC}"
else
    echo -e "${GREEN}✅ PASS: No HTML redirect in response${NC}"
fi
echo ""

# Check for expected message
if grep -qi "unauthenticated" "$TEMP_FILE"; then
    echo -e "${GREEN}✅ PASS: Contains 'Unauthenticated' message${NC}"
else
    echo -e "${YELLOW}⚠️  WARNING: Does not contain 'Unauthenticated' message${NC}"
fi
echo ""

# Test 2.2: Missing Tenant (403 JSON)
echo "=========================================="
echo "Test 2.2: Missing Tenant (403 JSON)"
echo "=========================================="
echo ""

echo "⚠️  This test requires a valid Bearer token for a user WITHOUT tenant_id"
echo ""
echo "To test manually:"
echo ""
echo "1. Create a user without tenant_id in database:"
echo "   INSERT INTO users (name, email, password, tenant_id) VALUES"
echo "   ('Test User', 'test@example.com', '\$2y\$10\$...', NULL);"
echo ""
echo "2. Generate token for this user (via Sanctum/Passport)"
echo ""
echo "3. Run curl command:"
echo "   curl -H 'Authorization: Bearer YOUR_TOKEN' \\"
echo "        -H 'Accept: application/json' \\"
echo "        $BASE_URL$API_ENDPOINT"
echo ""
echo "Expected response:"
echo "   HTTP 403"
echo "   {\"message\": \"No tenant associated with this user\", \"status\": 403}"
echo ""

read -p "Have you tested this scenario manually? (y/n): " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo -e "${GREEN}✅ Manual test completed${NC}"
else
    echo -e "${YELLOW}⚠️  Manual test skipped${NC}"
fi
echo ""

# Summary
echo "=========================================="
echo "Test 2: Summary"
echo "=========================================="
echo ""

if [ "$HTTP_CODE" == "401" ] && grep -q '"message"' "$TEMP_FILE"; then
    echo -e "${GREEN}✅ Test 2.1: PASSED (401 JSON)${NC}"
    echo -e "${YELLOW}⚠️  Test 2.2: MANUAL VERIFICATION REQUIRED (403 JSON)${NC}"
    echo ""
    echo -e "${GREEN}=========================================="
    echo "Test 2: PARTIALLY PASSED ✅"
    echo "==========================================${NC}"
    exit 0
else
    echo -e "${RED}❌ Test 2.1: FAILED${NC}"
    echo ""
    echo -e "${RED}=========================================="
    echo "Test 2: FAILED ❌"
    echo "==========================================${NC}"
    exit 1
fi
