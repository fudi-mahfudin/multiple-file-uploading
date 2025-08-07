# Multiple File Uploader with Chunking and Real-time Progress

This project provides a robust solution for uploading multiple files, featuring chunked uploads, real-time progress updates, and server-side media processing. It's built with a modern stack, combining **Laravel** for the backend, **Vue.js** with **Inertia** for the frontend, and **Soketi** for real-time communication.

-----

## Features

  - **Multiple File Upload:** Supports simultaneous upload of multiple files.
  - **Chunked Uploads:** Files are split into smaller chunks and uploaded sequentially, improving reliability for large files and resuming uploads.
  - **Real-time Progress:** Users can monitor the upload progress in real-time via WebSockets.
  - **Media Encoding (FFmpeg):** Integrates FFmpeg for server-side processing and encoding of uploaded media files.
  - **Laravel Echo & Soketi:** Utilizes Laravel Echo for broadcasting events and Soketi as a self-hosted WebSocket server.
  - **Vue.js & Inertia.js:** A modern and reactive frontend experience powered by Vue.js, seamlessly integrated with Laravel using Inertia.js.

-----

## Technologies Used

### Backend

  - [**Laravel 12**](https://laravel.com/docs/12.x): PHP Framework for robust web applications.
  - [**Laravel Echo**](https://laravel.com/docs/12.x/broadcasting): Simplifies WebSocket communication on the client-side.
  - [**FFmpeg**](https://ffmpeg.org/): A complete, cross-platform solution to record, convert, and stream audio and video.

### Frontend

  - [**Vue.js 3**](https://vuejs.org/): Progressive JavaScript framework for building user interfaces.
  - [**Inertia.js**](https://inertiajs.com/): A "middleware" that allows you to build single-page Vue, React, or Svelte apps using classic server-side routing and controllers.

### Real-time

  - [**Soketi**](https://docs.soketi.app/): A fast, secure, and open-source WebSocket server, compatible with the Pusher protocol.

-----

## Prerequisites

Before you begin, ensure you have the following installed on your system:

  - **PHP:** ^8.2
  - **Composer:** Latest version
  - **Node.js:** ^22.x
  - **Soketi:** Tested on Node.js 16.x
  - **NPM or Yarn:** For managing JavaScript dependencies
  - **FFmpeg:** Installed and accessible via your system's PATH. You can download it from [ffmpeg.org](https://ffmpeg.org/download.html) or install it via your package manager (e.g., `sudo apt install ffmpeg` on Ubuntu, `brew install ffmpeg` on macOS).

-----

## Installation

Follow these steps to get the project up and running on your local machine.

### 1\. Clone the Repository

```bash
git clone <your-repository-url>
cd <your-project-directory>
```

### 2\. Install PHP Dependencies

```bash
composer install
```

### 3\. Configure Environment Variables

Copy the example environment file and generate an application key:

```bash
cp .env.example .env
php artisan key:generate
```

Edit the `.env` file and configure your database connection (for SQLite) and broadcasting settings:

```dotenv
# Database Configuration (for SQLite)
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/your/database.sqlite # e.g., database/database.sqlite

# Broadcasting Configuration (for Soketi)
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=app-id # Use a unique ID, e.g., 'your-app-id'
PUSHER_APP_KEY=app-key # Use a unique key, e.g., 'your-app-key'
PUSHER_APP_SECRET=app-secret # Use a unique secret, e.g., 'your-app-secret'
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

**Note:** For `PUSHER_APP_ID`, `PUSHER_APP_KEY`, and `PUSHER_APP_SECRET`, you can use any string values you prefer, as long as they match the configuration in Soketi.

### 4\. Run Database Migrations

First, ensure you have an empty `database.sqlite` file in your `database/` directory (or the path you specified in `DB_DATABASE`). You can create it manually:

```bash
touch database/database.sqlite
```

Then, run the migrations:

```bash
php artisan migrate
```

### 5\. Install JavaScript Dependencies

```bash
npm install # or yarn install
```

### 6\. Install and Configure Soketi

Soketi can be installed globally or as a local dependency.

#### Global Installation (Recommended for development)

```bash
npm install -g @soketi/soketi
```

#### Start Soketi Server

In a separate terminal, start the Soketi server:

```bash
soketi start
```

By default, Soketi runs on `http://127.0.0.1:6001`. Ensure this matches your `PUSHER_HOST` and `PUSHER_PORT` in `.env`.

### 7\. Compile Frontend Assets

```bash
npm run dev # For development with hot reloading
# or
npm run build # For production
```

### 8\. Start Laravel Development Server

```bash
php artisan serve
```

Your application should now be accessible at `http://127.0.0.1:8000` (or whatever port `php artisan serve` indicates).

-----

## Usage Instructions

1.  **Navigate to the Upload Page:** Once the application is running, open your web browser and go to the root URL (e.g., `http://127.0.0.1:8000`). You should see the file upload interface.
2.  **Select Files:** Click the "Browse" or "Choose Files" button to select one or more files from your computer.
3.  **Upload:** The upload process will start automatically or after you click an "Upload" button (depending on your UI implementation). You will see real-time progress for each file.
4.  **Processing:** After a file is fully uploaded, the backend will initiate FFmpeg processing (if it's a media file). You might see a "Processing" status until it's complete.
5.  **View Uploaded Files:** Once processed, the files should be listed or displayed in the application.