#!/bin/bash

# Get auth token
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@kamarbaca.com",
    "password": "password"
  }' | grep -o '"token":"[^"]*' | cut -d'"' -f4)

echo "Token: $TOKEN"
echo ""

# Test FormData PUT with numeric validation
echo "Testing FormData update with numeric validation..."
curl -X POST http://localhost:8000/api/books/1 \
  -H "Authorization: Bearer $TOKEN" \
  -F "title=Laskar Pelangi Test 2" \
  -F "author=Laskar Pelangi Author" \
  -F "price=75000" \
  -F "stock=50" \
  -F "category_id=1" \
  -F "description=Test description" \
  -F "_method=PUT" \
  2>&1

echo ""
echo "Test completed"
