# From quote to fulfilment

All paths use `https://www.rapidbills.ng/api/reseller/v1`. Include `Authorization: Bearer YOUR_API_KEY` and send JSON bodies with `Content-Type: application/json`.

## 1. Find a product

Use `GET /catalog/` for available products and identifiers, then `GET /pricing/` for your tier. Refresh cached data when the catalog version changes. For electricity or cable, use [the validation endpoints](../ENDPOINTS.md) and confirm the customer details before charging.

## 2. Preview the wallet debit

Send `POST /quote/` with a service and its inputs. A quote lasts five minutes, is non-binding and creates no transaction.

| Service | Additional inputs |
| --- | --- |
| `data` | `bundle_id` |
| `airtime` | `provider_id`, `amount` |
| `electricity` | `provider_id`, `amount` |
| `cable` | `plan_id` |
| `exam` | `exam_id` |
| `giftcard` | `amount` |

For example, replace 123 with a current bundle ID.

```json
{"service":"data","bundle_id":123}
```

## 3. Submit one order

After customer confirmation, send the [purchase request](../ENDPOINTS.md). For data, use `POST /buy-data/` with the same bundle ID and the recipient's `number` as a string so it retains its leading zero.

Generate a unique `Idempotency-Key` of up to 128 characters per logical action. Persist it with the order before sending. Purchases, gift card redemption and API key rotation require this header. For a timeout, retry with the **same key and unchanged body**. A completed replay can include `idempotent_replay: true`.

## 4. Reconcile the result

Save the returned transaction reference. Query `GET /transactions/{tx_ref}/` with the reference in place of the placeholder. Distinguish the request's string status from the transaction's fulfilment state.

| Result | What to do |
| --- | --- |
| HTTP 202 or `pending` | Wait and check again with increasing intervals. Avoid submitting another purchase. |
| `successful` | Mark the order fulfilled once. |
| `failed` or `failed_refunded` | Record the outcome and reconcile the wallet before offering another order. |
| `requires_action` | Pause automated retries and review with support. |
| HTTP 400 | Check fields, product IDs, wallet funds and format header. |
| HTTP 404 | Check the product ID or transaction reference and reseller account. |
| HTTP 409 | Check for a request in progress or a reused key with a changed body. Reconcile the original action first. |

Example conflict response

```json
{"status":"false","message":"Idempotency-Key was already used with a different payload."}
```
