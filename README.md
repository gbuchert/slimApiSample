**Break down of work:**

    Used slim/slim-skeleton to scaffold a basic Slim framework project
    
    Established docker-compose.yml file to set up containers for serving the php-code and acting as a mysql server
        Note: the mysql connection information including password are stored in plain text in docker-compose.yml and
        settings.php for convenience as a locally set up and run project: in a prod codebase they would be contained
        in deployment variables in the deployment platform of choice.

    Established Users table using Doctrine ORM and annotations. Deviated from design by splitting 'name' column into
    first name and last name columns: storing them separately would allow for future sorting and manipulation without
    having to perform string manipulation on values stored in database first. Deviated from design by including a 
    "points_log" table to keep persistant log of points changes for each user.

    Added specified endpoints. There are some validation libraries that can be used as part of the middleware, but given
    the restrictions on third party libraries I opted for simple validation in the action instead.

    Added authentication via X-API-KEY header with the RequireAPIKey middleware. It's not the most robust authentication method, but for the purposes of this
    sample API it'll suffice.

    Added unit tests for the new actions.


**Running:**

Copy .env.example to .env. Replace values with:

    APP_ENV="development"
    DATABASE_URL="mysql://root:super_secret_password@mysql-container/apisample_database?charset=utf8mb4"
    API_KEY="{user choice}"

* Note: normally I wouldn't commit sensitive information as part of the codebase- I would use deployment
 variables in whatever deployment platform was being used both for .env setup and values in docker-compose,
 but for the purposes of this sample program I'm committing them directly. I would also rely on something more robust for
 API authentication like JWT, but I opted for an API key stored in .env to not explode the scope of the project. 

Run `docker-compose up -d`

Once the containers are built, access the terminal for slim-1 and run `php bin/doctrine orm:schema-tool:create`
to generate the correct database tables.

Interacting with API endpoints:

Interacting with the API can be done via Postman or a curl call. You'll want to make sure that you add your chosen API_KEY
as an `X-API-Key` header.

**API Documentation:**

Normally I would roll in something like Swagger to generate API documentation based off annotations, but given the
'no third party libraries' requirement, I opted to leave notes here on the API endpoints.

GET /users
    Will list users currently in the database.

GET /users/{id}
    Will retrieve the specified user by the provided ID.

POST /users 
    Will add a user with specified data to the database

    Sample body:
    {
        "first_name": "Roland",
        "last_name": "Deschain",
        "email": "rdeschain@tet.com"
    }

POST /users/{id}/earn 
    Will add the specified number of points to the user and create a log entry for that transaction. 

    Sample body:
    {
        "points": 22,
        "reason_for_change": "They made me an offer I couldn't refuse."
    }

POST /users/{id}/redeem 
    Will remove the specified number of points to the user and create a log entry for that transaction.

    Sample body:
    {
        "points": 22,
        "reason_for_change": "They made me an offer I couldn't refuse."
    }

DELETE /users/{id}
    Will delete the specified user by the provided ID.

Unit tests can be run using `composer test`