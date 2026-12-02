# Kcallog

Kcallog logs one food, the calories, the meal slot, and whether you guessed.

![List of Calorie Tracker records in Kcallog](docs/screenshots/list.svg)

![New Calories form in Kcallog](docs/screenshots/form.svg)

![Pocket view of Kcallog](docs/screenshots/pocket.svg)

Kcallog is the Calorie Tracker for a person in Lagos. The only working list in the admin is **Calories**. Records live in `calorie_bites`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Kcallog when they need food written down before the day moves on. Kcallog logs one food, the calories, the meal slot, and whether you guessed. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Calories, and add a row. Each row is one calorie tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Kcallog screens, not a shared mock. The list shows saved rows. The form shows a new calories entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Food, Calories, Slot, Guessed.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Food | `food` | string | free value |
| Calories | `kcal` | int | free value |
| Slot | `slot` | select | breakfast, lunch, dinner, snack |
| Guessed | `guessed` | bool | free value |

- **Food** (`food`) is the string a person fills when they are working in Kcallog. On the Calories screen it is not optional decoration. Example: Food 1.
- **Calories** (`kcal`) is the int a person fills when they are working in Kcallog. On the Calories screen it is not optional decoration. Example: 3.
- **Slot** (`slot`) is the select a person fills when they are working in Kcallog. On the Calories screen it is not optional decoration. Example: breakfast.
- **Guessed** (`guessed`) is the bool a person fills when they are working in Kcallog. On the Calories screen it is not optional decoration. Example: yes.

## A worked week

| Food | Calories | Slot | Guessed |
| --- | --- | --- | --- |
| Food 1 | 3 | breakfast | yes |
| Food 2 | 7 | lunch | no |
| Food 3 | 11 | dinner | yes |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many calories rows exist.
3. Open **Calories**.
4. Create a row. Start with **Food**.
5. Fill Calories, Slot, Guessed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Kcallog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on calorie tracker.

## Road ahead

- Export the `calorie_bites` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **Calories** falls due.
- Let two people share one Kcallog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open calories rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

