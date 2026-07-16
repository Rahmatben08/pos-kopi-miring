#!/bin/bash
# Script pengujian cross-role access POS Kopi Miring

BASE_URL="http://localhost:8000"
TOTAL_PASS=0
TOTAL_FAIL=0

echo "================================================="
echo " POS KOPI MIRING - CROSS ROLE TESTING SCRIPT"
echo "================================================="

# Hapus cookie lama
rm -f cookies_*.txt

# Fungsi login dan ambil session cookie
login() {
  local EMAIL=$1
  local PASS=$2
  
  echo "Login sebagai: $EMAIL"
  curl -s -c "cookies_${EMAIL}.txt" -X POST "${BASE_URL}/login" \
    -H "Accept: application/json" \
    -H "Content-Type: application/json" \
    -d "{\"email\":\"${EMAIL}\",\"password\":\"${PASS}\"}" > /dev/null
}

# Login untuk semua role
login "superadmin@kopimiring.com" "password"
login "admin@kopimiring.com" "password"
login "manager@kopimiring.com" "password"
login "seller@kopimiring.com" "password"
login "produksi@kopimiring.com" "password"

echo ""
echo "Mulai Pengujian Endpoint..."
echo "-------------------------------------------------"

# Fungsi test akses
test_access() {
  local EMAIL=$1
  local ENDPOINT=$2
  local EXPECTED_CODE=$3
  
  ACTUAL_CODE=$(curl -s -o /dev/null -w "%{http_code}" \
    -H "Accept: application/json" \
    -b "cookies_${EMAIL}.txt" \
    "${BASE_URL}${ENDPOINT}")
  
  if [ "$ACTUAL_CODE" == "$EXPECTED_CODE" ]; then
    echo "✅ PASS: [$EMAIL] akses $ENDPOINT → $ACTUAL_CODE"
    TOTAL_PASS=$((TOTAL_PASS+1))
  else
    echo "❌ FAIL: [$EMAIL] akses $ENDPOINT → Expected $EXPECTED_CODE, Got $ACTUAL_CODE"
    TOTAL_FAIL=$((TOTAL_FAIL+1))
  fi
}

# 1. SUPER ADMIN ONLY ROUTES (/admin/users)
test_access "superadmin@kopimiring.com" "/admin/users" "200"
test_access "admin@kopimiring.com" "/admin/users" "403"
test_access "manager@kopimiring.com" "/admin/users" "403"
test_access "seller@kopimiring.com" "/admin/users" "403"
test_access "produksi@kopimiring.com" "/admin/users" "403"

# 2. SHARED ADMIN ROUTES (/admin/sales)
test_access "superadmin@kopimiring.com" "/admin/sales" "200"
test_access "admin@kopimiring.com" "/admin/sales" "200"
test_access "manager@kopimiring.com" "/admin/sales" "403"
test_access "seller@kopimiring.com" "/admin/sales" "403"
test_access "produksi@kopimiring.com" "/admin/sales" "403"

# 3. MANAGER ROUTES (/manager/dashboard)
test_access "superadmin@kopimiring.com" "/manager/dashboard" "403"
test_access "admin@kopimiring.com" "/manager/dashboard" "403"
test_access "manager@kopimiring.com" "/manager/dashboard" "200"
test_access "seller@kopimiring.com" "/manager/dashboard" "403"
test_access "produksi@kopimiring.com" "/manager/dashboard" "403"

# 4. SELLER ROUTES (/seller/sales/create)
test_access "superadmin@kopimiring.com" "/seller/sales/create" "403"
test_access "admin@kopimiring.com" "/seller/sales/create" "403"
test_access "manager@kopimiring.com" "/seller/sales/create" "403"
test_access "seller@kopimiring.com" "/seller/sales/create" "200"
test_access "produksi@kopimiring.com" "/seller/sales/create" "403"

# 5. PRODUKSI ROUTES (/production/batch)
test_access "superadmin@kopimiring.com" "/production/batch" "403"
test_access "admin@kopimiring.com" "/production/batch" "403"
test_access "manager@kopimiring.com" "/production/batch" "403"
test_access "seller@kopimiring.com" "/production/batch" "403"
test_access "produksi@kopimiring.com" "/production/batch" "200"

echo "-------------------------------------------------"
echo "SUMMARY:"
echo "✅ TOTAL PASS: $TOTAL_PASS"
echo "❌ TOTAL FAIL: $TOTAL_FAIL"

if [ "$TOTAL_FAIL" -gt 0 ]; then
  exit 1
else
  exit 0
fi
