# 🚌 CRUD Viações & Sistema de Auditoria

Sistema avançado para gerenciamento e controle de frotas de viações. A aplicação utiliza uma arquitetura limpa em PHP no padrão MVC (separando responsabilidades em Models, Controllers e Views) e conta com um motor de auditoria robusto que rastreia alterações estruturadas em formato JSON (Diff Seletivo).

## 🚀 Tecnologias Utilizadas

* **PHP 8+** — Lógica de back-end estruturada em MVC.
* **MySQL** — Banco de dados relacional para persistência de dados.
* **Docker & Docker Compose** — Containers para isolamento total do ambiente de desenvolvimento.
* **JSON** — Utilizado no banco de dados para serialização de logs complexos.

---

## 🛠️ Funcionalidades e Arquitetura

### 1. Inicialização Automatizada (`init.sql`)
O ambiente conta com execução automática de scripts de migração contidos em `/docker-entrypoint-initdb.d/`. O arquivo cria as tabelas base estruturadas do sistema (`viacoes_table`, `usuarios` e `registro_atividades`) populando dados de testes iniciais e aplicando **Indexes** estratégicos para acelerar consultas analíticas.
As tabelas serão populadas com dados de exemplo,e existem usuarios precriados: 

| E-mail                 | Senha              |
|------------------------|--------------------|
| contato@teste.com      | senha_criptografada |
| contato@dojorginho.com | senha_dojorginho   |


### 2. Padrão de Projeto e Responsabilidade Única
A lógica do sistema foi isolada em camadas dedicadas para evitar códigos misturados e garantir escalabilidade:
* **`ViacaoModel`:** Cuida apenas de ônibus, rotas, logos e dados das empresas.
* **`UsuarioModel`:** Gerencia e-mails, permissões e hash de senhas.
* **`RegistroAtividade` (Model):** Centraliza os métodos de persistência (`registrar`) e leitura (`buscarPorRegistro`) do histórico.

### 3. Motor de Auditoria por "Diff Seletivo" (JSON)
Em vez de sobrecarregar o banco repetindo dados redundantes, o sistema implementa um **Diff Seletivo**. Quando um registro é editado, a aplicação mapeia apenas os campos modificados e gera uma estrutura compacta em texto (salva em uma coluna do tipo `TEXT`) via `json_encode()`:

* **Exemplo de payload gerado em uma Edição (Edit):**
  ```json
  {
    "antes": {
      "nome": "Guanabara"
    },
    "depois": {
      "nome": "Guanabarem"
    }
  }
  ```
  
Ao renderizar a interface de auditoria, a camada de View executa um `json_decode()`, processa as alterações e entrega uma listagem legível para o usuário administrador (ex: *Nome: de "Guanabara" para "Henrique"*).

### 4. Vínculo de Dados Inclusivo (LEFT JOIN)

A listagem do histórico une a tabela de logs com a tabela de usuários através de um `LEFT JOIN`. Essa abordagem inclusiva garante a integridade dos dados de auditoria, permitindo que o log permaneça visível no sistema e indexado como ação do "Sistema" mesmo que o usuário que realizou a ação seja futuramente removido do banco.

---

## 📦 Estrutura do Projeto

```text
CRUD_viacoes/
├── docker/                 # Configurações de ambiente isolado
├── config/                 # Conexão com banco via PDO seguro
├── src/
│   ├── Models/             # Modelos de dados (Viacao, Usuario, RegistroAtividade)
│   ├── Controllers/        # Controladores de fluxo e ganchos de auditoria
│   └── Views/
│       └── logs/
│           └── index.php   # Interface gráfica de renderização dos logs
├── public/
│   └── index.php           # Ponto de entrada global (Session Placeholder)
├── init.sql                # Migrations automáticas do banco de dados
└── docker-compose.yml      # Orquestrador dos containers
```

---

## 🔧 Como Executar o Projeto

### Pré-requisitos

* [Git](https://git-scm.com)
* [Docker](https://www.docker.com/) e [Docker Compose](https://docs.docker.com/compose/)

### Passo a Passo

1. Clone o repositório:
```bash
git clone https://github.com/gustavohbz/CRUD_viacoes.git
```

2. Entre na pasta do projeto:
```bash
cd CRUD_viacoes
```

3. Inicialize os containers em segundo plano:
```bash
docker-compose up -d
```

4. Acesse a aplicação localmente:
```text
http://localhost:8080
```

---

## 📝 Notas de Desenvolvimento (Gargalos & Soluções)

Durante a evolução do sistema, importantes decisões de engenharia foram tomadas e documentadas:

* **Feedback de Operações:** Ajustado o retorno dos métodos do Service de `void` para `bool` para que os Controllers saibam exatamente quando disparar o gatilho de gravação de log.
* **Chaves Primárias Independentes:** Correção do erro de violação de integridade `1062 Duplicate entry`. O ID do log foi desacoplado do `registro_id` e configurado como `AUTO_INCREMENT` próprio.
* **Preservação de Contexto:** A lógica de exclusão (`delete`) foi invertida nos controladores para buscar (`find`) e capturar as propriedades do objeto na memória do PHP antes de destruí-lo no banco de dados.
* **Placeholder de Sessão:** Como a implementação do fluxo completo de login foi postergada para simplificação de escopo, o `public/index.php` injeta de forma estática um ID de administrador (`$_SESSION['usuario_id'] = 1`) para alimentar o motor de auditoria de forma consistente.

