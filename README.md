# Live Auction API

[![Tests](https://github.com/Fekryelsherif/Live-Auction/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/Fekryelsherif/Live-Auction/actions/workflows/ci.yml)

[Swagger](https://live-auction-production-55d7b2bb.up.railway.app/api/documentation) · [CI](https://github.com/Fekryelsherif/Live-Auction/actions/workflows/ci.yml)

A REST API for running timed online auctions, built with Laravel. Users register, top up an internal wallet (the Paymob gateway integration is implemented; see the live-demo note on its activation status), pay an entry fee to join an auction, and bid against each other in real time. When an auction ends, a scheduled command closes it, refunds the entry fees of the losing participants, and gives the winner a payment deadline to settle the remaining amount. If the winner does not pay in time, the auction is automatically reposted.

The API is designed to be consumed by a separate web or mobile application. A small bundled demo page at `/demo/auction` exercises the same API end to end: demo login, join/bid with live Pusher price updates, and Paymob wallet top-up (card iframe or mobile-wallet redirect, once a Paymob merchant account is configured) with a return page that reads payment status from the server.

## Live Demo

Try the deployed interactive sandbox:

- **API:** https://live-auction-production-55d7b2bb.up.railway.app
- **Swagger:** https://live-auction-production-55d7b2bb.up.railway.app/api/documentation
- **Demo page (live Pusher bidding; Paymob top-up not yet activated):** https://live-auction-production-55d7b2bb.up.railway.app/demo/auction
- **Demo bidder 1:** `demo1@auction.test` / `Demo@Auction2026!`
- **Demo bidder 2:** `demo2@auction.test` / `Demo@Auction2026!`

On the demo page, log in with either demo account to join and bid. **Pusher is configured on the live deployment**, so bid prices update in real time without a refresh. **Paymob is implemented but not yet activated on the live demo** (pending a merchant account), so wallet top-up is currently off and the page shows a setup-required notice for the Paymob variables only; no live Paymob payment should be claimed. Demo wallets are pre-funded with sandbox balance for joining and bidding. In Swagger, execute `POST /api/auth/login` with either demo account, copy the returned Sanctum token, click **Authorize**, and paste the token to try the protected endpoints. Use both accounts to join an auction and bid against each other. The sandbox contains demo-only data that may be changed by visitors or reset; it has no access to real business or payment data. The first request may take longer while the free service wakes up.

## Highlights

- **Entry-fee auction model** — joining an auction costs 25% of its start price, transferred from the user's wallet to the platform (admin) wallet inside a database transaction. The winner later pays only the remaining balance (`current_price - entry_fee`).
- **Concurrency-safe money movement** — bidding, joining, wallet transfers, auction closing, and winner payment all run inside `DB::transaction` blocks with `lockForUpdate()` row locks. Wallet transfers lock both wallets in a fixed order (lower user id first) to avoid deadlocks.
- **Anti-sniping protection** — a bid placed in the last 30 seconds extends the auction end time, and an `AuctionExtendedEvent` is broadcast to listeners.
- **Real-time updates** — `BidPlacedEvent` and `AuctionExtendedEvent` implement `ShouldBroadcast` and are published on a public `auction.{id}` channel through a Pusher-compatible broadcaster.
- **Automated auction lifecycle** — two Artisan commands run every minute via the scheduler: `auctions:close` closes expired auctions, marks the winner, and refunds entry fees to the other participants; `auctions:unpaid` marks overdue winner payments as failed and reposts the auction.
- **Paymob integration (implemented, activation pending)** — card (iframe) and mobile-wallet payments for wallet deposits and winner settlement, with a signed webhook endpoint that completes the payment, updates the wallet balance, and marks auctions as paid. It is covered by tests but is not yet activated on the live demo, pending a Paymob merchant account.
- **Event-driven notifications** — domain events (joined, outbid, bid placed, auction closed/deleted/extended, entry-fee refund, winner paid, unpaid auction) are mapped to listeners that write database notifications users can list, mark as read, and delete.
- **Layered architecture** — controllers delegate to services, services depend on repository and gateway interfaces bound in the service container, keeping business rules out of controllers and persistence behind contracts.
- **Admin and insights endpoints** — customer management, an admin dashboard with auction/user/bid aggregates, a leaderboard (top winners, bidders, and spenders), and per-user statistics.
- **OpenAPI documentation** — L5-Swagger annotations describe the endpoints and schemas, served at `/api/documentation`.

## How an Auction Flows

1. An admin creates an auction with a title, description, start price, optional image, and start/end times. The entry fee is derived automatically as 25% of the start price, the current price starts at the start price, and the payment deadline is set to seven days after the end time.
2. Once Paymob is configured, a user deposits funds into their wallet through Paymob (`POST /api/payments/deposit`); the webhook credits the wallet once the gateway confirms payment. (On the current live demo this step is off and demo wallets are pre-funded.) A wallet is also created automatically when a user registers.
3. The user joins the auction (`POST /api/auctions/join/{id}`). The entry fee moves from the user's wallet to the admin wallet and a participant record is stored. Joining twice is rejected.
4. Participants place bids (`POST /api/bids`). Only joined participants can bid, each bid must exceed the current price, and the auction row is locked while the bid, current price, and highest bidder are updated. A bid in the final 30 seconds extends the end time. Each user keeps a single bid record per auction, updated as they raise their offer.
5. Every minute, `auctions:close` closes active auctions whose end time has passed, records the highest bidder as winner, notifies participants, and refunds the entry fee to everyone except the winner.
6. Once Paymob is configured, the winner pays the remaining amount through Paymob (`POST /api/auctions/{id}/pay`, card or wallet). The webhook marks the auction's `payment_status` as `paid`.
7. If the payment deadline passes unpaid, `auctions:unpaid` marks the payment as failed and reposts a fresh copy of the auction with winner and highest bidder reset.
8. If an admin deletes an auction, participants are refunded their entry fees and notified before the auction and its participant records are removed.

## Modules

| Module | Responsibility |
| --- | --- |
| Auth & Profile | Registration, login/logout, token refresh, profile view/update, password change |
| Auctions | CRUD (admin), listing by state (active, upcoming, closed, reposted, paid), search, filtering/sorting, joining |
| Bidding | Placing bids, listing auction bids, a user's bids and participated auctions |
| Wallet | Wallet retrieval/creation and transaction history; balances change only through recorded transactions |
| Payments | Paymob deposits, wallet-to-wallet transfers, winner settlement, payment webhook |
| Watchlist | Adding/removing auctions and listing watched auctions |
| Notifications | Listing, unread filter, mark one/all as read, deletion |
| Admin | Customer management and dashboard aggregates |
| Insights | Leaderboard (top winners/bidders/spenders) and per-user statistics |

## Architecture

The codebase follows a layered design with interfaces at each boundary:

```text
HTTP request
  -> Controller (app/Http/Controllers/Api)      thin; validation + authorization
  -> Form Request (app/Http/Requests)           input rules for auth and auctions
  -> Service (app/Services)                     business rules, transactions, events
  -> Repository (app/Repositories)              Eloquent queries and persistence
  -> Model (app/Models)                         relations, scopes, casts
```

- **Contracts** (`app/Contracts`) define repository, service, and payment-gateway interfaces; `AppServiceProvider` binds them to their implementations, so services depend on abstractions (for example, `PaymentGatewayInterface` is bound to `PaymobService`).
- **Policies** (`app/Policies`) gate admin-only actions such as creating, updating, and deleting auctions, viewing the admin dashboard, and restrict winner payment to the auction's winner.
- **Events & listeners** (`app/Events`, `app/Listeners`) decouple side effects: wallet creation on registration and database notifications for auction activity. Two events additionally broadcast in real time.
- **Console commands** (`app/Console/Commands`) drive the time-based lifecycle and are scheduled every minute in `app/Console/Kernel.php`.
- **Swagger definitions** (`app/Swagger`) hold the OpenAPI endpoint and schema annotations separately from controllers.

Core data model: `users` (with a `role` of `admin` or `customer`), `wallets` and `wallet_transactions` (typed ledger entries such as deposit, withdraw, transfer in/out, bid hold, refund), `payments` (gateway order/payment ids, method, type, status), `auctions` (prices, entry fee, status, payment status, winner/highest bidder, deadlines), `auction_participants` (paid entry fee, winner flag), `bids`, `watchlists`, and `notifications`.

## Tech Stack

Versions are taken from `composer.json` and `package.json`:

| Layer | Technology |
| --- | --- |
| Language | PHP `^8.3` |
| Framework | Laravel `^13.0` |
| Authentication | Laravel Sanctum `^4.0` (bearer tokens) |
| Database | MySQL (Docker Compose provides MySQL 8) |
| Payments | Paymob (card iframe + mobile wallet, EGP), via Guzzle `^7.2` / Laravel HTTP client |
| Real-time | Pusher PHP server `^7.2` (Pusher-compatible broadcasting) |
| API docs | L5-Swagger `^12.0` (OpenAPI) |
| Frontend tooling | Vite `^5.0`, Axios `^1.6.4` (asset pipeline only; no bundled UI) |
| Testing | PHPUnit `^12.0`, Mockery `^1.4.4`, Faker `^1.24` |
| Local infrastructure | Docker Compose (PHP-FPM, Nginx, MySQL) |

## Getting Started

### Prerequisites

- PHP 8.3 or newer with the extensions Laravel 13 requires
- Composer
- MySQL 8 (or Docker, using the provided Compose file)
- A Paymob account for deposit and winner-payment flows
- A Pusher-compatible broadcasting service if you want real-time bid updates

### Installation

```bash
git clone https://github.com/Fekryelsherif/Live-Auction.git
cd Live-Auction
composer install
cp .env.example .env
php artisan key:generate
```

Configure `.env` (see below), then create the schema and the public storage link used for auction and profile images:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

The API is then available under `http://localhost:8000/api`, and the Swagger UI at `http://localhost:8000/api/documentation`.

Seeders are environment-driven and idempotent. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` to create or update the platform admin and wallet. Set `DEMO_USER_1_EMAIL`/`DEMO_USER_1_PASSWORD` and `DEMO_USER_2_EMAIL`/`DEMO_USER_2_PASSWORD` to seed two demo bidders with wallets, active/upcoming/closed/reposted/paid auctions, participants, bids, watchlists, notifications, wallet transactions, and sample payments. No admin or demo password is stored in the codebase. The entry-fee escrow flow assumes the admin account's id matches `ADMIN_ID` (defaults to `1`, which is the admin on a fresh database when seeding runs in order).

### Docker

A `docker-compose.yml` is provided with PHP-FPM, Nginx (published on port `8000`), and MySQL 8 (published on port `3307`):

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

Compose reads database settings from `.env`; set `DB_CONNECTION=mysql`, `DB_DATABASE=live_auction`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_ROOT_PASSWORD` there and use `DB_HOST=mysql` for the app container. A root `Dockerfile` is also provided for a single-container Nginx + PHP-FPM deployment listening on port `8080` (for example Railway); runtime secrets and database settings must be supplied by the hosting platform.

### Scheduler

Auction closing and unpaid-auction handling depend on the Laravel scheduler. In production, add the standard cron entry:

```cron
* * * * * cd /path/to/Live-Auction && php artisan schedule:run >> /dev/null 2>&1
```

For local development you can run `php artisan schedule:work` instead. Without the scheduler, expired auctions will not close and entry fees will not be refunded automatically. On a sleeping free host the scheduler is not guaranteed to run every minute; commands are idempotent and catch up on the next run, but closing/refunds can be delayed until the service wakes.

## Environment Variables

Beyond the standard Laravel settings in `.env.example` (`APP_*`, `DB_*` for MySQL), the application reads:

| Variable | Purpose |
| --- | --- |
| `ADMIN_ID` | User id of the platform/admin wallet that receives entry fees and funds refunds (default `1`) |
| `PAYMOB_API_KEY` | Paymob API key used to obtain auth tokens |
| `PAYMOB_CARD_INTEGRATION_ID` | Paymob integration id for card payments |
| `PAYMOB_WALLET_INTEGRATION_ID` | Paymob integration id for mobile-wallet payments |
| `PAYMOB_CARD_IFRAME_ID` | Paymob iframe id used to build the card payment URL |
| `PAYMOB_HMAC_SECRET` | Secret used to verify Paymob transaction callbacks; webhooks are rejected when it is missing |
| `PAYMOB_CURRENCY` | Expected callback currency (default `EGP`) |
| `BROADCAST_DRIVER` | Set to `pusher` to enable real-time events (`.env.example` defaults to `log`) |
| `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, `PUSHER_APP_CLUSTER` | Broadcaster credentials |
| `PUSHER_HOST`, `PUSHER_PORT`, `PUSHER_SCHEME` | Broadcaster endpoint; point these at a self-hosted Pusher-compatible server if you run one |

All Paymob variables are listed in `.env.example` without real values. Deposit and winner-payment endpoints will not work without them; the rest of the API (auth, auctions, bidding, wallet reads, watchlist, notifications) runs without Paymob or broadcasting configured.

### Paymob callback URL

Configure Paymob's **Transaction Processed Callback** to the current public HTTPS URL plus `/api/payments/webhook`, and the **Response Callback** to the same base URL plus `/demo/payment-return`. The response callback only brings the browser back; the signed processed callback (webhook) is what credits the wallet or marks an auction paid, and `GET /api/payments/{payment}` reports the recorded status to its owner. For local development, an ngrok tunnel can expose the local Laravel server for free callback testing; update the Paymob callback whenever the ngrok URL changes. For a deployed demo, use the deployment URL instead (for example the Railway domain) and do not depend on ngrok. The endpoint verifies Paymob's SHA-512 HMAC from the `hmac` query parameter, checks amount/currency/integration/order, and processes each completed transaction idempotently.

## Authentication

Authentication uses Laravel Sanctum bearer tokens:

1. `POST /api/auth/register` creates a customer account (and its wallet via an event listener) and returns the user with `201`.
2. `POST /api/auth/login` verifies credentials and returns the user plus a plain-text token.
3. Send the token as `Authorization: Bearer <token>` on protected endpoints.
4. `GET /api/auth/me` returns the current user, `POST /api/auth/refresh-token` revokes existing tokens and issues a new one, and `POST /api/auth/logout` deletes the current token.

Authorization is role-based: only users with the `admin` role can create, update, or delete auctions, manage customers, and open the admin dashboard (enforced through policies). All auction, bidding, wallet, payment, watchlist, notification, and profile endpoints require authentication; the only public endpoints are register, login, and the Paymob webhook.

## Main Endpoints

All paths are prefixed with `/api`. The full, annotated list is available in the Swagger UI at `/api/documentation`.

### Auth & Profile

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/auth/register` | Register a customer account |
| POST | `/auth/login` | Log in and receive a Sanctum token |
| GET | `/auth/me` | Current user |
| POST | `/auth/logout` | Revoke the current token |
| POST | `/auth/refresh-token` | Replace all tokens with a fresh one |
| GET / POST | `/profile` | View / update profile |
| POST | `/profile/change-password` | Change password |

### Auctions & Bidding

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/auctions` | List auctions (paginated) |
| POST | `/auctions` | Create an auction (admin) |
| GET | `/auctions/{id}` | Auction details |
| POST | `/auctions/{id}` | Update an auction (admin) |
| DELETE | `/auctions/{id}` | Delete an auction and refund participants (admin) |
| GET | `/auctions/active` · `/upcoming` · `/closed` · `/reposted` · `/paid` | List auctions by state |
| GET | `/auctions/search` | Search by title/description |
| GET | `/auctions/filter` | Filter by status, time window, price range; sortable |
| POST | `/auctions/join/{id}` | Join an auction and pay the entry fee from the wallet |
| POST | `/bids` | Place a bid (participants only) |
| GET | `/auctions/{id}/bids` | Bids for an auction |
| GET | `/auctions/{auctionId}/user-bids` | Bids for an auction |
| GET | `/user/participated-auctions` | Auctions the user has bid in |

### Wallet & Payments

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/wallet-get` | Current user's wallet |
| POST | `/wallet` | Create wallet if the user does not already have one |
| GET | `/wallet/transactions` | Wallet transaction history |
| POST | `/payments/deposit` | Start a Paymob deposit (card or wallet) |
| POST | `/payments/transfer` | Transfer balance between wallets |
| POST | `/auctions/{id}/pay` | Winner pays the remaining amount via Paymob |
| POST | `/payments/webhook` | Paymob payment callback (public) |

### Watchlist, Notifications, Admin & Insights

| Method | Endpoint | Description |
| --- | --- | --- |
| GET / POST / DELETE | `/watchlist` | List / add / remove watched auctions |
| GET | `/notifications` · `/notifications/unread` | List notifications / unread only |
| POST | `/notifications/{id}/read` · `/notifications/read-all` | Mark one / all as read |
| DELETE | `/notifications/{id}` | Delete a notification |
| GET / POST | `/admin/users` | List / create customers |
| GET / POST / DELETE | `/admin/users/{id}` | View / update / delete a customer |
| GET | `/admin/dashboard` | Platform aggregates (admin) |
| GET | `/leaderboard` | Top winners, bidders, and spenders |
| GET | `/user-stats` | Current user's bidding statistics |

## Testing

The test suite uses SQLite in-memory through `phpunit.xml`, so it does not touch the development database. It includes feature, unit, and integration suites covering registration, auction creation/joining, bidding windows and anti-sniping, admin authorization, wallet transfer and direct-balance protection, notifications, profile updates, Paymob HMAC/idempotency and amount mismatch, and a full join → bid → close/refund → winner-payment flow.

Run all configured suites with:

```bash
php artisan test
# or
vendor/bin/phpunit
```

## Current Limitations

- **API only** — there is no frontend client in this repository; a separate web or mobile app must consume the API and subscribe to the broadcast channel for live updates.
- **Single payment gateway and currency** — payments are implemented through Paymob in EGP, with card and mobile-wallet methods, behind a gateway interface. The integration is not yet activated on the live demo (pending a merchant account), so no live Paymob transaction has been processed there.
- **Escrow is the admin wallet** — entry fees are held in, and refunds are paid from, the wallet of the user configured by `ADMIN_ID`, rather than a dedicated escrow account.
- **One bid record per user per auction** — raising a bid updates the existing record, so the bids table holds each participant's latest offer rather than a full bid history.
- **Notifications are database-only** — there is no email, SMS, or push delivery, and listeners run synchronously (no queued jobs), so notification writes happen inside the request/command that triggered them.
- **Real-time coverage is partial** — only bid placement and auction extension broadcast; other lifecycle changes reach users through database notifications and polling.
- **Scheduler depends on the host** — a sleeping free service can delay auction closing and refunds until it wakes; use an always-on scheduler/worker for production timing guarantees.

## Roadmap

- Add API resources and response versioning for a stable, documented contract.
- Expand automated coverage around concurrent bidding and larger payment-callback scenarios.
- Move notification delivery and broadcasting onto queued jobs.
- Add email/push notification channels alongside database notifications.
- Record a full bid history in addition to each participant's current offer.
- Build a reference frontend client that consumes the API and the real-time channel.
- Support additional payment gateways behind the existing gateway interface.

## Author

**Ahmed Fekry** — Backend Developer (PHP / Laravel)

- GitHub: [github.com/Fekryelsherif](https://github.com/Fekryelsherif)
- LinkedIn: [linkedin.com/in/ahmed-fekry-7b862a217](https://www.linkedin.com/in/ahmed-fekry-7b862a217)
