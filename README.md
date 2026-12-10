# Scott Tattoo Studio

Site institucional do Scott Tattoo Studio, feito com Laravel, Blade, Vite e Tailwind CSS.

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- SQLite ou outro banco configurado no arquivo `.env`

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure o banco no `.env`. Para usar SQLite, crie o arquivo `database/database.sqlite` e defina `DB_CONNECTION=sqlite`. Em seguida, execute:

```bash
php artisan migrate
npm ci
npm run build
```

## Desenvolvimento

Em um terminal, inicie o Laravel:

```bash
php artisan serve
```

Em outro terminal, inicie o Vite:

```bash
npm run dev
```

Abra o endereço informado pelo servidor Laravel. O formulário de agendamento prepara a mensagem e abre uma conversa no WhatsApp do estúdio.
