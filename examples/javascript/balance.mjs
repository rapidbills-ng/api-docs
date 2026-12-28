const key = process.env.RAPIDBILLS_API_KEY;
if (!key) throw new Error("Set RAPIDBILLS_API_KEY");

const response = await fetch("https://www.rapidbills.ng/api/reseller/v1/user-balance/", {
  headers: { Authorization: `Bearer ${key}` },
  signal: AbortSignal.timeout(15000),
});
if (!response.ok) throw new Error(`HTTP ${response.status}`);
const body = await response.json();
if (body.status !== "true") throw new Error("Balance request failed");
console.log(body.data.main_balance);
