# Usamos a imagem oficial do PHP 8.3 com FPM
FROM php:8.3-fpm-alpine

# Atualiza o gerenciador de pacotes e instala as libs de sistema
# icu-dev e libzip-dev são necessárias para extensões do Symfony
RUN apk add --no-cache --update \
    icu-dev \
    libzip-dev

# Instala extensões PHP essenciais para o Symfony
RUN docker-php-ext-install pdo pdo_mysql intl opcache zip

# Instala o Composer (gerenciador de pacotes do PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho padrão
WORKDIR /var/www/html