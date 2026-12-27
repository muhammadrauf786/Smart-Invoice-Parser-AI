# Security Policy

Supported version: v0.1.0, the initial public release.

Upload routes are public and guest expenses are saved under user 1, there is no rate limit or quota, mock mode fabricates a coffee shop expense with no label, model JSON is unvalidated and malformed replies raise an uncaught TypeError, missing fields default silently, provider errors are shown to users, and receipt images are stored with no retention rule and sent to an external provider with no redaction. Do not use this with real financial documents until authentication, validation, review, and privacy rules are built.

Report vulnerabilities through the repository issue tracker, or contact the maintainer through https://muhammadrauf.com/ai-solutions/ for sensitive reports. Never post real keys or receipts in an issue.
