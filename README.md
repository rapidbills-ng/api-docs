# RapidBills.ng Reseller API

Integrate airtime, data bundles, electricity, cable TV, exam PINs and RapidBills gift cards into your application in Nigeria.

[Developer portal](https://www.rapidbills.ng/api-reseller/docs/) · [16 endpoints](ENDPOINTS.md) · [Open in Postman](https://www.postman.com/rapidbills-ng/rapidbills-ng-api/) · [Postman setup](postman/) · [Transactions and retries](guides/transactions.md)

> **Production API.** Purchases can debit your wallet. Start with a balance check or a quote. Keep your API key on your server.

## Check your balance

Get your key from your [RapidBills.ng reseller account](https://www.rapidbills.ng/vtu-api/). Set `RAPIDBILLS_API_KEY` in your local environment using your secret manager. Use the key alone, without the Bearer prefix.

```bash
curl --silent --show-error --fail-with-body \
  -H "Authorization: Bearer ${RAPIDBILLS_API_KEY:?Set RAPIDBILLS_API_KEY}" \
  https://www.rapidbills.ng/api/reseller/v1/user-balance/
```

Example response with fictional balances

```json
{
  "status": "true",
  "message": "Balance fetched successfully.",
  "data": {
    "main_balance": "1500.00",
    "cashback_balance": "0.00",
    "funding_accounts": []
  }
}
```

Compare `status` as a string. A nonempty string such as `"false"` can evaluate as truthy. Treat balances as decimal strings and keep funding account details private.

### Run a server-side example

| Example | Command |
| --- | --- |
| [Python 3](examples/python/balance.py) | `python examples/python/balance.py` |
| [Node.js 18+](examples/javascript/balance.mjs) | `node examples/javascript/balance.mjs` |
| [PHP 8 with cURL](examples/php/balance.php) | `php examples/php/balance.php` |
| [Bash with cURL](examples/curl/balance.sh) | `bash examples/curl/balance.sh` |

## Choose a response format

| Format | OpenAPI 3.0.3 | Request header |
| --- | --- | --- |
| Default v1 | [JSON](openapi.json) · [YAML](openapi.yaml) | Omit the format header |
| Nested v1 | [JSON](openapi-nested.json) · [YAML](openapi-nested.yaml) | `X-RapidBills-Response-Format: nested-v1` |

Nested v1 groups business fields under `data`. Send the header on every request when using the nested schemas. Both formats use the same production URL and credentials. If your client imports the Authorization field as an API key, enter the full value `Bearer YOUR_API_KEY`.

## Next steps

Read the [transaction guide](guides/transactions.md) before taking orders. See the [changelog](CHANGELOG.md) for documentation updates. Report documentation errors in GitHub issues with synthetic examples. For account or payment help, [contact support privately](https://www.rapidbills.ng/contact/).
