import json
import os
from urllib.request import Request, urlopen

key = os.environ["RAPIDBILLS_API_KEY"]
request = Request(
    "https://www.rapidbills.ng/api/reseller/v1/user-balance/",
    headers={"Authorization": f"Bearer {key}"},
)
with urlopen(request, timeout=15) as response:
    body = json.load(response)
if body.get("status") != "true":
    raise SystemExit("Balance request failed")
print(body["data"]["main_balance"])
