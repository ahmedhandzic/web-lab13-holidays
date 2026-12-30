# Public Holidays

![CI](https://github.com/ahmedhandzic/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-a5pz.onrender.com

The app shows the public holidays of a country for the chosen year. It uses the [Nager.Date](https://date.nager.at/) API.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
```

## Deployment

GitHub Actions runs the tests on every push to `main` and on pull requests. Render deploys `main` only when the tests pass (After CI Checks Pass). `/api/health.php` shows which commit is live.

## Red run (not deployed)

I broke one test on purpose. The run failed and Render did not deploy it:
https://github.com/ahmedhandzic/web-lab13-holidays/actions/runs/52770523388
