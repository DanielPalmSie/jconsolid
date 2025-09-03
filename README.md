<p><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Microservices Starter Kit

Purpose of this Starter kit is to help kick-start new microservices projects faster, and provide a standard starting point related to config and packages that we use.

## What Is a Starter Kit?

A *starter kit* is a pre-configured project template that includes essential libraries, settings, and structure for a specific use case—in this case, Laravel-based microservices. Instead of starting from scratch, you get a solid foundation with best practices, common tools, and conventions already in place.

### The starter kit follows our [microservices needs and requirements](https://wikijs.videoslots.com/en/home/development/microservices/new-service)

## Features and Included Packages

This starter kit comes bundled with following packages preconfigured to work with docker-env-setup:

- **[Microservices Common Package](https://gitlab.videoslots.com/microservices/microservices-common)**  
  Provides essential shared functionality including API response handling (ApiReturns), data filtering/pagination (Filterable), service-to-service authentication middleware, WebSocket connectivity, Kafka integration, and tenant/product data utilities.
- **[External Config Package](https://gitlab.videoslots.com/microservices/external-config)**  
  Links the service with the backoffice.
- **[JWT User Package](https://gitlab.videoslots.com/microservices/jwt-user)**  
  This package decodes and authenticates the authorized users in the service.
- **[Laravel Scribe](https://scribe.knuckles.wtf/laravel/)**  
  Scribe helps you generate API documentation for humans from your Laravel codebase. For more details please check this [Wikijs](https://wikijs.videoslots.com/en/home/development/microservices/api-documentation)
- **[Laravel Telescope](https://laravel.com/docs/12.x/telescope)**  
  Telescope provides insight into the requests coming into your application, exceptions, log entries, database queries, queued jobs, mail, notifications, cache operations, scheduled tasks, variable dumps, and more.
- **[Laravel Pint](https://laravel.com/docs/12.x/pint)**  
  Laravel Pint is an opinionated PHP code style fixer for minimalists. Pint is built on top of PHP CS Fixer and makes it simple to ensure that your code style stays clean and consistant.
- **[Pest Testing Framework](https://pestphp.com/)**  
  Pest is a testing framework with a focus on simplicity,
  meticulously designed to bring back the joy of testing in PHP.
- **[mateusjunges/laravel-kafka](https://github.com/mateusjunges/laravel-kafka)**  
  This package provides a nice way of producing and consuming kafka messages in your Laravel projects.
- **[Larastan](https://github.com/larastan/larastan)**  
  Static analysis package for Laravel, based on PHPStan.
- **[Laravel IDE Helper Generator](https://github.com/barryvdh/laravel-ide-helper)**  
  This package generates helper files that enable your IDE to provide accurate autocompletion. Generation is done based on the files in your project, so they are always up-to-date.
- **[Laravel DebugBar](https://github.com/barryvdh/laravel-debugbar)**  
  Laravel DebugBar. Provides information about the application when it runs.
- **[CI/CD](https://wikijs.videoslots.com/home/development/microservices/ci-cd)** set up.
- **[Kubernetes configuration for deployment to our microservices clusters](https://wikijs.videoslots.com/home/development/microservices/ci-cd#create-kubernetesconfiguration-yaml)**
- **[Deployments](https://wikijs.videoslots.com/en/home/development/microservices/deployments)** set up.




Feel free to add or remove packages to match your project requirements.

## Error Code Template

The starter kit includes a standardized `ErrorCode` enum (`app/Enums/ErrorCode.php`) with common error codes that most services need:
- `VALIDATION_FAILED`, `INTERNAL_ERROR`, `NOT_FOUND`, `UNAUTHORIZED`

**Customize for your service:**
1. Add service-specific error codes (e.g., `USER_CREATE_FAILED`)
2. Remove unused common error codes
3. Follow the dot notation naming convention (`resource.action.status`)

## Configuration

- The folder `config/configurable/` is used for **tenant-overridable configs** via **Admin3 (Configurator)**.
- For Jackpot Consolidator, we added `config/configurable/jc.php`.
- Currently, this file is empty (only a placeholder).
- Infrastructure/system configs (DB, Redis, Mail, Cache, etc.) remain in `config/*.php`.
- In the future, tenant-specific settings (e.g., endpoints, feature flags) will be added into `jc.php` and can be overridden by Admin3, while `.env` remains the fallback.

## Installation

### Prerequisites

* PHP >= 8.4
* Composer >= 2.0
* ext-rdkafka [Installation Guide](https://arnaud-lb.github.io/php-rdkafka-doc/phpdoc/rdkafka.installation.html). <br/>
    If you are using our [php84](https://gitlab.videoslots.com/utilities/base-php84-fpm) base image, this extension is already ncludeded.. <br/>
    To install this in any Docker image https://github.com/mlocati/docker-php-extension-installer can be used.
* Access to pull repositories from /microservices/ group (SSH key)

To make a new microservice you must install a laravel app using 'Laravel installer' and apply the necessary changes to make a microservices which can be found in [this](https://wikijs.videoslots.com/en/home/development/microservices/new-service) documentation, or use our starter kit:

## Creating a New Microservice

1. **Create a new project**

   First, create a new repository in GitLab under [Microservices](https://gitlab.videoslots.com/microservices) where the code for your new microservice will be pushed.

   Then, generate the project scaffolding using the following commands. This can be done on Windows, Linux, or any Docker container with PHP 8.4+ and Composer installed.
   The process uses Laravel's installer with our custom scaffolding. For more details, see [Laravel installation documentation](https://laravel.com/docs/12.x/installation#creating-a-laravel-project).

   ```bash
   # Linux
   
   # Install Laravel installer globally
   composer global require laravel/installer
   
   # Add our starter-kit repository
   composer config --global repositories.starter-kit \
     '{"type":"vcs","url":"git@gitlab-ssh.videoslots.com:microservices/starter-kit.git"}'
   
   # Make sure Composer's global bin is in your PATH
   export PATH="$HOME/.composer/vendor/bin:$PATH"
   
   # Create the new microservice project (replace the path as needed)
   # --git flag initiates a local git repo
   laravel new ./path/to/new-microservice --using=microservices/starter-kit --git
   
   cd ./path/to/new-microservice
   
   # Run starter-kit setup and generate app key
   php artisan starter-kit:setup
   php artisan key:generate
   ```
   ```bash
    # Windows:
   composer global require laravel/installer
   # Sometimes this is not updated correctly and you might need to remove and require it again. We need at least version 5.15.0
   
   # Assuming you are using powershell
   composer config --global repositories.starter-kit '{\"type\":\"vcs\", \"url\":\"git@gitlab-ssh.videoslots.com:microservices/starter-kit.git\"}'
   
   # Set environment variable path
   [Environment]::SetEnvironmentVariable(
    "Path",
    $env:Path + ";$env:USERPROFILE\AppData\Roaming\Composer\vendor\bin",
    "User"
    )
   
   laravel new ./path/to/new-microservice --using=microservices/starter-kit --git
   php artisan starter-kit:setup
   php artisan key:generate
   ```

   > Example of installation with a docker container using our [base php84 image](https://gitlab.videoslots.com/utilities/base-php84-fpm): [Here](docs/EXAMPLE.md)

   > **Note:** By default, the Laravel installer will overwrite the database settings in `.env.example`. Update them to match your project:
   
    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=database_mysql
    DB_PORT=3306
    DB_DATABASE=__PROJECT_NAME__   # replace with your project name
    DB_USERNAME=root
    DB_PASSWORD=lxcpass
    ```

2. **Push your code to GitLab**  
   Configure Git in your microservice folder and push all changes to the repository you created earlier.

3. **(Optional) Register with Sagas**  
   If this service participates in [Sagas](https://wikijs.videoslots.com/en/home/development/microservices/microservices-saga-implementation), add a Service Seeder to the [Backoffice repo](https://gitlab.videoslots.com/microservices/backoffice) **after** pushing your code.

4. **Build a Docker image**  
   Follow our [image creation guide](https://wikijs.videoslots.com/en/home/development/microservices/deployments#image-creation-methods) to generate a new container image for your service.

5. **Add to your local Docker environment**
    - Update the `docker-env-setup` configuration as described in its [CONTRIBUTING.md](https://gitlab.videoslots.com/utilities/docker-env-setup/-/blob/main/CONTRIBUTING.md).
    - Use `docker-env-setup` to build and run your microservice locally.

6. **Cleanup**  
   Once everything is running under `docker-env-setup`, delete the original `./path/to/new-microservice` directory. It's no longer needed.

7. **Deployment**
   To finish the deployment part to the clusters please follow the [documentation](https://wikijs.videoslots.com/en/home/development/microservices/ci-cd#the-secrets-are-in-a-separate-repository-only-authorized-employees-are-allowed-to-seeaddedit-secrets) and contact the DevOps team to add the secrets for your new microservice.
