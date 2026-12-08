# PUPCURVEY Backend-to-Frontend Integration Contract (v2.0 — UI & Role Upgrades)

Update and build the frontend Blade/Tailwind/Alpine.js views in PUP Maroon (`#800000`) and Gold (`#D4AF37`) to connect directly to our upgraded Laravel backend routes, shared sidebar variables, filter query parameters, persistent notifications, and professor role endpoints. Do NOT modify backend controllers, routes, migrations, or Filament resources.

---

## 1. Required & Updated Blade Views & Passed Variables
| View File Path | Route Name | Variables / Shared Data Passed from Backend |
|---|---|---|
| `resources/views/layouts/app.blade.php` | Authenticated Layout (Sidebar) | Use `auth()->user()` (`name`, `role`, `student_id`, `status`, `wallet_balance`) + View Composer variables: `$unreadNotificationsCount` (`int`), `$currentWalletBalance` (`int`) |
| `resources/views/surveys/index.blade.php` | `surveys.index` (`GET /surveys`) | `$surveys` (Paginated collection of eligible `Survey` models with `responses_count`; preserves filter query string) |
| `resources/views/inbox/my-surveys.blade.php` | `inbox.my-surveys` (`GET /inbox/my-surveys` & `GET /inbox`) | `$surveys` (Creator's own `Survey` models with `responses_count`; filtered by `?approval=` and `?state=`) |
| `resources/views/inbox/wallet.blade.php` | `inbox.wallet` (`GET /inbox/wallet`) | `$user`, `$professors` (active `Professor` models), `$transactions` (paginated) |
| `resources/views/notifications/index.blade.php` | `notifications.index` (`GET /notifications`) | `$notifications` (Paginated/latest database `Notification` models with `id`, `data`, `read_at`, `created_at`), `$unreadNotificationsCount` |
| `resources/views/professor/dashboard.blade.php` | `professor.dashboard` (`GET /professor/dashboard`) | `$professor` (`Professor` model), `$redemptions` (Paginated `WalletTransaction` models where `type = 'prof_redemption'` with eager-loaded `user` and `verified_at`) |
| `resources/views/surveys/create.blade.php` | `surveys.create` (`GET /surveys/create`) | None *(Entry link lives inside `/inbox/my-surveys` only—removed from `/surveys` navigation)* |
| `resources/views/surveys/edit.blade.php` | `surveys.edit` (`GET /surveys/{survey}/edit`) | `$survey` (`Survey` model with `$survey->schema` pre-loaded) |
| `resources/views/surveys/show.blade.php` | `surveys.show` (`GET /s/{survey}`) | `$survey` (`Survey` model with `$survey->schema`) |
| `resources/views/inbox/survey-results.blade.php` | `surveys.results` (`GET /surveys/{survey}/results`) | `$survey`, `$summary` (array keyed by question `id`), `$individualResponses` |
| `resources/views/settings/edit.blade.php` | `settings.edit` (`GET /settings`) | `$user` (`auth()->user()`) |

*(Existing auth views `welcome`, `login`, `register`, `forgot-password`, `reset-password`, and `pending` remain unchanged; `POST /login` now automatically redirects `role === 'professor'` to `/professor/dashboard`.)*

---

## 2. Updated Layout, Navigation & Action Icon Rules
1. **Sidebar Navigation (`resources/views/layouts/app.blade.php`):**
   - Replace top-only navigation with a persistent **Sidebar** tailored by `auth()->user()->role`:
     - **Student (`in_array(auth()->user()->role, ['student', 'user'])`):** Surveys Feed (`surveys.index`), Inbox (`inbox.my-surveys` & `inbox.wallet`), Notifications (`notifications.index` with `$unreadNotificationsCount` badge), Settings (`settings.edit`), and live wallet balance badge (`$currentWalletBalance ?? auth()->user()->wallet_balance` pts).
     - **Professor (`auth()->user()->role === 'professor'`):** Professor Dashboard (`professor.dashboard`), Notifications (`notifications.index` with `$unreadNotificationsCount` badge), Settings (`settings.edit`).
2. **Move Create Survey to Inbox Only:**
   - Remove the **"Create Survey"** button/link from `surveys/index.blade.php` and the main sidebar.
   - Place the **"Create Survey"** CTA (`route('surveys.create')`) exclusively inside `resources/views/inbox/my-surveys.blade.php`.
3. **Table Action Icons:**
   - Replace text action buttons across all tables (`inbox/my-surveys`, `professor/dashboard`, and admin tables) with clean **icon buttons** (Heroicons / Lucide SVGs).
   - Keep existing `<form method="POST">` wrappers (`@csrf` + `@method('PATCH')` or `@method('DELETE')`) and add `title="..."` and `aria-label="..."` attributes on every icon button for accessibility and hover tooltips.

---

## 3. Exact Form & Filter Input `name` Attributes & Endpoints

### A. Survey Feed Search & Filter Bar (`GET /surveys` — `surveys.index`)
Submit via `method="GET"` so `$surveys->links()` preserves active filters:
- `search` (string, nullable — searches `title` and `description`)
- `program` (`ALL`, `BTLED`, `BSIT`, `BSENT`)
- `year_level` (`ALL`, `1`, `2`, `3`, `4`)
- `status` (`all`, `unanswered`, `answered`)
- `availability` (`all`, `open`, `closed`)
- `sort` (`latest`, `deadline`, `almost_full`)

### B. Inbox "My Surveys" Filter Bar (`GET /inbox/my-surveys` — `inbox.my-surveys`)
Submit via `method="GET"`:
- `search` (string, nullable — searches creator's survey `title` and `description`)
- `approval` (`all`, `approved`, `pending_review`, `rejected` — show `$survey->rejection_reason` when `rejected`)
- `state` (`all`, `open`, `closed`, `quota_reached`)

### C. Persistent Notifications (`notifications.*`)
- **View All (`GET /notifications` — `notifications.index`):** Displays `data['title']`, `data['message']`, `data['type']`, `data['url']`, `created_at->diffForHumans()`, and unread state (`read_at === null`).
- **Mark Single Notification Read (`POST /notifications/{id}/read` — `notifications.read`):** CSRF token only (`@csrf`).
- **Mark All Notifications Read (`POST /notifications/read-all` — `notifications.read-all`):** CSRF token only (`@csrf`).

### D. Professor Dashboard & Redemption Verification (`professor.*`)
- **Dashboard (`GET /professor/dashboard` — `professor.dashboard`):** Lists `$redemptions` showing `$transaction->user->name`, `$transaction->user->student_id`, `$transaction->user->program`, `abs($transaction->amount)` points, `$transaction->created_at`, and `$transaction->verified_at`.
- **Verify Redemption (`POST /professor/redemptions/{transaction}/verify` — `professor.redemptions.verify`):** CSRF token only (`@csrf`). Show a check-circle verify icon button when `$transaction->verified_at === null`, or a verified badge/timestamp once verified.

### E. Existing Survey, Wallet & Settings Endpoints
- **Create Survey (`POST /surveys`) & Edit Survey (`PATCH /surveys/{survey}`):** `title`, `description`, `target_programs[]`, `target_year_levels[]`, `schema_json`, `target_respondents`, `deadline_at`, `shuffle_questions`, `collect_respondent_info`
- **Toggle Survey Open/Close (`PATCH /surveys/{survey}/toggle-close`):** CSRF + `@method('PATCH')`
- **Delete Survey (`DELETE /surveys/{survey}` — `surveys.destroy`):** CSRF + `@method('DELETE')` *(only show delete icon when `$survey->responses_count === 0`)*
- **Export Survey CSV (`GET /surveys/{survey}/export-csv` — `surveys.export-csv`):** Direct download link icon
- **Submit Survey Response (`POST /surveys/{survey}/responses`):** `answers_json`
- **Redeem Wallet Points (`POST /inbox/wallet/redeem`):** `professor_id`, `points`
- **Settings — Update Password (`PUT /password`):** `current_password`, `password`, `password_confirmation`
- **Settings — Email Reset Link (`POST /settings/send-reset-link`):** CSRF only

---

## 4. `notification.data` JSON Structure (`notifications` table)
Each notification item in `$notifications` stores its payload in `$notification->data`:
```json
{
  "title": "Points Redeemed",
  "message": "You redeemed 5 points for Prof. Joshua Leones.",
  "type": "points_redeemed",
  "url": "/inbox/wallet"
}

Supported `type` values for icon/badge styling:
- `points_earned` (Gold/Green icon)
- `points_redeemed` (Maroon/Gold icon)
- `survey_status` (Approved/Rejected status icon)

---

## 5. `schema_json` & `answers_json` Structures (Unchanged)
- **`schema_json` (`surveys.schema`):**
  ```json
  {
    "sections": [
      {
        "id": "sec_1",
        "title": "...",
        "description": "...",
        "questions": [
          {
            "id": "q_1",
            "type": "multiple_choice",
            "label": "...",
            "required": true,
            "options": ["Option A", "Option B"]
          }
        ]
      }
    ]
  } 

  - Supported `type` values: `multiple_choice`, `checkboxes`, `dropdown`, `linear_scale` (`min`, `max`, `min_label`, `max_label`), `multiple_choice_grid`, `checkbox_grid` (`rows`, `columns`), `short_answer`, `paragraph`, `date`, `time`.
- **`answers_json` (`responses.answers`):**
  ```json
  {
    "q_1": "Option A",
    "q_2": ["Checkbox 1", "Checkbox 2"],
    "q_3": 5,
    "q_4": { "Row 1": "Column A" },
    "q_5": "Text"
  }
  ```

---

## 6. Notifications & Validation Feedback (Replacing Popup Message Boxes)
- **Remove** floating/auto-popping modal or toast message boxes for `session('success')` / `session('error')` on survey completion, wallet redemption, and survey approval—those events now persist inside the **Notifications** view (`$unreadNotificationsCount` in the sidebar). - Keep inline validation error rendering (`$errors->all()`) on forms (Register, Login, Create/Edit Survey, Survey Answerer, Wallet Redeem, Settings) and `session('status')` on password reset forms.