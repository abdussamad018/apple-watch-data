# Apple Watch Connect

End-to-end HealthKit data pipeline:

- **Apple Watch → HealthKit → React Native (iOS)** – `healthkitApp/`
- **Laravel 11 API + Dashboard** – `backend/`

## 1. React Native iOS App (`healthkitApp/`)

### Stack
- Expo SDK 54 / React Native 0.81
- `react-native-health` for HealthKit access (no custom Swift bridge)
- AsyncStorage for auth session, axios API client, Victory charts

### Project Structure
```
healthkitApp/
  app/                // Expo-router screens (login, dashboard, sync)
  api/                // axios client + auth/metrics endpoints
  components/         // UI primitives, charts, layout
  hooks/              // useAuth, useMetrics, useHealthKitSync
  services/           // HealthKit service + storage helpers
  constants/, types/, utils/
```

### HealthKit Setup
1. **Install deps**
   ```bash
   cd healthkitApp
   npm install
   ```
2. **Configure Expo iOS settings (`app.json` already aligned)**
   - `NSHealthShareUsageDescription`, `NSHealthUpdateUsageDescription`
   - Enable `com.apple.developer.healthkit` with required quantity types
   - Background modes: `processing`, `fetch`
3. **Run on device/simulator**
   ```bash
   npx expo prebuild --clean
   npx expo run:ios
   ```
4. **HealthKit permissions & fetch**
   - `services/healthkit.ts` calls `AppleHealthKit.initHealthKit`
   - Reads heart rate, steps, active calories, workouts for trailing 24h
   - Aggregates summaries before calling the Laravel API

### React Native Screens
- `login.tsx`: Sanctum login, saves token via AsyncStorage
- `dashboard.tsx`: Metrics cards, charts, sync trigger
- `sync.tsx`: Manual sync + history list

### Environment
Set `EXPO_PUBLIC_API_URL` if backend not running on `http://127.0.0.1:8000`.

---

## 2. Laravel API & Dashboard (`backend/`)

### Requirements
- PHP ≥ 8.2, Composer, SQLite/MySQL

### Install & Run
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

### Auth & Metrics Flow
1. **Login** – `POST /api/login` (Sanctum token issuance)
2. **Save metrics** – `POST /api/save-metrics`
   - Validates JSON payload (heart rate, steps, calories, workouts)
   - Persists to `metrics` table with JSON columns
3. **Latest metrics** – `GET /api/metrics/latest`
4. **History** – `GET /api/metrics/by-date?start_date&end_date`

### Rate Limiting
- `throttle:auth` for login (10/min)
- `throttle:metrics` for protected routes (30/min + 100/hr per user)

### Dashboard
- Route: `/dashboard`
- Filters by user + date range, renders Chart.js graphs and workout table (`resources/views/dashboard.blade.php`).

---

## 3. Sync Workflow
1. User logs in on the iOS app (token saved locally).
2. Tap **Sync from Apple Watch** – app requests HealthKit permissions if needed.
3. App collects last 24h metrics via `react-native-health` and posts to `/api/save-metrics`.
4. Dashboard + mobile charts update via `/api/metrics/*` endpoints.

---

## 4. Helpful Commands
| Context | Command |
|---------|---------|
| RN dev server | `cd healthkitApp && npm start` |
| iOS build | `npx expo run:ios` |
| Lint (RN) | `npm run lint` |
| Laravel migrations | `php artisan migrate` |
| Laravel tests | `php artisan test` |

---

## 5. Next Steps
- Seed initial users (`php artisan tinker` or factories).
- Wire production API base URL via `EXPO_PUBLIC_API_URL`.
- Add push/background sync (HealthKit background delivery) if needed.

