# GSS - Agriculture Management System

## About The Project

GSS is a comprehensive Agriculture Management System built with Laravel and Livewire. It is designed to help farmers and organizations manage their farms, crops, and IoT devices efficiently.

### Key Features

*   **Dashboard**: Real-time overview of your agricultural assets, including farm counts, device status, and crop distribution.
*   **Farm Management**: 
    *   Create and manage detailed farm profiles.
    *   Interactive map integration (Leaflet) for precise farm location tracking.
    *   Assign teams and crops to specific farms.
*   **Device Management**:
    *   Track IoT devices deployed across farms.
    *   Monitor device status (Active, Inactive, Maintenance).
    *   Unique device identification and association with farms.
*   **Crop Management**: Maintain a catalog of crops and link them to production areas.
*   **User & Team Management**: Role-based access control and team collaboration features powered by Laravel Jetstream.

## Technology Stack

*   **Framework**: [Laravel](https://laravel.com)
*   **Frontend**: [Livewire](https://livewire.laravel.com), [Blade](https://laravel.com/docs/blade), [AdminLTE](https://adminlte.io)
*   **Maps**: [Leaflet.js](https://leafletjs.com)
*   **Database**: MySQL

## Getting Started

### Prerequisites

*   PHP 8.2+
*   Composer
*   Node.js & NPM
*   MySQL

### Installation

1.  Clone the repository:
    ```sh
    git clone https://github.com/yourusername/GSS.git
    cd GSS
    ```

2.  Install PHP dependencies:
    ```sh
    composer install
    ```

3.  Install NPM dependencies:
    ```sh
    npm install
    ```

4.  Configure environment:
    ```sh
    cp .env.example .env
    php artisan key:generate
    ```
    *Update `.env` with your database credentials.*

5.  Run migrations and seeders:
    ```sh
    php artisan migrate --seed
    ```

6.  Start development server:
    ```sh
    php artisan serve
    ```
    And in a separate terminal for assets (if using Vite):
    ```sh
    npm run dev
    ```

## Usage

*   **Login**: Access the application and log in with your credentials.
*   **Navigate**: Use the sidebar to access Farms, Crops, and Devices.
*   **Manage**: Use the CRUD interfaces to manage your agricultural data.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

[MIT](https://opensource.org/licenses/MIT)
