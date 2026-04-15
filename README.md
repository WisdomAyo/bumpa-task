# Bumpa Loyalty Program

A full-stack loyalty program consisting of a Laravel 11 Backend (Event-Driven DDD) and a React 18 Frontend.

## Architecture

- **Backend Folder**: Laravel 11 PHP application serving the API. Follows Domain-Driven Design and Action pattern.
- **Frontend Folder**: React 18 SPA built with Vite, TypeScript, Framer Motion, and Tailwind CSS.
- **Docker**: Full orchestra orchestration via `docker-compose.yml`.

## Quick Start (Docker)

1. Rename `.env.example` inside `backend/` to `.env`.
2. Run `docker compose up -d --build`.
3. The Laravel API will be available at `http://localhost:8000/api`.
4. The React Frontend will be available at `http://localhost:3000`.

*Note: Database tables are seeded automatically when the backend container starts.*

## Demo Accounts

- Customer: `customer@bumpa.shop`
- Admin: `admin@bumpa.shop`
- Password: `password`

## Design Patterns Used
- **Domain-Driven Design (DDD)**: `domain/Loyalty` separates business logic from HTTP controllers.
- **Action Pattern**: Specific operations (like unlocking an achievement) map to single classes (`UnlockAchievementAction`).
- **Strategy Pattern**: The payment gateway implements an interface (`PaymentGatewayInterface`) and binds dynamically based on config (Mock vs Paystack).
- **Event-Driven Architecture**: Processing purchases fires events (`PurchaseMade`) which are handled asynchronously by queued listeners to ensure fast API responses.
