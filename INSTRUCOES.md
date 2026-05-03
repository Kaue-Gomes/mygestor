# Instruções de Configuração - MyGestor

## Pré-requisitos

- Servidor web (Apache/Nginx)
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Extensões PHP: mysqli, pdo_mysql

## Passo a Passo para Configuração

### 1. Configurar o Banco de Dados

```bash
# Acessar o MySQL
mysql -u root -p

# Criar o banco de dados
CREATE DATABASE mygestor_example;

# Sair do MySQL
exit;

# Importar os dados
mysql -u root -p mygestor_example < mygestor_example.sql
```

### 2. Configurar o Servidor Web

1. **Copiar os arquivos** para o diretório do servidor web
2. **Verificar permissões** dos diretórios de upload e logs
3. **Configurar o PHP** para suportar uploads de arquivos

### 3. Verificar Configurações de Conexão

Os arquivos já estão configurados com:
- Host: localhost
- Usuário: root
- Senha: (vazia)
- Banco: mygestor_example

Se suas configurações forem diferentes, edite os arquivos:
- `back/conexao.php`
- `back/security/config.php`

### 4. Acessar o Sistema

1. **Abrir o navegador**
2. **Acessar**: `http://localhost/mygestordashexample.codesky.com.br/`
3. **Fazer login** com as credenciais de exemplo

## Credenciais de Acesso

### Para Administrador
- **Email**: joao.silva@exemplo.com
- **Senha**: (precisa resetar - ver instruções abaixo)

### Para Boss/Gerente
- **Email**: admin@exemplo.com
- **Senha**: (precisa resetar - ver instruções abaixo)

## Reset de Senhas

Se precisar resetar as senhas, execute no MySQL:

```sql
-- Reset senha do administrador
UPDATE administrador SET senha = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'joao.silva@exemplo.com';

-- Reset senha do boss
UPDATE boss SET senha = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email = 'admin@exemplo.com';
```

**Nova senha**: `password`

## Estrutura de Diretórios

```
mygestordashexample.codesky.com.br/
├── back/                    # Backend PHP
│   ├── administrador/       # Área do administrador
│   ├── boss/               # Área do gerente
│   ├── vendedor/           # Área do vendedor
│   ├── security/           # Configurações de segurança
│   └── conexao.php         # Arquivo de conexão principal
├── boss/                   # Interface do gerente
├── colaboradores/          # Interface dos colaboradores
├── estoque/               # Sistema de estoque
├── assets/                # Recursos estáticos (CSS, JS, imagens)
├── uploads/               # Uploads de arquivos
└── logs/                  # Logs do sistema
```

## Funcionalidades Principais

### Para Administradores
- Gestão de funcionários
- Relatórios de vendas
- Configurações do sistema
- Gestão de veículos

### Para Gerentes (Boss)
- Dashboard com estatísticas
- Gestão de colaboradores
- Metas e objetivos
- Relatórios gerenciais

### Para Vendedores
- Cadastro de clientes
- Registro de vendas
- Consulta de estoque
- Relatórios pessoais

## Solução de Problemas

### Erro de Conexão com Banco
- Verificar se o MySQL está rodando
- Confirmar credenciais no arquivo `conexao.php`
- Verificar se o banco `mygestor_example` existe

### Erro de Upload de Arquivos
- Verificar permissões do diretório `uploads/`
- Configurar `upload_max_filesize` no PHP
- Verificar `post_max_size` no PHP

### Erro de Permissões
- Dar permissão de escrita nos diretórios:
  - `uploads/`
  - `logs/`
  - `back/logs/`

## Backup e Restauração

### Backup do Banco
```bash
mysqldump -u root -p mygestor_example > backup_mygestor.sql
```

### Restauração
```bash
mysql -u root -p mygestor_example < backup_mygestor.sql
```

## Segurança

1. **Alterar senhas padrão** após primeiro acesso
2. **Configurar HTTPS** em produção
3. **Fazer backup regular** dos dados
4. **Manter o sistema atualizado**
5. **Configurar firewall** adequadamente

## Suporte

Para dúvidas ou problemas:
1. Verificar os logs em `logs/`
2. Consultar a documentação
3. Verificar configurações do servidor
4. Testar em ambiente de desenvolvimento primeiro

## Notas Importantes

- Este é um sistema de exemplo com dados fictícios
- Não usar em produção sem configurações adequadas de segurança
- Fazer backup antes de qualquer modificação
- Testar todas as funcionalidades após a instalação
