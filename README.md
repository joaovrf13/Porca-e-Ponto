# Porca e Ponto

## O Porca e Ponto é um sistema para gerenciar ordens de serviço em oficinas mecânicas.

O formulário de clientes já envia os dados ao Laravel e valida o CPF. Os testes com PHPUnit cobrem um CPF aceito e outro rejeitado por erro no segundo dígito verificador. O salvamento de clientes e o fluxo de ordens de serviço estão em desenvolvimento.


## Como rodar localmente

### Pré-requisitos

- PHP 8.2 ou superior com a extensão `pdo_sqlite`
- Composer 

### Instalação no Windows 

Após clonar o repositório, abra o PowerShell na pasta do projeto e execute:

``` PowerShell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

### Banco de dados e servidor 

Na primeira instalação, crie o arquivo do banco SQLite e rode as migrações:

```PowerShell
New-Item -ItemType File -Path database/database.sqlite
php artisan migrate
php artisan serve
```

Com o servidor rodando, abra `http://127.0.0.1:8000/clientes/novo` e experimente o formulário com dados fictícios.

## Como rodar os testes 

Na raiz do projeto, execute:

```PowerShell
php artisan test
```

os testes do cadastro verificam se o sistema aceita um CPF com os dois dígitos verificadores corretos e rejeita um CPF com o segundo dígito incorreto.