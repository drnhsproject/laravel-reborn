# laravel-11-reborn
Welcome To Laravel 11 Charlie Reborn update to 12.

## Getting started
```
composer install
php artisan migrate --seed
php artisan key:generate
php artisan storage:link
```

## How to crete custom controller

```
php artisan make:custom-controller <YOUR_CONTROLLER_NAME> --path=<LOCATION_FOR_SAVE_YOUR_FILE>
```

## How to crete custom model
note : command -m is used to create a model as well as its migration

```
php artisan make:custom-model <YOUR_MODEL_NAME>  --path=<LOCATION_FOR_SAVE_YOUR_FILE> -m
```