# TODO - Dashboard currency & zero profit fix

## Plan validation
- [x] Identify where dashboard profit/Booked Room values are computed.
- [x] Locate all ₹ / &#8377 occurrences.

## Fix profit showing 0
- [x] Update `admin/dashboard.php` to compute Profit using `payment.finaltotal` and ensure the correct payment fields are used.

## Replace ₹ with $
- [ ] Replace currency symbol in `admin/dashboard.php` (currently `&#8377`).
- [ ] Replace other occurrences of `₹` / `&#8377` / `&#8377;` across PHP/HTML/CSS (invoices, etc.).

## Verification
- [ ] Reload dashboard and confirm Total Booked Room and Profit reflect inserted records.
- [ ] Check profit chart renders non-empty data.


