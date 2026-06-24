FROM php:8.2-cli

# Install system dependencies required for SQLite + PHP extensions
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    pkg-config \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_sqlite

WORKDIR /var/www

COPY . .

# Ensure DB file exists
RUN touch database.sqlite

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]