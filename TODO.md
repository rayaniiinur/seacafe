# TODO List for Adding Food Ordering Features to menu.blade.php

## 1. Update Order Model
- Add fields: user_id, items (JSON), total_price, payment_method, location, status

## 2. Update Orders Migration
- Modify migration to include new fields for multiple items, quantities, etc.

## 3. Create OrderController
- Add methods: addToCart, updateCart (qty, remove), checkout

## 4. Add Routes
- Routes for cart management (add, update, remove) and checkout

## 5. Modify menu.blade.php
- Add "Add to Cart" buttons
- Add cart display section with qty increase/decrease, remove buttons
- Add checkout form with payment methods, location input

## 6. Create Admin Orders View
- Create resources/views/admin/orders/index.blade.php for managing orders

## 7. Test Features
- Test adding to cart, adjusting qty, removing items, checkout
- Ensure orders appear in admin page
