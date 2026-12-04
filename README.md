# Spiral Vagas

> **Projeto de estudo de novembro de 2020.** Foi um dos meus primeiros CRUDs com Laravel e Vue, ainda júnior, e ficou marcado como "em andamento" com a exclusão e os filtros pela metade. Em dezembro de 2026 eu voltei nele pra terminar o que faltava e deixar rodando: dependências atualizadas pra PHP 8.3, validação, descrição em HTML sem brecha de XSS, busca e filtros funcionando e testes. A cara continua a de 2020.

Mural de vagas de uma empresa fictícia, a Spiral: quem está logado cadastra, edita e exclui vagas, e a lista tem busca e filtros por local, departamento e tipo de emprego.

![Busca, detalhes e filtros funcionando](docs/preview.gif)

## O que mudou em 2026

- `SalvarVagaRequest` valida todos os campos antes de salvar.
- `HtmlSanitizer` deixa só tags de texto na descrição e remove atributos como `onclick` e links `javascript:`; o front pode usar `v-html` com segurança.
- Exclusão de verdade (`DELETE /api/vagas/{vaga}`) com confirmação, e 404 para vaga inexistente.
- Busca por texto, filtros e contador calculados no front, data relativa de publicação ("publicado há 2 dias") e detalhes da vaga abrindo no próprio card.
- Logo local no lugar de um link externo que tinha quebrado.

## Stack

Laravel 8, Jetstream + Inertia, Sanctum, Vue 2, TailwindCSS, SQLite (ou MySQL).

## Rodando localmente

Precisa de PHP 8.1+, Composer e Node 18+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # e aponte DB_DATABASE pro caminho absoluto dele no .env
php artisan migrate --seed
npm run production
php artisan serve
```

Abra http://127.0.0.1:8000 e entre com `rh@spiral.test`, senha `password`. Se usar outra porta, inclua o endereço em `SANCTUM_STATEFUL_DOMAINS` no `.env`.

## Testes

```bash
php artisan test
```
