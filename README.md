## Installation & Setup

1. **Clone the repository:**
```bash
git clone <repository_url>
cd company-management-api

```


2. **Spin up the Docker containers:**
```bash
docker compose up -d --build

```


3. **Install dependencies:**
```bash
docker compose exec php composer install

```


4. **Generate JWT keys:**
```bash
docker compose exec php bin/console lexik:jwt:generate-keypair

```


5. **Run migrations to set up the database schema:**
```bash
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction

```


6. **Load demo data (Fixtures):**
```bash
docker compose exec php bin/console doctrine:fixtures:load --no-interaction

```



---

## Authentication

To access protected endpoints (POST, PUT, PATCH, DELETE), follow these steps:

1. **Login:** Send a `POST` request to `/api/login_check` with the following credentials:
* **Email:** `admin@test.com`
* **Password:** `password123`


2. **Get Token:** The response will contain a JWT `token`.
3. **Authorize:** In the Swagger UI, click the **Authorize** button and enter the token as: `Bearer <your_token>`.

---

## Once the project is running, the interactive Swagger documentation is available at:
**[http://localhost:8080/api](https://www.google.com/search?q=http://localhost:8080/api)**
