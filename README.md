# Cadastro de Empreendimentos

CRUD de empreendimentos imobiliários feito como desafio técnico, com upload de logotipo e miniatura gerada no servidor.

*Real-estate projects CRUD built as a technical challenge, with logo upload and server-side thumbnail generation.*

![PHP](https://img.shields.io/badge/PHP_8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel_13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)

## Funcionalidades

- Listagem, cadastro, edição e exclusão de empreendimentos (`Route::resource`)
- Campos: descrição, nome abreviado, código SAP, endereço, data de entrega, percentual máximo de financiamento, ativo/inativo
- Validação via Form Request
- Logotipo salvo no banco (BLOB) com miniatura gerada no upload, servidos pelas rotas `/empreendimentos/{id}/logotipo` e `/logotipo-thumb`

## Como rodar

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
composer run dev   # ou: php artisan serve + npm run dev
```
