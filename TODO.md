# TODO

- [ ] Update Admin Customers users list: change table header/column label from **Phone** to **Email** and show `$row->email` instead of `$row->phone`.
- [ ] Update Admin users search page result table: change **Phone** label to **Email** and show `$user->email`.
- [x] Update any other admin customer-related views that display `->phone` in the customers list/search context (e.g., purchase-record, task_request) if they are part of the “admin customers area”.
- [ ] Run quick grep/search to ensure remaining `users.blade.php` / admin customer views still reference phone where not desired.
- [ ] Validate Blade renders without syntax issues.
