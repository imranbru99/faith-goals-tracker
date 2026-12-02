# Creedmark

Creedmark writes a spiritual aim for this season, the evidence you will accept, and what you actually saw this week.

![List in Creedmark](docs/screenshots/list.svg)

![Form in Creedmark](docs/screenshots/form.svg)

![Pocket view of Creedmark](docs/screenshots/pocket.svg)

Creedmark is a Christianity desk for **Faith Goals Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Aims** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Creedmark, that week is not a banner. You open **Aims** and write **Aim** while the date is still true. Creedmark writes a spiritual aim for this season, the evidence you will accept, and what you actually saw this week.

## Screens

The three pictures are this product. The list shows saved aims rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Aim | `aim_name` | string | written by the steward |
| Season | `season_name` | select | advent, lent, ordinary, summer |
| Review | `review_on` | date | written by the steward |
| Evidence you accept | `evidence` | string | written by the steward |
| Seen this week | `seen` | bool | written by the steward |
| Weeks | `weeks` | int | written by the steward |
| Review | `review` | text | written by the steward |

**Aim.** On the Aims form this is the string a steward fills for Creedmark. A saved example from the seeder looks like: Aim 1.

**Season.** On the Aims form this is the select a steward fills for Creedmark. A saved example from the seeder looks like: advent.

**Review.** On the Aims form this is the date a steward fills for Creedmark. A saved example from the seeder looks like: 2026-12-02.

**Evidence you accept.** On the Aims form this is the string a steward fills for Creedmark. A saved example from the seeder looks like: Evidence you accept 1.

**Seen this week.** On the Aims form this is the bool a steward fills for Creedmark. A saved example from the seeder looks like: yes.

**Weeks.** On the Aims form this is the int a steward fills for Creedmark. A saved example from the seeder looks like: 3.

**Review.** On the Aims form this is the text a steward fills for Creedmark. A saved example from the seeder looks like: Notes for review on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Aim | Season | Review | Evidence you accept | Seen this week | Weeks | Review |
| --- | --- | --- | --- | --- | --- | --- |
| Aim 1 | advent | 2026-12-02 | Evidence you accept 1 | yes | 3 | Notes for review on record 1. |
| Aim 2 | lent | 2026-12-03 | Evidence you accept 2 | no | 7 | Notes for review on record 2. |
| Aim 3 | ordinary | 2026-12-04 | Evidence you accept 3 | yes | 11 | Notes for review on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Aims can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts aims rows and households.
3. Open **Aims**. Edit a seeded row or create one.
4. Fill Aim, Season, Review, Evidence you accept, Seen this week, Weeks, Review.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Creedmark does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `faith_aims` when a household asks for its own copy.
- Remind stewards the day before a dated **Season** falls due.
- Let two people edit the same Creedmark row without overwriting each other’s last note.
- Keep a weekly digest that lists open aims rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

