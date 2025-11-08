# WebLearning

A learning-focused Laravel web application created to explore and practice core Laravel concepts. This repository contains my first Laravel project (built last year) and demonstrates foundational features such as routing, controllers, models, views, database migrations and seeding, and basic authentication patterns. It is provided as-is and can be a useful portfolio piece or a starting point for further learning and improvement.

Important maintainer note
- I wrote this project last year using Laravel. Since then I moved my focus to .NET and I no longer actively maintain this repository.
- I do not remember all implementation details and the codebase may contain bugs, insecure patterns, or outdated dependencies.
- Treat this repository as an educational/resume project rather than production-ready software.

Table of contents
- Project status
- Key concepts demonstrated
- Requirements
- Quick start (local)
- Common tasks
- Known issues & security notes
- Contributing
- License & contact

Project status
- Status: Archive / Not actively maintained
- Purpose: learning and portfolio
- Tested: Basic manual testing only (no guarantee of full test coverage)

Key concepts demonstrated
- Laravel MVC structure: routes, controllers, views, models
- Database migrations and seeders
- Eloquent relationships and CRUD operations
- Basic authentication and authorization patterns (where implemented)
- Front-end integration (basic asset tooling)
- Environment configuration via .env

Requirements
- PHP (version compatible with the Laravel release used in this repo)
- Composer
- A supported database (MySQL, MariaDB, or SQLite for quick testing)
- Node.js & npm (if front-end assets are included)
- Optional: Docker for containerized development

Quick start (local)
1. Clone the repository
   git clone https://github.com/cheloei/WebLearning.git
   cd WebLearning

2. Install PHP dependencies
   composer install

3. Install JavaScript dependencies (if the project uses front-end tooling)
   npm install
   # then for development:
   npm run dev
   # or to build for production:
   npm run build

4. Environment configuration
   cp .env.example .env
   - Edit .env to configure your database and other environment variables.
   - Generate the application key:
     php artisan key:generate

5. Database setup
   php artisan migrate
   # optionally seed sample data
   php artisan db:seed

6. Run the application
   php artisan serve
   - Visit http://127.0.0.1:8000 in your browser

Common tasks
- Run tests (if tests exist)
  php artisan test

- Create a new migration
  php artisan make:migration create_example_table

- Create controller/model
  php artisan make:controller ExampleController
  php artisan make:model Example -m

Known issues & security notes
- This was my first Laravel project and it may contain:
  - Outdated package versions
  - Security issues or unsafe patterns (input handling, authentication scopes, CSRF, etc.)
  - Missing tests or incomplete edge-case handling
- Before using this code in production:
  - Audit dependencies and upgrade Laravel and packages to supported versions
  - Run security scans and static analysis tools (e.g., larastan, PHPStan)
  - Add or expand automated tests
  - Review configuration for secrets and environment variables
- If you find bugs or security concerns, please open an issue.

Contributing
- I am not actively maintaining this repository. However, contributions are welcome.
- If you want to improve the project (fix bugs, modernize to a recent Laravel version, add tests), please:
  - Fork the repo
  - Create a branch for your work
  - Open a pull request with a clear description of changes and rationale
  - Include tests where applicable

Why keep this in a resume?
- The project documents a learning journey: it shows practical experience applying Laravel concepts.
- Even if not perfect, it demonstrates initiative, familiarity with web app structure, and real code you can discuss during interviews.

Contact
- Repository: https://github.com/cheloei/WebLearning
- For questions or to collaborate, open an issue or pull request on GitHub.

License
- Default to MIT unless otherwise specified in the repository. Check the LICENSE file for the exact terms.

Acknowledgements
- Built using Laravel and its ecosystem. This project exists primarily as a learning artifact and portfolio piece.
