# E-Voting System (Laravel)

A simple electronic voting application built with Laravel using the **Controller–Service** pattern, **Form Request** validation, and **Resource Controllers**. Frontend is HTML, CSS, and JavaScript (Blade templates with plain CSS/JS).

## Requirements (from machine test)

- Voter registration and secure login
- Simple voting interface (select preferred candidate)
- Admin login and election results display
- Validations and user-friendly messages

## Tech stack

- **Laravel 12**
- **Controller–Service pattern**: Controllers delegate to `AuthService`, `VotingService`, `AdminService`
- **Form Requests**: `StoreVoterRegistrationRequest`, `StoreLoginRequest`, `StoreVoteRequest`, `StoreCandidateRequest`, `UpdateCandidateRequest`
- **Resource controller**: `Admin\CandidateController` (index, create, store, edit, update, destroy)
- **Frontend**: Blade views, `public/css/app.css`, `public/js/app.js` (no Blade components, no Vue/React)

## Setup

```bash
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

## Default credentials

- **Admin**: `admin@evoting.test` / `password`
- **Voters**: Register at `/voter/register` or log in at `/voter/login`

## Routes

| Role  | Paths |
|-------|--------|
| Guest | `/` (home), `/voter/register`, `/voter/login`, `/admin/login` |
| Voter | `/vote`, `/vote/thanks`, POST `/voter/logout` |
| Admin | `/admin/dashboard`, `/admin/candidates` (CRUD), POST `/admin/logout` |

## Running

```bash
php artisan serve
```

Then open http://127.0.0.1:8000
