# TODO: Pemasukan Service Update Plan Steps

## Steps Completed
- [x] 1. Create Layanan model
- [x] 2. Update layanan migration, create new Pemasukan alter migration

- [x] 3. Create LayananSeeder and seed services
- [x] 4. Update Pemasukan model (fields, relations, scopes)

- [x] 5. Update PemasukanController (pass layanans, store/update logic, remove status)

- [x] 6. Update views: create/edit (dynamic select, checkboxes, JS auto-fill), index/show (remove status)

- [ ] 7. Update PemasukanFactory
- [ ] 8. Check/update LaporanController (search for status_bayar references)
- [ ] 9. Test create/edit/store, run migrations/seeds
- [ ] 10. Remove old TODO if done

Run `php artisan migrate` after migrations, `php artisan db:seed --class=LayananSeeder`.
