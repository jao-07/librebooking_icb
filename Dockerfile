FROM php:8.4-apache-bookworm

# Instala bibliotecas do sistema exigidas pelas extensões (GD, Intl e LDAP)
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libldap2-dev \
    && rm -rf /var/lib/apt/lists/*

# Configura e instala as extensões do PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ \
    && docker-php-ext-install pdo pdo_mysql mysqli zip intl gd ldap

# Copia o Composer oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Ativa o mod_rewrite do Apache
RUN a2enmod rewrite

# Define o diretório de trabalho
WORKDIR /var/www/html

# Copia os arquivos do Composer da pasta local 'app' para o container
COPY ./app/composer.json ./app/composer.lock* /var/www/html/

# Executa o install durante a compilação da imagem
RUN composer install --no-dev --prefer-dist --no-scripts --no-cache \
    && rm -rf /root/.composer
