# Docker template for PHP projects

This repository provides a starting template for PHP application development.

It contains:

- NGINX webserver
- PHP FastCGI Process Manager with PDO MySQL support
- MariaDB (GPL MySQL fork)
- PHPMyAdmin
- Composer
- Composer package [nikic/fast-route](https://github.com/nikic/FastRoute) for routing

## Setup

1. Install Docker Desktop on Windows or Mac, or Docker Engine on Linux.
1. Clone the project

## Usage

In a terminal, from the cloned project folder, run:

```bash
docker compose up
```

### Composer Autoload

This template is configured to use Composer for PSR-4 autoloading:

- Namespace `App\\` is mapped to `app/src/`.

To install dependencies and generate the autoloader, run:

```bash
docker compose run --rm php composer install
```

If you add new classes or change namespaces, regenerate the autoloader:

```bash
docker compose run --rm php composer dump-autoload
```

Example usage is wired in `app/public/index.php` and a sample class exists at `app/src/hello.php`.

### NGINX

NGINX will now serve files in the app/public folder.

Go to [http://localhost/hello.php](http://localhost/hello.php). You should see a hello world message.

### PHPMyAdmin

PHPMyAdmin provides basic database administration. It is accessible at [localhost:8080](localhost:8080).

Credentials are defined in `docker-compose.yml`. They are: developer/secret123

### Stopping the docker container

If you want to stop the containers, press Ctrl+C.

Or run:

```bash
docker compose down
```

### Fernando Vazquez Juarez - 737242 - Comments

- Credentials

Some passwords are the same for max security...👀

leon.kennedy@aol.com / 123

gamora@whoberi.com / 123

zog@mars.com /123

estela@log.com / abc

### Coding patter - MVC

- User and Profile use Models, the Message and Like features use associative arrays. This decision was made because those features rely on JOINs by merging info from the profiles and messages, and: 'associative arrays offer a more flexible structure for handling these data sets without the overhead of complex DTO mapping'

### Compliance

### GDPR

- Using **password_hash**
- Implementing **PDO Prepared Statements**
- **Terms of Service** and **Cookie Policy** - Views/partials/footer
- Allowing users to manage/delete their Likes - UserController via deleteAccount

### WCAG

- Includes **Alt text** for all uploaded images
- **High-contrast UI elements** due to dark theme
- Implements **Bootstrap** for a fully responsive and operable layout.
- Clear and cool **PHP-driven feedback alerts** for user actions

### Security configuration

- Database credentials are included in Database.php to ensure the Docker container connects without requiring extra configuration steps during grading. Also, I could even remove them since we got the functional boilerplate from class
