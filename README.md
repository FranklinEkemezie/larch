# Larch

A quiet, offline-first progress tracker for entries and entry groups.

## Stack

| Area | Technology |
| --- | --- |
| Backend | Laravel 13.40, PHP 8.5 |
| Mobile runtime | NativePHP Mobile 4.7 (Android) |
| Frontend | Inertia.js 3.7, React 19.3, TypeScript 6.0 |
| Styling | Tailwind CSS 4.3, shadcn/ui, Lucide React, Inter Variable |
| Build | Vite 8.3, pnpm 12.18 |
| Database | SQLite |
| Tests | Pest 5.3, PHPUnit 13, Vitest 5, Testing Library |

## Requirements

- PHP 8.5.x
- Composer 2.8+
- Node.js 22.21.1 LTS
- pnpm 12.x
- Android SDK for native builds: platform 36, build-tools 36, platform-tools,
  NDK 30.0.16248370, CMake 3.22.1 (see **Android build** below)

## Repository layout

| Path | Purpose |
| --- | --- |
| `apps/web` | Laravel web application served online |
| `apps/mobile` | NativePHP mobile host (planned) |
| `apps/desktop` | NativePHP desktop host (planned) |
| `packages/*` | Shared PHP and TypeScript packages (planned) |

## Setup

```sh
cd apps/web
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
cd ../..
pnpm install
pnpm build
```

The SQLite database is created at `apps/web/database/database.sqlite`.

## Development

```sh
cd apps/web
php artisan serve
```

In another terminal, from the repository root:

```sh
pnpm dev
```

### Testing on a phone with Jump

`native:jump` starts the Laravel server, the QR code, and the phone bridge, but
it does **not** start Vite. If Vite is not running, the app falls back to the
built assets in `public/build`, so frontend edits never appear.

Start both together:

```sh
pnpm dev:mobile
```

This starts Vite, waits for `public/hot`, then starts `php artisan native:jump`
with any extra arguments (for example `pnpm dev:mobile -- --browser`).

Scan the QR code with the Jump app on your phone, on the same Wi-Fi network as
the computer. If the app was already open, reload it once after connecting so
it picks up the Vite client — after that, edits hot-reload automatically.

To run them separately, start Vite **first**:

```sh
pnpm dev
php artisan native:jump
```

## Tests

```sh
cd apps/web
php artisan test      # Pest

# From the repository root
pnpm test             # Vitest
pnpm typecheck        # TypeScript
```

## Android build

NativePHP regenerates the `nativephp/` directory, so it is not tracked by Git.
The Android SDK location is read from `NATIVEPHP_ANDROID_SDK_LOCATION` in
`.env` (currently `C:\Android\Sdk`).

Required Android SDK packages:

```sh
sdkmanager "platform-tools" "platforms;android-36" "build-tools;36.0.0" \
  "ndk;30.0.16248370" "cmake;3.22.12222222 "
```

Build and run on a connected device or emulator:

```sh
php artisan native:install
php artisan native:run android
```

> The Android platform, build-tools, platform-tools, and NDK downloads are
> currently deferred. The web frontend, typecheck, Vitest suite and production
> build all pass.

## Implementation status

The feature suite covers the flows in the PRD and user flows, and the backend
contract is now complete:

- Sign up signs the new user in, and duplicate emails are rejected by validation.
- Login, logout, forgot password, and reset password routes work end to end.
- Inertia shares `auth.user` and flash messages with the frontend.
- Home passes the signed in user's entries and groups.
- Entries enforce ownership, validate progress, and accept group assignments.
- Groups may be empty, enforce entry ownership, and enforce ownership on show,
  update, and delete.

