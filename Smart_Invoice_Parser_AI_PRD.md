# Product Requirements Document (PRD)

**Project Title:** Smart Invoice Parser AI
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Freelancers, Small Business Owners.

## 1. Executive Summary & Objective
Manual data entry for expenses is awful. The "Smart Invoice Parser AI" allows users to upload an image or PDF of a receipt. The Laravel backend uses OCR (via Tesseract or OpenAI Vision) to read the receipt, extracting the Vendor, Date, Total Amount, and Line Items into a structured database for accounting exports.

## 2. Core Features & Capabilities
- **Multi-Format Upload:** Handles `.pdf`, `.jpg`, and `.png` file uploads securely.
- **Vision Integration:** Passes the image to OpenAI's Vision API with a strict JSON-schema prompt.
- **Expense Dashboard:** Displays parsed receipts in a DataTables.js grid, allowing the user to edit/correct the AI's extraction before exporting to CSV.

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** OCR & Financial Tooling.
- **Dependencies:** `openai-php/client`, `intervention/image`.

### 3.1 Required Directory Structure
```text
Smart_Invoice_Parser_AI/
├── Smart_Invoice_Parser_AI_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Controllers/InvoiceController.php
│   ├── Services/VisionParser.php
│   └── Models/Expense.php
├── public/
│   └── index.php
└── routes/
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "FinTech/Accounting" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Init Smart Invoice Parser`.
  - **Commit 2:** Message: `Add image/PDF upload handling`.
  - **Commit 3:** Message: `Integrate Vision API for receipt parsing and structured DB insertion`.

## 5. Security & Edge Cases
- **Image Compression:** Users will upload 10MB photos of a receipt from their iPhone. Sending 10MB images to an API is slow and expensive. The backend MUST use a library like Intervention Image to compress and resize the image down to <1MB before sending it to the Vision API.
