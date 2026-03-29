# Pemasukan Filter Cards

## Plan Steps:
- [ ] Step 1: Update PemasukanController::index() to filter by status_bayar based on ?filter= (semua|lunas|belum_lunas)
- [ ] Step 2: Add 3 filter cards in resources/views/pemasukan/index.blade.php with active state
- [ ] Step 3: Test

## Details:
- Controller: $filter = request('filter', 'semua'); query filter on status_bayar
- View: Cards with links ?filter=semua etc, Tailwind styled, active bg-blue

