# Usa a imagem oficial do PHP 8.4 com Apache (servidor web embutido)
FROM php:8.4-apache

# Instala dependências do sistema necessárias para o PostgreSQL e outras extensões comuns
# libpq-dev é a biblioteca cliente do PostgreSQL
RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    zip \
    unzip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && rm -rf /var/lib/apt/lists/*

# Instala as extensões PHP (pdo_pgsql e pgsql são essenciais para o PostgreSQL)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo pdo_pgsql pgsql gd

# Define o diretório de t