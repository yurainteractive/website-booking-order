# Developer API Contract v1.0
## Website Booking Order System

**Status:** LOCKED  
**Version:** 1.0  
**Date:** 2026-08-13

---

## 1. Overview

Dokumen ini adalah kontrak API untuk Website Booking Order System berbasis React PWA + CodeIgniter 4 REST API.

Dokumen membedakan keputusan yang sudah LOCKED dari detail implementasi. Developer wajib mengikuti contract ini ketika mengimplementasikan frontend maupun backend.

### 1.1 Arsitektur

```text
React PWA
   |
   +-- Public Catalog
   +-- Customer Order
   +-- Admin UI
          |
          | JWT
          v
     CodeIgniter 4 REST API
          |
          v
        MySQL

Setelah order berhasil:
React -> generate pesan -> WhatsApp
```

Customer tidak memerlukan akun/login. Authentication JWT digunakan untuk area admin.

---

# 2. API Convention

## 2.1 Base Path

```text
/api/v1
```

## 2.2 Content Type

```http
Content-Type: application/json
```

## 2.3 Authentication

Endpoint admin menggunakan:

```http
Authorization: Bearer <JWT>
```

## 2.4 JSON Naming

Gunakan `snake_case`.

Contoh:

```json
{
  "customer_name": "Nia",
  "created_at": "2026-08-13T08:30:00+08:00"
}
```

## 2.5 ID

ID entity menggunakan integer.

## 2.6 Enum

Status menggunakan uppercase.

Contoh:

```text
AVAILABLE
SOLD_OUT

PENDING
CONFIRMED
PROCESSING
READY
COMPLETED
CANCELLED
```

---

# 3. Standard Response

## 3.1 Success

```json
{
  "success": true,
  "data": {}
}
```

## 3.2 Error

```json
{
  "success": false,
  "error": {
    "code": "ERROR_CODE",
    "message": "Human readable message",
    "details": {}
  }
}
```

`details` bersifat optional.

---

# 4. HTTP Status Codes

| Status | Penggunaan |
|---|---|
| 200 | Request berhasil |
| 201 | Resource/order berhasil dibuat |
| 401 | Authentication tidak ada/invalid/expired |
| 403 | Auth valid tetapi tidak memiliki permission |
| 404 | Resource tidak ditemukan |
| 409 | Conflict / availability / idempotency |
| 422 | Validation/business input error |
| 500 | Unexpected server error |

---

# 5. Global Error Codes

## Authentication

```text
AUTH_REQUIRED
AUTH_INVALID_TOKEN
AUTH_TOKEN_EXPIRED
AUTH_INVALID_CREDENTIALS
```

## Validation

```text
VALIDATION_ERROR
INVALID_REQUEST
```

## Resource

```text
CATEGORY_NOT_FOUND
MENU_NOT_FOUND
VARIANT_NOT_FOUND
ORDER_NOT_FOUND
```

## Menu / Variant

```text
MENU_UNAVAILABLE
VARIANT_UNAVAILABLE
INVALID_VARIANT
ITEM_SOLD_OUT
```

## Order

```text
ORDER_CREATE_FAILED
IDEMPOTENCY_CONFLICT
INVALID_ORDER_STATUS
```

## Relationship

```text
CATEGORY_HAS_MENUS
MENU_HAS_VARIANTS
MENU_HAS_ORDER_ITEMS
VARIANT_HAS_ORDER_ITEMS
```

---

# 6. Endpoint Map

## Public

```text
GET    /api/v1/categories
GET    /api/v1/menus
GET    /api/v1/menus/{id}
POST   /api/v1/orders
```

## Authentication

```text
POST   /api/v1/auth/login
POST   /api/v1/auth/logout
```

## Admin - Categories

```text
GET    /api/v1/admin/categories
POST   /api/v1/admin/categories
PATCH  /api/v1/admin/categories/{id}
DELETE /api/v1/admin/categories/{id}
```

## Admin - Menus

```text
GET    /api/v1/admin/menus
POST   /api/v1/admin/menus
GET    /api/v1/admin/menus/{id}
PATCH  /api/v1/admin/menus/{id}
DELETE /api/v1/admin/menus/{id}
PATCH  /api/v1/admin/menus/{id}/status
```

## Admin - Variants

```text
POST   /api/v1/admin/menus/{menu_id}/variants
PATCH  /api/v1/admin/variants/{id}
DELETE /api/v1/admin/variants/{id}
PATCH  /api/v1/admin/variants/{id}/status
```

## Admin - Orders

```text
GET    /api/v1/admin/orders
GET    /api/v1/admin/orders/{id}
PATCH  /api/v1/admin/orders/{id}/status
```

---

# 7. Authorization Matrix

| Endpoint | Authentication |
|---|---|
| `GET /categories` | Public |
| `GET /menus` | Public |
| `GET /menus/{id}` | Public |
| `POST /orders` | Public |
| `POST /auth/login` | Public |
| `POST /auth/logout` | JWT |
| `/admin/*` | JWT |

---

# 8. Public Category API

## GET `/api/v1/categories`

Authentication: None.

### Response 200

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Basreng",
      "slug": "basreng",
      "description": "Aneka basreng"
    }
  ]
}
```

### Rules

Public hanya mengembalikan category dengan:

```text
is_active = true
```

Urutan:

```text
sort_order ASC
```

---

# 9. Public Menu API

## GET `/api/v1/menus`

Authentication: None.

### Response 200

```json
{
  "success": true,
  "data": [
    {
      "id": 10,
      "category_id": 2,
      "category_name": "Mochi",
      "name": "Mochi",
      "slug": "mochi",
      "description": "Aneka mochi",
      "image": "/uploads/menus/mochi.webp",
      "status": "AVAILABLE",
      "variants": [
        {
          "id": 101,
          "name": "Durian",
          "description": null,
          "price": 15000,
          "status": "AVAILABLE"
        }
      ]
    }
  ]
}
```

### Rules

Hanya menu:

```text
menu.is_active = true
```

dan variant:

```text
variant.is_active = true
```

yang ditampilkan.

Status `SOLD_OUT` tetap dikirim agar frontend dapat menampilkan item sebagai tidak tersedia.

---

# 10. Menu Detail API

## GET `/api/v1/menus/{id}`

Authentication: None.

Success:

```text
200 OK
```

Jika tidak ditemukan:

```text
404 Not Found
```

```json
{
  "success": false,
  "error": {
    "code": "MENU_NOT_FOUND",
    "message": "Menu tidak ditemukan."
  }
}
```

---

# 11. Customer Order API

## POST `/api/v1/orders`

Authentication: None.

### Headers

```http
Content-Type: application/json
Idempotency-Key: <UUID>
```

### Request

```json
{
  "customer": {
    "name": "Nia",
    "phone": "08575744567"
  },
  "recipient": {
    "same_as_wa": true,
    "phone": null
  },
  "delivery": {
    "type": "MAXIM",
    "address": "Jl. Tg Satu",
    "address_note": "Dekat masjid"
  },
  "payment_method": "COD",
  "items": [
    {
      "menu_id": 10,
      "variant_id": 101,
      "quantity": 1
    }
  ]
}
```

## 11.1 Request Fields

| Field | Type | Required | Rule |
|---|---|---:|---|
| `customer.name` | string | YES | Valid customer name |
| `customer.phone` | string | YES | Customer WhatsApp/phone |
| `recipient.same_as_wa` | boolean | YES | Determines recipient phone behavior |
| `recipient.phone` | string/null | Conditional | Required when `same_as_wa=false` |
| `delivery.type` | enum | YES | Must use configured delivery enum |
| `delivery.address` | string | YES | Delivery address |
| `delivery.address_note` | string/null | NO | Optional note |
| `payment_method` | enum | YES | Must use configured payment enum |
| `items` | array | YES | At least 1 item |
| `items[].menu_id` | integer | YES | Existing menu |
| `items[].variant_id` | integer/null | Conditional | Valid variant when applicable |
| `items[].quantity` | integer | YES | `>= 1` |
| `Idempotency-Key` | UUID/string | YES | Used to prevent duplicate order |

---

# 12. Customer Identity Rule

Customer identifier is the customer's phone/WhatsApp number.

The same phone number is allowed to create multiple orders.

Example:

```text
Customer #1
   |
   +-- Order #100
   +-- Order #1532
   +-- Order #1801
```

Backend behavior:

```text
Find customer by phone
        |
        +-- found -> reuse customer_id
        |
        +-- not found -> create customer
```

The phone number being unique for the customer table does NOT mean a customer can only order once.

---

# 13. Recipient Rule

## Same as WhatsApp

```json
{
  "same_as_wa": true,
  "phone": null
}
```

No additional recipient phone is required.

## Different number

```json
{
  "same_as_wa": false,
  "phone": "081234567890"
}
```

## Invalid

```json
{
  "same_as_wa": false,
  "phone": null
}
```

Returns:

```text
422 Unprocessable Entity
```

Recommended error:

```json
{
  "success": false,
  "error": {
    "code": "RECIPIENT_PHONE_REQUIRED",
    "message": "Nomor HP tujuan wajib diisi."
  }
}
```

---

# 14. Order Item Validation

Backend must verify, in order:

```text
menu exists
    |
menu active
    |
menu available
    |
variant valid
    |
variant belongs to menu
    |
variant active
    |
variant available
```

Invalid item must prevent order creation.

---

# 15. Price Rule

Client must NOT send authoritative price.

Do not trust:

```json
{
  "menu_id": 10,
  "variant_id": 101,
  "quantity": 1,
  "price": 10000
}
```

Instead:

```json
{
  "menu_id": 10,
  "variant_id": 101,
  "quantity": 1
}
```

Backend obtains price from database and calculates:

```text
price × quantity = subtotal
```

Backend/database is the source of truth for price.

---

# 16. Database Transaction Rule

Order creation must use a database transaction.

Conceptual flow:

```text
BEGIN TRANSACTION
       |
       +-- validate request
       +-- validate menu/variant
       +-- validate availability
       +-- find/create customer
       +-- create order
       +-- create order_items
       +-- calculate total
       |
     COMMIT
```

If any step fails:

```text
ROLLBACK
```

Partial order data must not remain in the database.

---

# 17. Sold Out Rule

If an item is sold out/unavailable during order creation:

```text
409 Conflict
```

Example:

```json
{
  "success": false,
  "error": {
    "code": "ITEM_SOLD_OUT",
    "message": "Beberapa item sudah habis.",
    "items": [
      {
        "menu_id": 30,
        "variant_id": null,
        "name": "Basreng"
      }
    ]
  }
}
```

No order is created.

---

# 18. Successful Order Response

```text
201 Created
```

Example:

```json
{
  "success": true,
  "data": {
    "order": {
      "id": 1532,
      "display_number": "#1532-Nia",
      "status": "PENDING",
      "customer": {
        "name": "Nia",
        "phone": "08575744567"
      },
      "recipient": {
        "same_as_wa": true,
        "phone": null
      },
      "delivery": {
        "type": "MAXIM",
        "address": "Jl. Tg Satu",
        "address_note": "Dekat masjid"
      },
      "payment_method": "COD",
      "items": [
        {
          "menu_id": 10,
          "variant_id": 101,
          "menu_name": "Mochi",
          "variant_name": "Durian",
          "price": 15000,
          "quantity": 1,
          "subtotal": 15000
        }
      ],
      "total_amount": 15000,
      "created_at": "2026-08-13T08:30:00+08:00"
    }
  }
}
```

---

# 19. Idempotency

`Idempotency-Key` is request metadata and belongs in the HTTP header.

Example:

```http
Idempotency-Key: 550e8400-e29b-41d4-a716-446655440000
```

If the same key is submitted again:

```text
same key
   |
   +-- do not create another order
   |
   +-- return the existing result
```

This protects against:

```text
double click
network retry
browser retry
```

---

# 20. WhatsApp Handoff

The API does NOT send the WhatsApp message.

Flow:

```text
React
  |
  +-- POST /orders
  |
  +-- API returns 201
  |
  +-- React generates WhatsApp message
  |
  +-- React opens WhatsApp
```

Therefore an issue opening WhatsApp does not roll back an already-created order.

---

# 21. Authentication API

## POST `/api/v1/auth/login`

### Request

```json
{
  "email": "admin@example.com",
  "password": "********"
}
```

### Success

```text
200 OK
```

```json
{
  "success": true,
  "data": {
    "token": "<JWT>",
    "admin": {
      "id": 1,
      "name": "Admin",
      "email": "admin@example.com",
      "role": "ADMIN"
    }
  }
}
```

Invalid credentials:

```text
401 Unauthorized
```

---

# 22. Logout API

## POST `/api/v1/auth/logout`

Authentication:

```http
Authorization: Bearer <JWT>
```

The exact JWT invalidation/blacklist implementation is an implementation detail unless separately specified.

---

# 23. Admin Category API

All endpoints require JWT.

```text
GET    /api/v1/admin/categories
POST   /api/v1/admin/categories
PATCH  /api/v1/admin/categories/{id}
DELETE /api/v1/admin/categories/{id}
```

Example create:

```json
{
  "name": "Mochi",
  "slug": "mochi",
  "description": "Aneka mochi",
  "sort_order": 2,
  "is_active": true
}
```

---

# 24. Admin Menu API

All endpoints require JWT.

```text
GET    /api/v1/admin/menus
POST   /api/v1/admin/menus
GET    /api/v1/admin/menus/{id}
PATCH  /api/v1/admin/menus/{id}
DELETE /api/v1/admin/menus/{id}
PATCH  /api/v1/admin/menus/{id}/status
```

Example:

```json
{
  "category_id": 2,
  "name": "Mochi",
  "slug": "mochi",
  "description": "Aneka mochi",
  "image": "/uploads/menus/mochi.webp",
  "status": "AVAILABLE",
  "is_active": true,
  "sort_order": 1
}
```

---

# 25. Admin Variant API

Create:

```http
POST /api/v1/admin/menus/{menu_id}/variants
```

```json
{
  "name": "Durian",
  "description": null,
  "price": 15000,
  "status": "AVAILABLE",
  "is_active": true,
  "sort_order": 1
}
```

Update:

```http
PATCH /api/v1/admin/variants/{id}
```

Status:

```http
PATCH /api/v1/admin/variants/{id}/status
```

Delete:

```http
DELETE /api/v1/admin/variants/{id}
```

---

# 26. Admin Order API

## List

```http
GET /api/v1/admin/orders
```

## Detail

```http
GET /api/v1/admin/orders/{id}
```

## Update status

```http
PATCH /api/v1/admin/orders/{id}/status
```

Request:

```json
{
  "status": "PROCESSING"
}
```

---

# 27. Admin Pagination

List endpoints support pagination.

Example:

```http
GET /api/v1/admin/orders?page=1&per_page=20
```

Response:

```json
{
  "success": true,
  "data": {
    "items": [],
    "pagination": {
      "page": 1,
      "per_page": 20,
      "total": 1532,
      "total_pages": 77
    }
  }
}
```

---

# 28. Admin Order Search and Filter

Search:

```http
GET /api/v1/admin/orders?search=Nia
```

Search may cover:

```text
order id
display/order number
customer name
customer phone
```

Status filter:

```http
GET /api/v1/admin/orders?status=PROCESSING
```

Pagination and filtering may be combined:

```http
GET /api/v1/admin/orders?status=READY&search=Nia&page=2&per_page=20
```

---

# 29. Entity Lifecycle / Delete Rules

Use the following conceptual distinction:

```text
DELETE
    |
    +-- actual entity deletion where safe

is_active = false
    |
    +-- entity disabled / no longer exposed

SOLD_OUT
    |
    +-- temporarily unavailable for ordering
```

Foreign-key/data-history constraints must be respected.

An entity referenced by historical order data must not be blindly deleted if doing so would break order history or database integrity.

---

# 30. Order Status

Final status enum:

```text
PENDING
CONFIRMED
PROCESSING
READY
COMPLETED
CANCELLED
```

Normal flow:

```text
PENDING
   |
   v
CONFIRMED
   |
   v
PROCESSING
   |
   v
READY
   |
   v
COMPLETED
```

Cancellation is an exception state:

```text
PENDING      -> CANCELLED
CONFIRMED    -> CANCELLED
PROCESSING   -> CANCELLED
READY        -> CANCELLED
```

Important:

Status is NOT forward-only.

A status that has already advanced may be moved backward.

Example:

```text
READY
  |
  v
PROCESSING
  |
  v
CONFIRMED
```

This is allowed by the current contract.

The exact rule for `COMPLETED -> CANCELLED` is intentionally left as a business-rule decision for a later stage.

---

# 31. Implementation Boundary

## Frontend React PWA

Responsible for:

```text
catalog display
cart state
customer form
client-side validation for UX
calling REST API
displaying API validation errors
generating WhatsApp message
opening WhatsApp
admin UI
```

Client-side validation is UX support only. Backend validation remains authoritative.

## Backend CI4

Responsible for:

```text
authentication
authorization
validation
business rules
customer lookup/creation
menu/variant availability
price calculation
order creation
order_items creation
transactions
idempotency
API response
```

## Database

Responsible for persistent source of truth:

```text
categories
menus
variants
customers
orders
order_items
admins
```

---

# 32. Developer Rules

1. Never trust price sent by the frontend.
2. Never trust availability sent by the frontend.
3. Never create an order without backend validation.
4. Never partially create an order outside a transaction.
5. Never create duplicate orders for the same valid idempotency key.
6. Customer phone may identify an existing customer, but does not prevent repeat orders.
7. Customer does not require login.
8. Admin endpoints require JWT Bearer authentication.
9. `SOLD_OUT` must be validated again at order creation.
10. Historical order data must remain consistent even when catalog data changes.
11. Public API should not expose inactive catalog entities.
12. WhatsApp handoff happens after successful order creation on the frontend.

---

# 33. LOCKED Decisions

The following are considered locked for API Contract v1.0:

- REST API versioning uses `/api/v1`.
- React PWA is the customer/admin frontend.
- CodeIgniter 4 is the backend API.
- Customer does not need login.
- Admin uses JWT.
- JWT is sent using `Authorization: Bearer <token>`.
- Customer phone/WhatsApp is the customer identifier.
- The same customer may create multiple orders.
- Backend is the source of truth for price.
- Backend validates availability.
- Order creation uses a database transaction.
- Idempotency is supported for order creation.
- WhatsApp handoff occurs from the frontend after successful order creation.
- Order status includes `PENDING`, `CONFIRMED`, `PROCESSING`, `READY`, `COMPLETED`, and `CANCELLED`.
- Normal status flow is PENDING -> CONFIRMED -> PROCESSING -> READY -> COMPLETED.
- Status may move backward.
- `CANCELLED` is an exception state.
- Public catalog only exposes active entities.
- `SOLD_OUT` is distinct from inactive/deleted catalog data.

---

# 34. Items Intentionally Not Locked

The following should not be inferred as final requirements until separately decided:

- Exact delivery enum values beyond the examples currently used.
- Exact payment-method enum values beyond the examples currently used.
- JWT expiration duration.
- JWT refresh-token strategy.
- JWT blacklist/revocation implementation.
- Exact password hashing configuration.
- Exact upload/storage implementation.
- Exact image URL strategy/CDN.
- Exact cancellation rule after `COMPLETED`.
- Exact role/permission granularity beyond the current admin role.
- Exact rate limiting policy.
- Exact CORS configuration.
- Exact API caching strategy.

These are implementation/design decisions for later discussion.

---

# 35. Version History

## v1.0 — 2026-08-13

Initial locked Developer API Contract.

Major locked decisions:

- REST `/api/v1`
- Public catalog endpoints
- Customer order endpoint
- Admin JWT authentication
- Admin CRUD endpoints
- Backend price authority
- Database transaction for order creation
- Idempotency
- WhatsApp frontend handoff
- Order status including `CANCELLED`
- Reversible order status
