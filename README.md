# Movie online

## run migrate

php artisan migrate

## make file to user seeder

php artisan make:seeder UserTableSeeder

## run db seed

php artisan db:seed

### Rollback

php artisan migrate:fresh --seed

### create migration subscription plans

php artisan make:model SubscriptionPlans -m

### make data dummy

php artisan make:seeder SubcriptionPlanTableSeeder

### for only one seed

php artisan db:seed --class=SubcriptionPlanTableSeeder

### create migration User subscription plans

php artisan make:model UserSubscriptionPlans -m
