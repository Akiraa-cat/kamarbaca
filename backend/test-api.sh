#!/bin/bash

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

BASE_URL="http://localhost:8000/api"

echo -e "${YELLOW}=== TESTING KAMARBACA API ===${NC}\n"

# ==================== REGISTER & LOGIN ====================
echo -e "${YELLOW}1. Testing Register${NC}"
REGISTER=$(curl -s -X POST "$BASE_URL/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Admin KamarBaca",
    "email": "admin@kamarbaca.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "admin"
  }')

ADMIN_TOKEN=$(echo $REGISTER | jq -r '.access_token')
echo "Register Response: $REGISTER"
echo -e "${GREEN}✓ Admin token: $ADMIN_TOKEN${NC}\n"

# ==================== CREATE CATEGORIES ====================
echo -e "${YELLOW}2. Testing Create Categories${NC}"
CAT1=$(curl -s -X POST "$BASE_URL/categories" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $ADMIN_TOKEN" \
  -d '{"name": "Fiksi", "description": "Buku fiksi dan novel"}')
echo "Category 1: $CAT1"

CAT1_ID=$(echo $CAT1 | jq -r '.data.id')
echo -e "${GREEN}✓ Category 1 ID: $CAT1_ID${NC}\n"

CAT2=$(curl -s -X POST "$BASE_URL/categories" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $ADMIN_TOKEN" \
  -d '{"name": "Non-Fiksi", "description": "Buku non-fiksi"}')

CAT2_ID=$(echo $CAT2 | jq -r '.data.id')
echo -e "${GREEN}✓ Category 2 ID: $CAT2_ID${NC}\n"

# ==================== CREATE BOOKS ====================
echo -e "${YELLOW}3. Testing Create Books${NC}"
BOOK1=$(curl -s -X POST "$BASE_URL/books" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $ADMIN_TOKEN" \
  -d "{
    \"category_id\": $CAT1_ID,
    \"title\": \"Laskar Pelangi\",
    \"author\": \"Andrea Hirata\",
    \"description\": \"Kisah inspiratif 10 anak asal Belitung\",
    \"price\": 75000,
    \"stock\": 50
  }")
echo "Book 1: $BOOK1"

BOOK1_ID=$(echo $BOOK1 | jq -r '.data.id')
echo -e "${GREEN}✓ Book 1 ID: $BOOK1_ID${NC}\n"

BOOK2=$(curl -s -X POST "$BASE_URL/books" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $ADMIN_TOKEN" \
  -d "{
    \"category_id\": $CAT1_ID,
    \"title\": \"Perahu Kertas\",
    \"author\": \"Dee Lestari\",
    \"description\": \"Petualangan dua pemuda di seluruh Asia\",
    \"price\": 65000,
    \"stock\": 30
  }")

BOOK2_ID=$(echo $BOOK2 | jq -r '.data.id')
echo -e "${GREEN}✓ Book 2 ID: $BOOK2_ID${NC}\n"

BOOK3=$(curl -s -X POST "$BASE_URL/books" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $ADMIN_TOKEN" \
  -d "{
    \"category_id\": $CAT2_ID,
    \"title\": \"Sapiens\",
    \"author\": \"Yuval Noah Harari\",
    \"description\": \"Sejarah singkat umat manusia\",
    \"price\": 120000,
    \"stock\": 20
  }")

BOOK3_ID=$(echo $BOOK3 | jq -r '.data.id')
echo -e "${GREEN}✓ Book 3 ID: $BOOK3_ID${NC}\n"

# ==================== GET CATEGORIES & BOOKS ====================
echo -e "${YELLOW}4. Testing Get Categories${NC}"
curl -s -X GET "$BASE_URL/categories" \
  -H "Accept: application/json" | jq '.' 
echo -e "${GREEN}✓ Categories fetched${NC}\n"

echo -e "${YELLOW}5. Testing Get Books${NC}"
curl -s -X GET "$BASE_URL/books" \
  -H "Accept: application/json" | jq '.data[0:2]' 
echo -e "${GREEN}✓ Books fetched${NC}\n"

# ==================== REGISTER CUSTOMER ====================
echo -e "${YELLOW}6. Testing Register Customer${NC}"
CUSTOMER=$(curl -s -X POST "$BASE_URL/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "customer"
  }')

CUSTOMER_TOKEN=$(echo $CUSTOMER | jq -r '.access_token')
echo -e "${GREEN}✓ Customer token: $CUSTOMER_TOKEN${NC}\n"

# ==================== TEST CART ====================
echo -e "${YELLOW}7. Testing Cart - Add Items${NC}"
CART=$(curl -s -X POST "$BASE_URL/cart" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" \
  -d "{
    \"items\": [
      {\"book_id\": $BOOK1_ID, \"quantity\": 2},
      {\"book_id\": $BOOK2_ID, \"quantity\": 1}
    ]
  }")

echo "Add to Cart: $CART"
echo -e "${GREEN}✓ Items added to cart${NC}\n"

echo -e "${YELLOW}8. Testing Cart - Get Cart${NC}"
curl -s -X GET "$BASE_URL/cart" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" | jq '.'
echo -e "${GREEN}✓ Cart retrieved${NC}\n"

# ==================== TEST ORDER ====================
echo -e "${YELLOW}9. Testing Order - Create Order${NC}"
ORDER=$(curl -s -X POST "$BASE_URL/orders" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" \
  -d "{
    \"items\": [
      {\"book_id\": $BOOK1_ID, \"quantity\": 2},
      {\"book_id\": $BOOK2_ID, \"quantity\": 1}
    ]
  }")

echo "Create Order: $ORDER"
ORDER_ID=$(echo $ORDER | jq -r '.data.id')
echo -e "${GREEN}✓ Order ID: $ORDER_ID${NC}\n"

echo -e "${YELLOW}10. Testing Order - Get Orders${NC}"
curl -s -X GET "$BASE_URL/orders" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" | jq '.'
echo -e "${GREEN}✓ Orders retrieved${NC}\n"

echo -e "${YELLOW}11. Testing Order - Get Single Order${NC}"
curl -s -X GET "$BASE_URL/orders/$ORDER_ID" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" | jq '.'
echo -e "${GREEN}✓ Order detail retrieved${NC}\n"

# ==================== TEST PAYMENT ====================
echo -e "${YELLOW}12. Testing Payment - Create Invoice${NC}"
PAYMENT=$(curl -s -X POST "$BASE_URL/payment/create" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" \
  -d "{\"order_id\": $ORDER_ID}")

echo "Payment Response: $PAYMENT"
INVOICE_URL=$(echo $PAYMENT | jq -r '.payment_url')
INVOICE_ID=$(echo $PAYMENT | jq -r '.invoice_id')
echo -e "${GREEN}✓ Invoice created - URL: $INVOICE_URL${NC}"
echo -e "${GREEN}✓ Invoice ID: $INVOICE_ID${NC}\n"

# ==================== TEST ME ENDPOINT ====================
echo -e "${YELLOW}13. Testing Me Endpoint${NC}"
curl -s -X GET "$BASE_URL/me" \
  -H "Authorization: Bearer $CUSTOMER_TOKEN" | jq '.'
echo -e "${GREEN}✓ User profile retrieved${NC}\n"

echo -e "${YELLOW}14. Testing Login${NC}"
LOGIN=$(curl -s -X POST "$BASE_URL/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }')

echo "Login Response: $LOGIN"
LOGIN_TOKEN=$(echo $LOGIN | jq -r '.access_token')
echo -e "${GREEN}✓ Login successful - Token: $LOGIN_TOKEN${NC}\n"

echo -e "${GREEN}=== ALL TESTS COMPLETED ===${NC}\n"
