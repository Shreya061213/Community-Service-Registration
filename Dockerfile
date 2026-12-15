
FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

COPY Caddyfile /etc/caddy/Caddyfile

COPY public/ /app/public/

ENV PORT=10000

EXPOSE 10000

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
