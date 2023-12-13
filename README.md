# Smart Invoice Parser AI

A FinTech tool for freelancers and small businesses that uses AI to parse images of receipts. Upload a photo, and the app leverages OpenAI Vision to extract structured data (Vendor, Date, Total, and Line Items) into your database.

## Features
- **Multi-Format Upload:** Supports PDF, JPG, and PNG uploads securely via Laravel.
- **Image Compression:** Uses `intervention/image` to resize large 10MB iPhone photos down to <1MB before sending them to the Vision API, saving latency and token costs.
- **Vision Integration:** Strict JSON-schema prompts to ensure the LLM returns easily parsable structured data.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy the environment file and generate the key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your OpenAI Key to `.env`:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Link storage and migrate:
   ```bash
   php artisan storage:link
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```
