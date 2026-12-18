
# Between Pages

**Every page is a new beginning.**

Between Pages is a web-based personal reading tracker designed to help readers organize their book collections, monitor reading progress, set reading goals, and document their reading experiences.

The application integrates the Open Library API for book discovery and uses Docker for consistent application deployment and database management.

## Academic Project

- Course: IT 120 — Integrative Programming and Technologies 2
- Project: Dockerized Application — Containerization and Deployment of a Web-Based System Using Docker
- Project Option: Option 2 — Development of a New Web-Based System
- Software Design Pattern: Model-View-Controller (MVC)

## System Features

| Feature | Description |
|---|---|
| User Authentication | Account registration, login, logout, and password management. |
| Dashboard | Overview of personal reading activities, library records, and reading goals. |
| Discover Books | Search for books using the Open Library API. |
| My Library | Add, view, update, and remove personal book records. |
| Reading Lists | Create and manage personalized book collections. |
| Reading Progress | Track current pages, reading status, and completion percentage. |
| Reading Journal | Record personal book ratings and reviews. |
| Favorites | Mark and organize favorite books. |
| Reading Goals | Set and monitor annual reading targets. |
| Reading Statistics | Visualize reading activities, book preferences, and spending. |
| Favorite Quotes | Save memorable quotations, page numbers, and personal reflections. |
| Profile Customization | Personalize account information, biography, favorite genre, and avatar color. |

### Additional Book Management Features

- Manual book entry
- Personal book information customization
- Custom book cover uploads
- Edition, publisher, and ISBN information
- Book format and quantity tracking
- Acquisition and purchase information
- Personal book notes
- Search, filtering, and sorting

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend web application framework |
| PHP 8.3 | Server-side programming language |
| Laravel Blade | Server-side template engine |
| Laravel Breeze | Authentication scaffolding |
| Tailwind CSS | User interface styling |
| Alpine.js | Interactive user interface components |
| JavaScript | Client-side functionality |
| Chart.js | Data visualization |
| MySQL 8.4 | Relational database management |
| Apache | Web server |
| Open Library API | External book discovery service |
| Composer | PHP dependency management |
| Node.js 22 and npm | Frontend dependency management |
| Vite | Frontend asset compilation |
| Docker | Application containerization |
| Docker Compose | Multi-container orchestration |
| Git and GitHub | Version control and source code hosting |

## Software Design Pattern

### Model-View-Controller (MVC)

Between Pages implements the Model-View-Controller design pattern through the Laravel framework.

MVC separates the application into three main components:

- Model — Manages application data, database relationships, and data-related logic.
- View — Displays information and provides the user interface.
- Controller — Handles incoming requests, validates user input, coordinates application operations, and returns responses.

### MVC Architecture

```mermaid
flowchart LR
    U[User] --> R[Laravel Routes]
    R --> C[Controller]
    C --> M[Model]
    M <--> D[(MySQL Database)]
    M --> C
    C --> V[Blade View]
    V --> U
```

### MVC Implementation

The My Library module demonstrates the implementation of MVC.

| Component | Implementation |
|---|---|
| Model | app/Models/Book.php |
| Model | app/Models/UserBook.php |
| Controller | app/Http/Controllers/LibraryController.php |
| View | resources/views/library/index.blade.php |
| Routes | routes/web.php |

When a user accesses My Library:

1. Laravel receives the request through the defined route.
2. LibraryController processes the request.
3. The models retrieve the authenticated user's book records from MySQL.
4. The controller passes the retrieved data to the Blade view.
5. The view displays the user's personal library.

### Benefits of MVC

- Separation of application responsibilities
- Improved code organization
- Easier maintenance and debugging
- Reusable models and interface components
- Improved scalability and collaboration

### Limitations of MVC

- Requires familiarity with the responsibilities of each component.
- Introduces additional files and application structure.
- Requires proper coordination between models, views, and controllers.

## Docker Architecture

Between Pages uses two services managed through Docker Compose.

| Service | Container Name | Description |
|---|---|---|
| app | between-pages-app | Laravel application running on PHP 8.3 and Apache |
| db | between-pages-db | MySQL 8.4 database server |

```mermaid
flowchart TD
    U[User Browser] -->|localhost:8080| A[Application Container]
    A -->|Internal Port 3306| D[MySQL Container]
    A --> B[(book-covers Volume)]
    D --> M[(mysql-data Volume)]
    A -->|HTTPS| O[Open Library API]
```

### Docker Network

Both containers communicate through a dedicated bridge network named between-pages-network.

The Laravel application connects to MySQL using the Docker Compose service name db.

### Port Configuration

| Service | Host Port | Container Port |
|---|---|---|
| Laravel Application | 8080 | 80 |
| MySQL Database | Not published | 3306 |

The application is accessible through localhost. The database communicates internally through the Docker network.

### Persistent Volumes

| Volume | Purpose |
|---|---|
| mysql-data | Preserves MySQL database records |
| book-covers | Preserves uploaded book cover images |

Persistent volumes allow application data to remain available after containers are stopped, removed, or recreated.

### Multi-Stage Docker Build

The Dockerfile uses two build stages:

1. Frontend Build
   - Uses Node.js 22.
   - Installs frontend dependencies using npm ci.
   - Compiles frontend assets using Vite.

2. Application Build
   - Uses PHP 8.3 with Apache.
   - Installs required PHP extensions.
   - Installs Laravel dependencies using Composer.
   - Copies the compiled frontend assets.
   - Configures Apache and Laravel storage permissions.

This approach eliminates the need to install PHP, Composer, Node.js, and MySQL separately on the host computer.

## Database Structure

The application uses seven primary database tables.

| Table | Purpose |
|---|---|
| users | User accounts and profile information |
| books | Shared book information |
| user_books | Personal library records, progress, ratings, reviews, and favorites |
| reading_lists | User-created reading lists |
| reading_list_books | Relationships between books and reading lists |
| reading_goals | Annual reading targets |
| favorite_quotes | Saved quotations and personal reflections |

Additional Laravel infrastructure tables support authentication, sessions, caching, queues, and migrations.

## Installation and Setup

### Prerequisites

- Docker Desktop or Docker Engine with Docker Compose
- Git
- Internet connection for downloading Docker images and dependencies
- Available local port 8080

PHP, Composer, Node.js, and MySQL do not need to be installed separately.

### Step 1: Clone the Repository

Replace YOUR-USERNAME with the GitHub repository owner's username.

```bash
git clone https://github.com/arcadiov/between-pages.gitbetween-pages.git
cd between-pages
```

### Step 2: Create the Environment File

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For Linux or macOS:

```bash
cp .env.example .env
```

### Step 3: Configure Database Credentials

Open the .env file and configure the following values:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=between_pages
DB_USERNAME=between_pages
DB_PASSWORD=
DB_ROOT_PASSWORD=
```

Set DB_PASSWORD and DB_ROOT_PASSWORD to your own non-empty, strong passwords before continuing.

Do not upload the configured .env file to GitHub.

### Step 4: Build the Application Image

Ensure Docker is running.

```bash
docker compose build
```

The first build may take several minutes because Docker downloads the required images and installs application dependencies.

### Step 5: Generate the Application Key

Run the following command to generate a Laravel application key:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copy the generated key into APP_KEY in your local .env file.

```env
APP_KEY=YOUR_GENERATED_KEY
```

Replace YOUR_GENERATED_KEY with the complete generated value.

### Step 6: Start the Containers

```bash
docker compose up -d
```

### Step 7: Run Database Migrations

```bash
docker compose exec app php artisan migrate
```

### Step 8: Verify the Containers

```bash
docker compose ps
```

The application container should be running, and the database container should be healthy.

### Step 9: Access the Application

Open the following address in your browser:

http://localhost:8080

Register a new account to begin using Between Pages.

## Docker Container Management

| Operation | Command |
|---|---|
| Check Docker version | docker --version |
| Check Compose version | docker compose version |
| Build application image | docker compose build |
| Create and start containers | docker compose up -d |
| List project containers | docker compose ps |
| List all project containers | docker compose ps -a |
| Stop containers | docker compose stop |
| Start stopped containers | docker compose start |
| Restart containers | docker compose restart |
| View Docker images | docker images |
| View Docker networks | docker network ls |
| View Docker volumes | docker volume ls |
| View application logs | docker compose logs app |
| View database logs | docker compose logs db |
| Remove project containers | docker compose down |
| Rebuild after source changes | docker compose up -d --build |

### Container Inspection

Inspect the application container status:

```bash
docker inspect --format '{{.State.Status}}' between-pages-app
```

Inspect database volume mounts:

```bash
docker inspect --format '{{json .Mounts}}' between-pages-db
```

Avoid publicly sharing full container inspection output because it may contain confidential environment variables.

### Database Verification

Check the database connection:

```bash
docker compose exec app php artisan db:show
```

Check migration status:

```bash
docker compose exec app php artisan migrate:status
```

### Data Persistence

Stop and remove the containers:

```bash
docker compose down
```

Recreate the containers:

```bash
docker compose up -d
```

Existing database records and uploaded book covers are retained through the configured named volumes.

Do not use docker compose down -v unless you intentionally want to delete the project's persistent volumes and stored data.

## Project Structure

```text
between-pages/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   ├── Models/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .dockerignore
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── compose.yaml
├── Dockerfile
├── package.json
├── package-lock.json
├── README.md
├── tailwind.config.js
└── vite.config.js
```

## External API Integration

Between Pages integrates the Open Library API to retrieve publicly available book information.

The retrieved information may include:

- Book title
- Author
- Publication year
- Book cover
- Estimated page count
- Subject or genre

Open Library API documentation:

https://openlibrary.org/developers/api

Book cover documentation:

https://openlibrary.org/dev/docs/api/covers

The application also supports manual book entry when a book is unavailable through the external API.

## System Limitations

- Book discovery requires an internet connection.
- Book information retrieved from Open Library may be incomplete or inaccurate.
- API-provided page counts may differ from specific book editions.
- The system is designed for personal reading management rather than commercial library operations.
- Email delivery is not configured by default. Authentication-related emails are written to application logs during local development.
- The Docker configuration is intended for local development and academic demonstration, not production deployment.

## Troubleshooting

### Docker Is Not Running

Start Docker Desktop or Docker Engine before executing Docker Compose commands.

### Port 8080 Is Already in Use

Stop the application using port 8080 or update the host port in compose.yaml and APP_URL in .env.

### Database Container Is Unhealthy

Verify that the database credentials in .env are configured correctly.

Check the database logs:

```bash
docker compose logs db
```

If a database volume already exists, changing passwords in .env alone does not update the existing MySQL user credentials.

### Application Key Is Missing

Generate a key:

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
```

Copy the generated key into APP_KEY in .env and recreate the application container:

```bash
docker compose up -d
```

### Application Changes Are Not Visible

Rebuild the application image:

```bash
docker compose up -d --build
```

Clear Laravel caches:

```bash
docker compose exec app php artisan optimize:clear
```

Refresh the browser.

### Database Tables Are Missing

Run the database migrations:

```bash
docker compose exec app php artisan migrate
```

## Security Considerations

- Confidential environment variables are excluded from version control.
- Laravel authentication protects personal application pages.
- User input is validated before processing.
- Personal records are scoped to the authenticated user.
- Laravel provides CSRF protection for applicable form submissions.
- Uploaded book cover images are validated by file type and size.
- MySQL is not directly exposed to the host network.
- The application port is restricted to localhost.

The default configuration uses local development settings. Additional security configuration is required before public deployment.

## System Screenshots

Selected system screenshots will be added to this section.

## Video Demonstration

The project demonstration video link will be added after recording and uploading the video.

## Project Developers

- Vanessa Arcadio
- Group Member Name

## Acknowledgments

- Laravel
- Docker
- Open Library
- Tailwind CSS
- Alpine.js
- Chart.js

## Academic Purpose

Between Pages was developed as an academic project for IT 120 — Integrative Programming and Technologies 2 to demonstrate web application development, software design pattern implementation, containerization, multi-container deployment, and persistent database management.
