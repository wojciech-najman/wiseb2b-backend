## Installation

- Copy .env.example to .env
- Run `docker-compose up -d --build` - docker will run `docker/startup.sh` script which will migrate latest database migrations and populate database with dummy products automatically
- Visit http://localhost:10302/api/products and you are ready to go!
