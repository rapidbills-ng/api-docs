#!/usr/bin/env bash
set -eu
curl --silent --show-error --fail-with-body \
  -H "Authorization: Bearer ${RAPIDBILLS_API_KEY:?Set RAPIDBILLS_API_KEY}" \
  https://www.rapidbills.ng/api/reseller/v1/user-balance/
