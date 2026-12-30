# Public Holidays

![CI](https://github.com/ahmedhandzic/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

The app shows the public holidays of a country for the chosen year. It uses the [Nager.Date](https://date.nager.at/) API.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
```
