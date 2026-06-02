# Sistema de Gerenciamento e Cadastro de Usuários Autenticados

## Sobre o Projeto

Este projeto consiste em uma aplicação web funcional focada no controle de acesso e gerenciamento de usuários, com o objetivo de treinar técnicas de back-end e aprimorar habilidades de estruturação de sessões, autenticação segura e integração com bancos de dados utilizando PHP e SQL.
A proposta foi explorar e dominar o fluxo de navegação entre áreas públicas e restritas, organizando o código de maneira modular e compreensível, garantindo que apenas usuários validados consigam interagir com as funcionalidades internas da aplicação.

## Funcionalidades

* **Controle de Acesso Restrito:** Bloqueio de páginas protegidas contra acessos não autorizados por meio de validação de sessão ativa (`session_start` e `if(!isset($_SESSION["usuario"]))`).
* **Cadastro de Novos Usuários:** Formulário interativo para inserção de novos registros (usuário e senha) diretamente na tabela `usuarios`.
* **Exibição Dinâmica de Dados:** Renderização modular de tabelas (`components/table.php`) para listagem e acompanhamento dos usuários cadastrados.
* **Encerramento de Sessão Seguro:** Mecanismo de logout (`session_destroy`) que elimina completamente as credenciais no servidor e redireciona o usuário para a página inicial (`index.php`).
* **Feedback Visual ao Usuário:** Emissão de alertas nativos via JavaScript (`alert`) para notificar o sucesso ou erro nas operações de cadastro.

## Tecnologias Utilizadas

* **PHP:** Responsável pela lógica do backend, gerenciamento de sessões, validações de acesso, processamento de formulários (`POST`) e comunicação com o banco de dados.
* **HTML5:** Utilizado para a estruturação das páginas, formulários de cadastro, links de navegação e exibição dos elementos visuais.
* **JavaScript (nativo):** Aplicado pontualmente via injeção PHP para emitir alertas de feedback visual ao usuário (`alert()`).
* **SQL / MySQL:** Linguagem utilizada para a manipulação e inserção dos dados na tabela `usuarios`.

## Objetivo

O principal objetivo deste projeto é servir como um laboratório prático para consolidar a lógica de desenvolvimento backend, aplicando conceitos fundamentais de gerenciamento de estado (sessões), manipulação de requisições HTTP (método POST) e comunicação estruturada com banco de dados relacionais.

## Aprendizados

Durante o desenvolvimento deste projeto, foram aplicados conceitos como:
* **Persistência de Estado (State Management):** Compreensão prática de como mitigar a natureza *stateless* (sem memória) do protocolo HTTP utilizando o recurso de `$_SESSION` do PHP para reter dados do usuário entre requisições.
* **Modularização e Reutilização de Código:** O uso das funções `include()` valida uma arquitetura limpa, separando a lógica de banco de dados (`connect.php`) e componentes visuais (`table.php`) da página estrutural principal.
* **Segurança de Fluxo:** Entendimento de que validações de sessão e autenticação devem sempre ser as primeiras linhas executadas no servidor, antes de qualquer saída HTML ser renderizada para o cliente.
* **Manipulação de Requisições HTTP:** Processamento de dados enviados via formulários HTML através do método `POST`.
* **Integração Básica com Banco de Dados:** Execução de comandos SQL (como `INSERT INTO`) para persistência de dados.

## Como Executar

1. Clone este repositório:
```bash
git clone [https://github.com/seu-usuario/atividade_teste_um.git](https://github.com/seu-usuario/sistema-autenticacao.git)
```

2. Acesse a pasta do projeto:

```bash
cd sistema-autenticacao
```
3. Configure o ambiente local:

- Certifique-se de possuir um servidor local para PHP (como XAMPP, WampServer ou Docker) ativado.

- Configure e execute o script de conexão contido em infra/db/connect.php apontando para o seu banco de dados MySQL local.

4. Acesse a aplicação:

- Abra o seu navegador de preferência e digite o endereço local correspondente (ex: http://localhost/sistema-autenticacao/pasta_atual/home.php).

## Estrutura do Projeto

```text
raiz_do_projeto/
│
├── index.php                 # Tela inicial / Formulário de Login (fora do diretório restrito)
├── infra/
│   └── db/
│       └── connect.php       # Arquivo responsável pela conexão com o Banco de Dados MySQL
└── pasta_atual/              # Diretório contendo os arquivos analisados
    ├── home.php              # Painel principal protegido e formulário de cadastro de novos usuários
    ├── logout.php            # Script backend focado em destruir a sessão e ejetar o usuário
    └── components/
        └── table.php         # Componente modular que renderiza a listagem de usuários cadastrados

```
## Licença

Este projeto foi desenvolvido exclusivamente para fins educacionais e de aprendizado.
Desenvolvido como prática de PHP e SQL através do desenvolvimento de um ecossistema de autenticação.
