Первый запуск
1.or) Для запуска prod конфигов docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d --build
1.or) Для запуска dev конфигов docker-compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build
2) Заходим в контейнер docker-compose exec php sh
3.or) Для локального запуска APP_ENV=development composer install
3.or) для прода composer install
4) php artisan jwt:secret
