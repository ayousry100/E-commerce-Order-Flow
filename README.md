# E-commerce Order Flow

A simplified but production-ready E-commerce Order Flow module built with Laravel 12. This system supports cart management, checkout (Cash on Delivery), and admin refund features, following Clean Architecture and SOLID principles.

## 🏗️ Architecture & Design Principles

### High-Level Architecture
- **Controllers**: Handle HTTP requests and responses (API Layer).
- **Requests**: Use Laravel Form Requests for input validation.
- **Services**: Contain core business logic (Domain Layer).
- **Models**: Represent data entities and relationships (Data Layer).
- **Service Interfaces**: Define contracts for services to ensure decoupling (DIP).

### SOLID Principles Applied
- **SRP (Single Responsibility Principle)**: Separate services for Cart, Order, and Refund logic.
- **OCP (Open/Closed Principle)**: Logic is open for extension through interfaces but closed for modification.
- **DIP (Dependency Inversion Principle)**: Controllers depend on Service Interfaces, not implementations.

### Justification of Design Decisions
- **Session-based Cart**: Uses a combination of Laravel sessions and a persistent `cart_items` table. Clients can provide an `X-Session-ID` header for stateless API interactions.
- **Single Transaction Checkout**: All operations (Order creation, item recording, stock reduction) are wrapped in a DB transaction to ensure integrity.
- **No Partial Refunds**: To keep the system simple as per requirements.
- **Simple Concurrency**: Uses `lockForUpdate()` during checkout and refund to prevent stock over-allocation.

## 💾 Database Design

- **Products**: Stores inventory with `stock_quantity`.
- **CartItems**: Temporary storage for user selections, linked by `session_id`.
- **Orders**: Tracks order lifecycle (pending -> completed -> refunded).
- **OrderItems**: Snapshot of product price and quantity at time of purchase.

## 🚀 Setup Instructions

1. **Prerequisites**: PHP 8.2+, Composer, MySQL.
2. **Install Dependencies**:
   ```bash
   composer install
   ```
3. **Configure Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Update `DB_*` settings in `.env` to match your MySQL setup.*
4. **Database Migration & Seeding**:
   ```bash
   php artisan migrate --seed
   ```
5. **Run the Application**:
   ```bash
   php artisan serve
   ```
6. **Generate API Documentation**:
   ```bash
   php artisan l5-swagger:generate
   ```

## 🧪 Testing

The system includes comprehensive feature tests for all core business logic.

To run tests:
```bash
php artisan test
```

Tests cover:
- Product listing.
- Cart addition (with stock validation).
- Checkout process (transactional integrity and stock reduction).
- Admin refund (stock restoration and double-refund prevention).

## 📖 API Documentation (Swagger)

Once the application is running, you can access the Swagger UI at:
`http://localhost:8000/api/documentation`

### Example API Usage

#### 1. List Products
`GET /api/products`

#### 2. Add to Cart
`POST /api/cart/items`
Headers: `X-Session-ID: unique-session-id`
Body:
```json
{
    "product_id": 1,
    "quantity: 2
}
```

#### 3. Checkout
`POST /api/checkout`
Headers: `X-Session-ID: unique-session-id`

#### 4. Refund (Admin)
`POST /api/admin/orders/{id}/refund`

## 📝 Non-Technical Description

This project is a small part of an online store that handles everything from picking items into a shopping cart to completing a purchase. 

- **Shopping**: Customers can see items and add them to their cart if there's enough stock.
- **Buying**: When a customer checks out, the system automatically subtracts the items from the available stock and records the purchase. This is done safely so that two people can't buy the "last item" at the exact same millisecond.
- **Return/Refund**: If a mistake happens, an administrator can refund the order. This cancels the order and puts the items back into the store's inventory so someone else can buy them.
- **Safety**: The system is built like a bank; if any part of the checkout fails, the whole process is rolled back to prevent lost money or incorrect stock counts.
