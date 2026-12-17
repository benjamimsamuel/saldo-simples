# Saldo Simples

## Sobre o projeto

Aplicação web individual para acompanhar as finanças pessoais no computador. Registre uma receita e uma despesa no mesmo mês para ver o saldo e a distribuição dos gastos por categoria.

- Cadastre, edite e exclua lançamentos com descrição, valor, data, tipo e categoria.
- Navegue entre meses e consulte receitas, despesas e saldo do período. O saldo é a diferença entre receitas e despesas daquele mês, sem acumular meses anteriores.
- Pesquise por descrição, categoria ou tipo. A pesquisa filtra a lista e mantém os totais mensais.
- Crie e renomeie categorias. Para excluir uma categoria em uso, primeiro reclassifique ou remova seus lançamentos.

## Integrantes

Projeto individual de **Benjamim Samuel Rodrigues Camurça** · **Nº de chamada 5** ([@benjamimsamuel](https://github.com/benjamimsamuel)).

## Tecnologias utilizadas

- PHP e Laravel 13 para rotas, validação, sessões e acesso ao banco via Query Builder.
- Blade, HTML, CSS e JavaScript puro para a interface responsiva e os gráficos de barras.
- SQLite para persistência local. Valores monetários são gravados em centavos inteiros.

## Pré-requisitos

- Git para clonar o repositório.
- PHP 8.3 ou 8.4 de 64 bits com as extensões usuais do Laravel, incluindo Ctype, cURL, DOM, Fileinfo, Filter, Hash, Iconv, JSON, Libxml, Mbstring, OpenSSL, PCRE, PDO, PDO_SQLite, Session, Tokenizer e XML. Confira com `php -m`.
- Composer 2 atualizado e conexão à internet para baixar os pacotes na primeira instalação.
- Navegador moderno com JavaScript habilitado.

Não é necessário instalar Laravel globalmente, Node.js, Docker ou um servidor de banco de dados.

## Como rodar o projeto

### 1. Clone o repositório e entre na pasta

```sh
git clone https://github.com/benjamimsamuel/saldo-simples.git
cd saldo-simples
```

### 2. Instale as dependências

```sh
composer install
```

### 3. Configure o ambiente e o banco

```sh
composer setup-local
```

O comando copia `.env.example` para `.env` se necessário, preenche a chave vazia de APP_KEY, cria o arquivo `database/database.sqlite` se ausente e executa as migrações com categorias iniciais. O fuso padrão é America/Fortaleza. Para alterá-lo, edite APP_TIMEZONE no arquivo local.

### 4. Inicie a aplicação

```sh
php artisan serve --no-reload
```

Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000). Clique em **Novo lançamento** e informe um valor como `1250,50`, sem separador de milhar. Para encerrar o servidor, pressione Ctrl+C no terminal.

Esta versão é de uso pessoal, sem login. Mantenha o servidor em 127.0.0.1. Todos que acessarem a aplicação verão os mesmos dados. O banco e o arquivo .env ficam fora do Git. Faça cópias privadas do banco com o servidor desligado para preservar os registros.

## Testes

Após a configuração, execute na raiz do projeto

```sh
composer test
```

O teste usa SQLite em memória para verificar lançamentos, validação de valores, cálculo do saldo, filtro mensal e exclusão de categorias. Não altera os dados pessoais.

Se aparecer `could not find driver`, use `php --ini` para localizar a configuração do PHP do terminal, habilite a extensão pdo_sqlite e repita a configuração.
