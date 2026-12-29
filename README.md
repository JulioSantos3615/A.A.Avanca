# A. A. Avanca (Sistema de Gestão de um Clube)

Sistema de gestão para um clube de formação desportiva, desenvolvido como aplicação web.

> **Contexto:** Projeto desenvolvido no âmbito do Módulo de Redes de Computadores, Curso Profissional de Técnico de Gestão e Programação de Sistemas Informáticos (TGPSI), na Escola Secundária de Estarreja (01/2024).
---

<figure>
  <img width="1920" height="950" alt="Imagem da Página Inicial com Logo da Associação e Menu" src="https://github.com/user-attachments/assets/fc8c4266-1af6-491d-8334-90d15c5077a9" />
  <figcaption><i><b>Figura 1</b> - Página Inicial com Logo da Associação e Menu</i></figcaption>
</figure><br><br>

<figure>
  <img width="1920" height="713" alt="Imagem da Secção (SOBRE NÓS) - Informação Retirada do Antigo blogue da Associação" src="https://github.com/user-attachments/assets/5b0fe958-afb9-4041-bd5f-8e9405dd6273" />
  <figcaption><i><b>Figura 2</b> - Secção "SOBRE NÓS"<br>(Informação Retirada do Antigo blogue da Associação)</i></figcaption>
</figure><br><br>

<figure>
  <img width="1920" height="596" alt="Imagem do Rodapé da Página Inicial com Contactos e Outras Hiperligações" src="https://github.com/user-attachments/assets/cd9262a2-256d-400a-bf4c-07fc5530fc98" />
  <figcaption><i><b>Figura 3</b> - Rodapé da Página Inicial com Contactos e Outras Hiperligações</i></figcaption>
</figure><br><br>

## Funcionalidades

### Utilizador (Geral)
- Efetuar login e logout no sistema.
- Visualizar os plantéis dos escalões existentes e os acessos que possui.
- Aceder às áreas restritas (Jogador, Treinador ou Administrador) conforme os seus acessos.

### Administrador
- Gerir jogadores, treinadores e equipas.
- Gerir mensalidades e salários.
- Associar permissões de acesso (Jogador, Treinador, Administrador) às contas de utilizador registadas.

### Jogador
- Consultar os seus dados individuais de atleta.
- Visualizar com maior detalhe os plantéis dos escalões a que pertence.
- Consultar o estado e histórico de mensalidades pagas.

### Treinador
- Consultar os seus dados individuais de treinador.
- Gerir e organizar o plantel da ou das equipas que orienta.
- Consultar o histórico de receção de salários.

### Lógica de Contas e Acessos
O sistema suporta contas **exclusivas** (uso individual) ou **partilhadas** (utilizadas por mais de uma pessoa, onde cada perfil tem a sua credencial de acesso específica). Um mesmo utilizador pode acumular os papéis de Jogador, Treinador e Administrador simultaneamente. Por defeito, um novo utilizador não possui permissões até que um Administrador lhe associe um perfil existente na associação.

---

## Tecnologias Utilizadas
- Linguagens (HTML, CSS, JavaScript, PHP (Conector MySQLi) e SQL)
- Frameworks / Bibliotecas (Font Awesome)
- Ferramentas (IDE - Sublime Text, Server - Apache, DBMS - MariaDB (XAMPP), DB Admin - phpMyAdmin e Browser - Google Chrome)

---

## Como Executar
1. Transferir o projeto para a pasta pública do servidor local (ex: `C:\xampp\htdocs\avanca`).
2. Iniciar os serviços no painel de controlo do XAMPP:
  - Ativar o módulo Apache.
  - Ativar o módulo MySQL (MariaDB).
3. Configurar a Base de Dados:
  - Aceder ao `http://localhost/phpmyadmin`.
  - Criar uma nova base de dados (ex: `avanca`).
  - Importar o ficheiro `avanca.sql` incluído no projeto.
4. Executar a aplicação:
  - Abrir o navegador e aceder a `http://localhost/avanca` (ou ao caminho correspondente à pasta criada).
5. Conexão falhou:
  - Abrir ficheiro `conecta.php` em `./config/conecta.php` a partir da raiz do projeto e mudar parâmetros (ex: o hostname atualmente definido como `127.0.0.1:3307` para `localhost`).
6. Contas existentes na Base de Dados se importada através do ficheiro `avanca.sql`:
  - Utilizador 1:
    - **Nome de Utilizador**: `Utilizador`.
    - **Password**: `12345678`.
    - **Acessos:**
      - *Sem Acessos*.
  - Utilizador 2:
    - **Nome de Utilizador**: `Administrador`.
    - **Password**: `12345678`.
    - **Acessos**:
      - *Administrador*: `87654321`.
  - Utilizador 3:
    - **Nome de Utilizador**: `UtilizadorPolivalente`.
    - **Password**: `12345678`.
    - **Acessos**:
      - *Jogador*: `4321`.
      - *Treinador*: `1234`.

---

## Histórico do Projeto

### Janeiro de 2024 (v1.0 — Entrega Académica)
- Desenvolvimento completo das funcionalidades da aplicação.
- Estrutura inicial sem organização de pastas ou documentação.
- Código desenvolvido segundo a abordagem WET (Write Everything Twice), com repetição de blocos entre ficheiros.

### Dezembro de 2026 (v1.1 — Refatoração e Documentação)
- Organização básica dos ficheiros em diretórios.
- Correção e atualização dos caminhos relativos (paths).
- Atualização do script da base de dados (`avanca.sql`).
- Criação da documentação (`README.md`).

---

## Melhorias Futuras
- Aplicar o princípio DRY (Don't Repeat Yourself) para reutilização de código (ex: ficheiros de configuração e componentes partilhados).
- Reorganizar a arquitetura do projeto seguindo padrões modernos de PHP (como MVC).
- Implementar sistema de rotas definidas e protegidas.
- Separar a lógica PHP da camada visual HTML (uso de templates).
- Migrar o código atual e `MySQLi` para POO (Programação Orientada a Objetos) e PDO.
