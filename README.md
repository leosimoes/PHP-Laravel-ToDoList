# ToDo List em PHP, Laravel e Tailwind CSS

## Sumário
- Instruções de como executar o projeto
- Tecnologias usadas
- Implementação do projeto
- Resultados do projeto
- Exemplo de execução


## Instruções de como executar o projeto
O Laravel Herd:
- disponivel para Windows e MacOS;
- inclui PHP, Composer, Node.js e SQLite;
- pode ser usado para rodar o projeto. 

1 - Baixe o Laravavel Herd para sua plataforma: https://laravel-herd.com/ e o instale.

![LaravelHerd-01](./docs/image-01-LaravelHerd-01.png)

2 - Clone o repositório do projeto:
- via terminal:
```
git clone https://github.com/leosimoes/PHP-Laravel-ToDoList.git
cd PHP-Laravel-ToDoList
```
- via site GitHub, clicando em Code e baixando o ZIP, e depois descompactando:
https://github.com/leosimoes/PHP-Laravel-ToDoList/archive/refs/heads/master.zip

![GitHub-01](./docs/image-02-download-code.png)

3 - Instale dependências do front-end
```
npm install
composer install
vite build
```

4 - Copie o arquivo .env.example para .env:
```
cp .env.example .env
```

5 - Configure variáveis de ambiente (para o SQLite) no arquivo .env:
``` 
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

6 - Crie o arquivo do banco de dados vazio:
``` 
touch database/database.sqlite
```

7 - Gere a chave da aplicação
```
php artisan key:generate
```

8 - Execute as migrations
```
php artisan migrate
```

9 - Popule o banco de dados
```
php artisan db:seed
```

![dbseed](docs/image-06-db-seed.png)

![db-select-users](./docs/image-07-db-select-users.png)

10 -Execute o Laravel Herd, vá na aba de Sites, clique em "+ Add", "Link existing project", "Next", 
  selecione o diretório do projeto descompactado e abra a URL do projeto (http://php-laravel-todolist.test/).

![LaravelHerd-02](./docs/image-03-LaravelHerd-02.png)

![LaravelHerd-03](./docs/image-04-LaravelHerd-03.png)

![LaravelHerd-04](./docs/image-05-LaravelHerd-04.png)


## Tecnologias usadas
- As tecnologias obrigatórias para o projeto são:
  * Linguagem: PHP
  * Framework PHP: Laravel
  * Framework CSS: Tailwind CSS
  * Sistema de controle de versão: Git


- As outras tecnologias, escolhidas pelo desenvolvedor, são:
  * Laravel Herd
  * IDE: PhpStorm
  * Assistente de IA: JetBrains AI Assistant (Junie)
  * Templating engine : Blade
  * Plataforma Git: GitHub


## Implementação do projeto
- Tempo total gasto (aproximado): 12 horas, distribuídas em 4 dias. 

- Algumas escolhas (de tecnologias) foram feitas pelo escopo do projeto ser um desafio focado na 
implementação de código, e não um projeto real e robusto com grande carga de trabalho:
  * O SQLite é capaz de servir a esta aplicação e dispensa a necessidade de instalar o SGBD ou o Docker e rodar um 
    container.
  * GitHub Flow simplifica a contribuição e entrega contínua, e se alinha mais por ter um único desenvolvedor no 
    projeto. 
  * Laravel Herd facilitou muito a instalação dos requisitos no sistema operacional Windows.
  * O idioma da nomenclatura foi o inglês porque o código foi feito de acordo com as minha experiências anteriores com 
    os cursos que eu assisti, com a documentação oficial do Laravel e do Tailwind CSS, e pelo auxílio da JetBrains AI 
    Assistant.
  * O id ser incremental serviu para facilitar a identificação de instâncias e rotas.

- No diretório GitHub do projeto há:
  * discussões: para servir de rascunho para alguns tópicos deste arquivo README.md
  * issues: para organizar as entregas do projeto
  * pull requests: para evitar commits direto na branch main/master (também está protegido por configuração) e separar 
    conteúdo por atividades

- As etapas do projeto, reqistradas em issues e pull requests, foram:
  * Planejamento e escolhas
  * Criação do projeto e instalação do ambiente e dependências
  * Implementação do sistema de autenticação de usuários, e das páginas Inicial, Login e Não Encontrada
  * Implementação do CRUD de Tasks (tarefas)


## Resultados do projeto
- A aplicação tem as páginas:
  * Inicial em "/"
  * Login em "/login"
  * "Não encontrada" para qualquer rota não mapeada
  * Lista de Tasks em "/tasks"
  * Criação de Task em "/tasks/create"
  * Exibição da Task com determinado id em "/tasks/{id}"
  * Edição da Task com determinado id em "/tasks/{id}/edit"
  * Exclusão de Tasks por clique na opção nas páginas de Exibição da Task e Edição da Task


## Exemplo de execução
Os dados se login e senha a seguir são usados apenas para teste e demonstração e não devem ser usados em ambiente de 
produção.

| Login (e-mail)          | Senha     |
|-------------------------|-----------|
| admin@todolist.com      | senhaadm  |
| usuario@todolist.com    | senhauser |
| mantenedor@todolist.com | senhamnt  |

![app-1](./docs/image-08-app-1.png)

![app-2](./docs/image-09-app-2.png)

![app-3](./docs/image-10-app-3.png)

![app-4](./docs/image-11-app-4.png)

![app-6](./docs/image-13-app-6.png)

![app-5](./docs/image-12-app-5.png)

![app-7](./docs/image-14-app-7.png)

