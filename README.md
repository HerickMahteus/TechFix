# TechFix

Sistema de gestão para assistência técnica, com autenticação, perfis administrativos e técnicos, cadastros de clientes e equipamentos e fluxo básico de ordens de serviço.

## Requisitos

- PHP 8.3 ou superior (conforme a versão atual do Laravel no projeto)
- Composer
- MySQL

## Configuração local

1. Configure a conexão MySQL no arquivo `.env`.
2. Execute `php artisan migrate --seed` para criar as tabelas e os usuários demonstrativos locais.
3. Inicie o servidor com `php artisan serve`.
4. Acesse `/login`.

O seeder de demonstração só pode ser executado em ambientes `local` e `testing`. As senhas de demonstração devem ser usadas apenas localmente.

Administradores gerenciam clientes e equipamentos, abrem ordens e atribuem técnicos. Técnicos podem consultar somente as ordens atribuídas a eles e atualizar diagnóstico, solução e status.

## Rotas

- `GET /login` e `POST /login`: autenticação; não há cadastro público.
- `POST /logout`: encerra a sessão autenticada.
- `GET /clients` e rotas de recurso correspondentes: CRUD de clientes, somente para administradores.
- `GET /equipments` e rotas de recurso correspondentes: CRUD de equipamentos, somente para administradores.
- `GET /service-orders`: lista as ordens; técnicos veem somente as próprias e administradores veem todas.
- `GET /service-orders/create` e `POST /service-orders`: criação de ordem, somente para administradores.
- `PATCH /service-orders/{serviceOrder}`: atualiza diagnóstico, solução e status, com autorização por ordem.
- `PATCH /service-orders/{serviceOrder}/assignment`: atribui ou reatribui um técnico, somente para administradores.

## Testes

Execute `php artisan test`.
