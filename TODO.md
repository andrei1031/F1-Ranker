# F1 Ranker - Fix Empty Rankings Task

## Plan Breakdown:

1. [ ] Run migrations fresh and seed database (`php artisan migrate:fresh --seed`)
2. [ ] Verify teams created (`php artisan tinker` -> `App\\Models\\Team::count()`)
3. [ ] Test rankings page shows 11 teams
4. [ ] Login test user and test drag-drop ranking save

Current step: 1/4
