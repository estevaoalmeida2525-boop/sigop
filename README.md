# SIGOP Backend

Sistema de Informação para Gestão de Obras Públicas (SIGOP). O projecto disponibiliza uma API REST em Laravel 12 e uma interface SPA em Vue 3 para consulta e gestão de obras públicas, empresas, fiscalizações, monitoramentos e alertas.

## Funcionalidades

- Autenticação por tokens Laravel Sanctum.
- Gestão de utilizadores e perfis com Spatie Laravel Permission.
- Gestão de empresas e obras públicas.
- Registo de monitoramentos e fiscalizações com imagens.
- Gestão de alertas sobre atrasos, degradação e garantias.
- Dashboard com indicadores e distribuições por estado e província.
- Consulta pública de obras, sem autenticação.

## Tecnologias

- PHP 8.2+
- Laravel 12
- Laravel Sanctum
- Spatie Laravel Permission
- Vue 3
- Vite 7
- Tailwind CSS 4
- SQLite por defeito
- PHPUnit 11

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- Extensões PHP comuns do Laravel
- SQLite ou outro banco configurado no `.env`

## Instalação

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
```

Por defeito, o projecto usa SQLite. O ficheiro `database/database.sqlite` já pode ser utilizado pela aplicação.

Para preparar o ambiente completo pelo script do Composer:

```powershell
composer run setup
```

## Executar em desenvolvimento

Inicia a API, a fila, os logs do Laravel e o servidor Vite:

```powershell
composer run dev
```

Alternativamente, execute separadamente:

```powershell
php artisan serve
npm run dev
```

A aplicação estará disponível em `http://localhost:8000`.

## Dados iniciais

Cria os perfis e o utilizador administrador:

```powershell
php artisan db:seed
```

Credenciais padrão do administrador:

- Email: `admin@example.com`
- Password: `password`

Para carregar também empresas, obras e utilizadores de demonstração:

```powershell
php artisan db:seed --class=Database\\Seeders\\SampleDataSeeder
```

Utilizadores de demonstração criados pelo seeder usam a password `password`.

Os perfis disponíveis são `admin`, `fiscal`, `empresa`, `publico` e `usuario_normal`. Apenas utilizadores administradores podem listar ou criar utilizadores pela API protegida.

## Testes

```powershell
composer test
```

Ou, diretamente:

```powershell
php artisan test
```

## Autenticação da API

Registo:

```http
POST /api/register
Content-Type: application/json

{
  "name": "Nome",
  "email": "utilizador@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "usuario_normal"
}
```

Login:

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password"
}
```

A resposta contém um token Sanctum. Envie-o em todos os endpoints protegidos:

```http
Authorization: Bearer SEU_TOKEN
Accept: application/json
```

## Endpoints

Todos os endpoints abaixo usam o prefixo `/api`.

### Públicos

| Método | Endpoint | Descrição |
|---|---|---|
| `POST` | `/login` | Autenticar utilizador |
| `POST` | `/register` | Registar utilizador |
| `GET` | `/public/obras` | Listar obras públicas |
| `GET` | `/public/obras/{obra}` | Consultar uma obra pública |

### Protegidos por Sanctum

| Método | Endpoint | Descrição |
|---|---|---|
| `GET` | `/me` | Utilizador autenticado |
| `GET` | `/user` | Utilizador autenticado |
| `GET/POST` | `/users` | Listar ou criar utilizadores (administrador) |
| `GET/POST` | `/empresas` | Listar ou criar empresas |
| `GET/PUT/PATCH/DELETE` | `/empresas/{empresa}` | Consultar, actualizar ou remover uma empresa |
| `GET/POST` | `/obras` | Listar ou criar obras |
| `GET/PUT/PATCH/DELETE` | `/obras/{obra}` | Consultar, actualizar ou remover uma obra |
| `GET` | `/obras/{obra}/monitoramento` | Listar monitoramentos de uma obra |
| `POST` | `/monitoramento` | Criar um monitoramento |
| `GET` | `/obras/{obra}/inspecoes` | Listar fiscalizações de uma obra |
| `POST` | `/inspecoes` | Criar uma fiscalização |
| `GET/POST` | `/alertas` | Listar ou criar alertas |
| `GET/PUT/PATCH/DELETE` | `/alertas/{alerta}` | Consultar, actualizar ou remover um alerta |
| `GET` | `/dashboard` | Indicadores e estatísticas gerais |

Para fiscalizações com imagens, envie `POST /api/inspecoes` como `multipart/form-data`. Os ficheiros são armazenados em `storage/app/public/inspecoes`.

## Estrutura principal

```text
app/Http/Controllers/  Controladores da API
app/Models/            Modelos Eloquent
database/migrations/   Estrutura da base de dados
database/seeders/      Dados iniciais e de demonstração
resources/js/          Interface Vue 3
routes/api.php         Rotas da API
routes/web.php         Entrada SPA
tests/                 Testes automatizados
```
