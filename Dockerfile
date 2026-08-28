FROM php:8.3-cli

# Install required PHP extensions
RUN docker-php-ext-install pdo pdo_mysql

# Copy application files
COPY . /app/

# Set working directory
WORKDIR /app

# Expose port (Render.com will pass PORT via environment variable)
EXPOSE 8000

# Start PHP built-in server listening on 0.0.0.0 to accept external connections
# Render.com will pass the PORT environment variable at runtime
CMD exec php -S 0.0.0.0:${PORT:-8000}
