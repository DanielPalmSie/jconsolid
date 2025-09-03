# Jackpot Consolidator
This is a Laravel API application for aggregating jackpot data from multiple clients and providing a unified API for accessing the jackpot data.

## Installation
This project has been dockerized and thus should be setup via [Docker Env Setup](https://gitlab.videoslots.com/utilities/docker-env-setup)

## Data Setup
When the container starts up it automatically runs all migrations, however;
- If you want to run seeders you need to execute
```shell
php artisan db:seed
```
- Alternatively, you can get a fresh copy of production data by;
  1. Open the `database-import` container (if you have it enabled)
  2. Execute the command;
  ```shell
    cd /var/www/html && php artisan exportimportroutine update_jackpot_consolidator  
  ```

## API Access Token
### On container boot
When the docker container first boots, it will create a local access token which can be found under;
"Use the following token to connect to the API" in the docker logs

### Via CLI
Alternatively, access the docker container and run;
```sh
php artisan sanctum:create-client-token <client-name>
```

## Postman Collection
A Postman collection for testing the API is available in the storage/postman directory. You can import this collection to test endpoints.

# Unit Tests
To run unit tests make sure you have xdebug installed and running and run the command;
```shell
vendor/bin/pest --coverage-html reports/
```

## Using a secondary DB for tests
Running unit tests will alter your enviroment data, thus it is recommended to run tests in a secondary database.
To do this, simply make a copy of your `.env` file and call it `.env.testing`. In `.env.testing` change the parameter
`DB_DATABASE` to something else. This will now run tests inside the newly specified database.
