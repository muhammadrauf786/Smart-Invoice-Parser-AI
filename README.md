# Smart Invoice Parser AI: Receipt Photo to Expense Sketch

A Laravel sketch that uploads a receipt photo, compresses it, asks a vision model for vendor, date, total, and line items, and saves an expense row.

Write-up with honest limits: https://muhammadrauf.com/smart-invoice-parser-ai-receipt-expense-laravel/

## Honest scope first

This is an upload controller, a vision parser service, and an expense model, not a finished invoice or expense product. Do not point it at real books until the guards below exist.

- No PDF: the README and requirements document promise PDF, JPG, and PNG, but validation allows jpeg, png, and jpg images only, so PDF invoices are rejected. No PDF text extraction, page rendering, multi page handling, or email ingestion.
- Mock fabricates expenses: an absent key defaults to mock and returns a fixed Mock Coffee Shop receipt dated 2026-07-29 totalling 15.50, which is saved as a real expense with a success message and no mock label. An empty key attempts a live call and shows the provider error to the user.
- No money validation: model JSON is decoded with no schema check. Malformed JSON returns null against an array return type and raises an uncaught TypeError. Missing fields default to Unknown vendor, today, and 0.00 total, still reported as success. No currency, tax, subtotal, invoice number, category, or payment method fields, line items are never summed against the total, and there is no duplicate detection or confidence score.
- Public upload: both routes have no authentication, guest expenses are saved under user 1, and there is no rate limit or quota, so strangers can spend model budget and file rows in the first account.
- Accuracy is unmeasured: images are scaled to 1200 pixels, JPEG quality 70, model detail low, reply capped at 500 tokens, model name hardcoded to an older vision preview. No sample receipts, fixture set, or accuracy tests prove those settings keep small receipt text readable.
- Privacy is undecided: original receipts are stored with no retention or delete rule, compressed temp files are cleaned only on success, and images go to an external provider with no notice or redaction.
- The shell is missing: no artisan, bootstrap, configuration, migrations, user model, base controller, environment example, lockfile, or tests. The invoices index view is not committed, so the promised dashboard, edit and correct flow, and CSV export do not exist. Composer type is project, not package. The old README setup example contained a key shaped value; it is removed here, and if it was ever real it must be revoked and rotated.
- The requirements document contains a backdating commit strategy. It was not followed: dates in the release and changelog are labelled honestly and nothing is backdated.

## What is in the code

- Invoice controller with image upload validation, storage, compression, parsing, expense save, and success message.
- Vision parser service with image compression, mock mode, vision prompt, and fence stripping.
- Expense model with vendor, date, total, line items, and receipt path.

## Installation

The committed code cannot assemble until the missing Laravel shell, views, and migrations are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Smart-Invoice-Parser-AI.git
cd Smart-Invoice-Parser-AI
composer install
```

Keep it local with sample receipts until authentication, validation, review, and duplicate checks exist.

## Configuration

Environment variable names referenced by the code:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. An absent key selects fabricating mock mode and an empty key leaks provider errors, both of which must be fixed before real use. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add a fixture set of receipts and invoices with known vendor, date, currency, tax, total, and line items, and cover PDF rejection, mock labelling, empty key failure, malformed JSON, missing fields, reconciliation mismatch, duplicates, guest upload, and field level accuracy reporting.

Dependencies, Laravel, image compression, and vision models were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell, views, migrations, environment example, lockfile, tests.
2. Authenticate uploads and lists, ownership on every row, no fallback user, rate limits and quotas.
3. Accept PDF invoices properly, text extraction for born digital files, rendering plus OCR for scans.
4. Schema validation, currency and tax fields, reconciliation, review screen with confidence, duplicate checks, labelled mock that cannot write to the ledger.
5. Retention, delete, and redaction rules, measured accuracy against fixtures, then dashboard and exports.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Sample receipts only in issues and tests, never real financial documents or keys.

## License

MIT, see [LICENSE](LICENSE).
