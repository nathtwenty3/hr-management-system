Auto បង្កើត user admin 
```
 php artisan db:seed
```
ប្រសិនបើចង់លុប Table ចាស់ៗចោលហើយបង្កើតថ្មី

```
php artisan migrate:fresh
```
ប្រសិនបើចង់លុប Table ចាស់ៗចោល បង្កើតថ្មី ហើយបញ្ចូលទិន្នន័យម្តងទៀត EX: Admin user​ ដូចខាងលើ 
```
php artisan migrate:fresh --seed