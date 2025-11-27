# EasyTalk Backend

This is the PHP/Yii2 backend for the EasyTalk application.

## Prerequisites

- PHP >= 7.4
- Composer

## Installation

1.  Install dependencies:
    ```bash
    composer install
    ```

2.  Configure the application:
    -   Open `config/params.php` and set your `geminiApiKey`.

3.  Initialize the database (already done, but if needed):
    ```bash
    php init_db.php
    ```

## Running

Start the built-in PHP server:

```bash
php -S localhost:8080 -t web
```

## API Endpoints

-   `POST /api/login` - Login
-   `POST /api/register` - Register
-   `GET /api/records` - Get saved records
-   `POST /api/records` - Save a record
-   `DELETE /api/records/{id}` - Delete a record
-   `GET /api/settings` - Get user settings
-   `POST /api/settings` - Update settings
-   `POST /api/chat` - Process audio and get AI reply
-   `POST /api/tts` - Generate speech from text
