# Try RapidBills.ng in Postman

1. Import [collection.json](collection.json) and [environment.json](environment.json). Select **RapidBills.ng | Production**.
2. Set the local value of `api_key` to your key without the Bearer prefix. Keep credentials and customer data out of shared values and exports.
3. Open **Start here → Get reseller wallet balance** and select **Send**. Check for HTTP 200 and `"status": "true"`.
4. Fetch the catalog. Set `quote_bundle_id` to a numeric bundle ID and send the quote request. This previews the cost without charging your wallet.

## Live actions

Run individual requests only. Use a Postman runtime that supports `pm.execution.skipRequest()`. Other clients may ignore scripts. The collection targets production.

Fill in the variables shown in the request body. For example, buying data uses `buy_data_bundle_id` and `buy_data_number`. Set `idempotency_key` according to the [retry guide](../guides/transactions.md).

Purchases, redemption and key rotation are skipped unless you set the local `confirm_action` to the exact action in the request description, such as `buy-data`. The script clears confirmation before sending. Key rotation changes your credentials and can interrupt live integrations.

For transaction lookup, set `tx_ref` to your reference. To try nested responses, add `X-RapidBills-Response-Format: nested-v1` to the request.
