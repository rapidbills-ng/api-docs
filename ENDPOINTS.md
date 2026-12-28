# Reseller API v1

Append each path to https://www.rapidbills.ng/api/reseller/v1 including the trailing slash. See [transaction handling](guides/transactions.md) for required headers and service-specific quote fields.

| Method | Path | Operation | Required body fields |
|---|---|---|---|
| GET | `/profile/` | Get API reseller profile | — |
| POST | `/reset-key/` | Rotate API key | — |
| GET | `/catalog/` | Get providers and product catalog | — |
| GET | `/pricing/` | Get tier pricing | — |
| POST | `/quote/` | Quote the current RapidBills wallet debit | service |
| GET | `/transactions/{tx_ref}/` | Get transaction fulfilment status | — |
| GET | `/user-balance/` | Get reseller wallet balance | — |
| POST | `/buy-airtime/` | Buy airtime | provider_id, amount, number |
| POST | `/buy-data/` | Buy data bundle | bundle_id, number |
| POST | `/buy-power/` | Pay electricity bill | provider_id, amount, meter_type, meter_number |
| POST | `/validate-power/` | Validate an electricity meter | provider_id, meter_type, meter_number |
| POST | `/buy-cable/` | Buy cable or streaming plan | plan_id, card_number |
| POST | `/validate-cable/` | Validate a cable smartcard or account number | plan_id, card_number |
| POST | `/buy-exam/` | Buy exam result checker pin | exam_id |
| POST | `/buy-gift-card/` | Buy RapidBills gift card | amount |
| POST | `/redeem-gift-card/` | Redeem RapidBills gift card | code |
