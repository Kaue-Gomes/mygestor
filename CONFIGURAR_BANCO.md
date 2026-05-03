# Configuração do Banco de Dados - MyGestor

## Problema Identificado

O erro "SyntaxError: Unexpected token 'E', "Erro na co"... is not valid JSON" indica que o servidor está retornando uma mensagem de erro em texto puro ao invés de JSON válido. Isso geralmente acontece quando há um problema de conexão com o banco de dados.

## Solução: Configurar o Banco de Dados

### 1. Verificar se o MySQL está rodando

Certifique-se de que o servidor MySQL está ativo:
- **XAMPP**: Inicie o Apache e MySQL no painel de controle
- **WAMP**: Inicie os serviços
- **LAMP**: `sudo service mysql start`

### 2. Criar o Banco de Dados

#### Opção 1: Via phpMyAdmin
1. Acesse `http://localhost/phpmyadmin`
2. Clique em "Novo" para criar um banco
3. Nome do banco: `mygestor_example`
4. Collation: `utf8mb4_general_ci`
5. Clique em "Criar"

#### Opção 2: Via Linha de Comando
```bash
mysql -u root -p
CREATE DATABASE mygestor_example CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
exit
```

### 3. Importar os Dados

#### Via phpMyAdmin:
1. Selecione o banco `mygestor_example`
2. Clique na aba "Importar"
3. Escolha o arquivo `mygestor_example.sql`
4. Clique em "Executar"

#### Via Linha de Comando:
```bash
mysql -u root -p mygestor_example < mygestor_example.sql
```

### 4. Verificar a Configuração

#### Teste de Conexão:
Acesse: `http://localhost/mygestordashexample.codesky.com.br/test_db.php`

**Resposta Esperada (sucesso):**
```json
{
  "status": "sucesso",
  "mensagem": "Conexão com banco de dados estabelecida",
  "database": "mygestor_example",
  "tables_count": 8,
  "tables": ["administrador", "boss", "cliente", "usuario", "veiculo", "venda", "venda_veiculo"]
}
```

**Se houver erro:**
```json
{
  "status": "erro",
  "mensagem": "Erro na conexão: SQLSTATE[HY000] [1049] Unknown database 'mygestor_example'",
  "codigo_erro": 1049,
  "database": "mygestor_example"
}
```

### 5. Configurações Alternativas

Se você usar configurações diferentes do padrão, edite o arquivo `back/conexao.php`:

```php
$host = 'localhost';        // Seu host MySQL
$dbname = 'mygestor_example'; // Nome do seu banco
$username = 'root';         // Seu usuário MySQL
$password = '';             // Sua senha MySQL (vazia por padrão no XAMPP)
```

### 6. Problemas Comuns

#### Erro 1049: Unknown database
- **Causa**: Banco de dados não existe
- **Solução**: Criar o banco conforme passos 2 e 3

#### Erro 1045: Access denied
- **Causa**: Usuário/senha incorretos
- **Solução**: Verificar credenciais no arquivo `conexao.php`

#### Erro 2002: Can't connect to server
- **Causa**: MySQL não está rodando
- **Solução**: Iniciar o servidor MySQL

### 7. Credenciais de Teste

Após configurar o banco, use estas credenciais para testar o login:

**Administrador:**
- Email: `joao.silva@exemplo.com`
- Senha: `123456`

**Boss/Gerente:**
- Email: `admin@exemplo.com`
- Senha: `123456`

**Vendedor:**
- Email: `maria.santos@exemplo.com`
- Senha: `123456`

### 8. Configurações Atualizadas

**Banco de Dados:**
- Nome: `codesk96_mygestorexample`
- Usuário: `codesk96_gomes`
- Senha: `Kauegomes12#`

**URLs do Sistema:**
- Todas as URLs foram corrigidas para usar `https://mygestorexample.codesky.com.br`
- Headers CORS configurados para permitir requisições cross-origin

### 9. Estrutura das Tabelas

O banco `codesk96_mygestorexample` contém:
- `administrador` - Dados dos administradores
- `boss` - Dados dos gerentes/chefes
- `cliente` - Informações dos clientes
- `usuario` - Dados dos vendedores
- `veiculo` - Catálogo de veículos
- `venda` - Registros de vendas
- `venda_veiculo` - Relacionamento vendas-veículos

### 10. Após Configurar

1. **Delete o arquivo de teste**: `test_db.php` (por segurança)
2. **Teste o login** no sistema
3. **Verifique os logs** em `back/logs/` se houver problemas

## Suporte

Se o problema persistir:
1. Verifique os logs do Apache/Nginx
2. Verifique os logs do MySQL
3. Confirme as permissões dos arquivos PHP
4. Teste a conexão com o arquivo `test_db.php`
