# Dayorder

Dayorder is the order of a day: a sequence number, a label, and a fixed or flexible mark.

![List of Schedule Manager records in Dayorder](docs/screenshots/list.svg)

![New Schedule form in Dayorder](docs/screenshots/form.svg)

![Pocket view of Dayorder](docs/screenshots/pocket.svg)

Dayorder is the Schedule Manager for a person in Porto. The only working list in the admin is **Schedule**. Records live in `schedule_rows`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Dayorder when they need order written down before the day moves on. Dayorder is the order of a day: a sequence number, a label, and a fixed or flexible mark. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Schedule, and add a row. Each row is one schedule manager entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Dayorder screens, not a shared mock. The list shows saved rows. The form shows a new schedule entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Order, Label, Date, Fixed time.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Order | `seq` | int | free value |
| Label | `label` | string | free value |
| Date | `for_date` | date | free value |
| Fixed time | `fixed` | bool | free value |

- **Order** (`seq`) is the int a person fills when they are working in Dayorder. On the Schedule screen it is not optional decoration. Example: 3.
- **Label** (`label`) is the string a person fills when they are working in Dayorder. On the Schedule screen it is not optional decoration. Example: Label 1.
- **Date** (`for_date`) is the date a person fills when they are working in Dayorder. On the Schedule screen it is not optional decoration. Example: 2026-12-02.
- **Fixed time** (`fixed`) is the bool a person fills when they are working in Dayorder. On the Schedule screen it is not optional decoration. Example: yes.

## A worked week

| Order | Label | Date | Fixed time |
| --- | --- | --- | --- |
| 3 | Label 1 | 2026-12-02 | yes |
| 7 | Label 2 | 2026-12-03 | no |
| 11 | Label 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many schedule rows exist.
3. Open **Schedule**.
4. Create a row. Start with **Order**.
5. Fill Label, Date, Fixed time.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Dayorder does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on schedule manager.

## Road ahead

- Export the `schedule_rows` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Label** falls due.
- Let two people share one Dayorder login without overwriting each other's last edit.
- Add a quiet weekly email that lists open schedule rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

