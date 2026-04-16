Markdown
# Teste Técnico - Gestão de Produtos e Categorias (Laravel)

Este projeto é um sistema de CRUD (Create, Read, Update, Delete) para Gerenciamento de Produtos e Categorias, desenvolvido em Laravel 11 com Docker.

## 🚀 Tecnologias Utilizadas

- **PHP 8.3**
- **Laravel 11**
- **MySQL 8.0**
- **Docker & Docker Compose**
- **Tailwind CSS** (via CDN para interface responsiva)
- **JavaScript Nativo** (para manipulação de modais e timers)

## 🛠️ Pré-requisitos

Antes de começar, você precisará ter instalado em sua máquina:
- [Docker](https://www.docker.com/get-started)
- [Docker Compose](https://docs.docker.com/compose/install/)

---

## 📦 Instalação e Configuração

Siga os passos abaixo para rodar o projeto localmente:

### 1. Clonar o repositório
```bash
git clone <url-do-seu-repositorio>
cd nome-da-pasta-do-projeto
2. Configurar o arquivo .env
Copie o arquivo de exemplo e ajuste as credenciais se necessário (as padrões já estão configuradas para o Docker):

Bash
cp .env.example .env
3. Subir os containers
Execute o comando para buildar e subir os serviços em segundo plano:

Bash
docker-compose up -d
4. Instalar dependências e gerar chave
Bash
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
5. Executar as Migrations
Crie as tabelas no banco de dados:

Bash
docker-compose exec app php artisan migrate
6. Permissões de pasta (Opcional - caso tenha erro de escrita no Linux)
Bash
sudo chown -R $USER:$USER .
chmod -R 775 storage bootstrap/cache
🖥️ Como Acessar
O projeto estará disponível em: http://localhost:8000

A página inicial redireciona automaticamente para a listagem de Produtos.

Você pode navegar para a gestão de Categorias através do menu superior.

🧪 Como Testar as Funcionalidades
1. Categorias
Acesse o menu "Categorias".

Cadastrar: Clique em "+ Nova Categoria". Um modal se abrirá. Preencha a descrição e o status.

Editar: Clique no botão "Editar" de uma linha. O modal abrirá com os dados preenchidos.

Excluir: Clique em "Excluir". Um modal de confirmação aparecerá antes de deletar.

2. Produtos
Acesse a listagem de "Produtos".

Relacionamento: Ao cadastrar um produto, você deve obrigatoriamente selecionar uma Categoria Ativa.

Listagem: Note que a categoria do produto é exibida em um badge azul na tabela.

Eager Loading: O sistema utiliza Eager Loading para evitar o problema de N+1 consultas ao carregar as categorias.

3. Validações
Tente salvar um produto ou categoria com o campo de descrição vazio para testar as validações dos Form Requests.

Os erros serão exibidos diretamente no modal.

🐳 Comandos Úteis (Docker)
Parar os containers: docker-compose down

Ver logs: docker-compose logs -f app

Acessar o terminal do container: docker-compose exec app bash