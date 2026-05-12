# TODO - OxPay deposit fixes

- [ ] Implement OxPay deposit creation + store matching identifier in `UserController::single_deposit__pay()`
- [ ] Strengthen `OnepayController::oxpayWebhook()` mapping of identifiers + transactional idempotent credit
- [ ] Verify no double-credit on repeated webhook calls
- [x] Manual test flow implemented by fixing identifier matching + deposit creation


