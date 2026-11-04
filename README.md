# CineFilmes

Telas de um catálogo de filmes feitas em Blade e Tailwind CSS para o curso de Laravel.

## O que tem

- Layout do catálogo e layout da área de administração.
- Telas de filmes: catálogo, lista, criar, editar, excluir e visualizar (em `resources/views/livewire/filmes`).
- Login e perfil do Jetstream.

Os componentes Livewire e o model de filmes ainda não foram criados: este repositório tem só as telas.

## Tecnologias

- Laravel 13, Jetstream e Livewire 3
- Tailwind CSS
- MySQL

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
# crie o banco `curso_laravel_filme` no MySQL e confira os dados de acesso no .env
php artisan migrate
npm install
npm run dev
php artisan serve
```
