# 📘 Documentação da API - Sistema de Usuários

## 📋 Visão Geral
API RESTful para gerenciamento de usuários com operações CRUD completas, validação de senha forte e geração de UUID.

---

## 🔗 Endpoints

### 1. 🆕 Criar Usuário
**POST** `/api_noite.php`

#### 📤 Request Body (JSON)
```json
{
    "nome": "João Silva",
    "email": "joao@email.com",
    "senha": "Senha@123",
    "telefone": "31912345678",
    "endereco": "Rua A, 123",
    "estado": "MG",
    "data_nascimento": "1990-01-01"
}
```

#### ✅ Requisitos da Senha
- Mínimo 8 caracteres
- Pelo menos 1 letra maiúscula
- Pelo menos 1 letra minúscula  
- Pelo menos 1 número
- Pelo menos 1 caractere especial (@$!%?#&)

#### 📥 Response (Sucesso - 200)
```json
{
    "mensagem": "Cliente cadastrado com sucesso",
    "cliente": {
        "id": "83fd5734-5caa-489a-a694-556cd2ce1c5d",
        "nome": "João Silva",
        "email": "joao@email.com",
        "telefone": "31912345678",
        "endereco": "Rua A, 123",
        "estado": "MG",
        "data_nascimento": "1990-01-01"
    }
}
```

#### ❌ Possíveis Erros
- `400` - Campos obrigatórios faltando
- `400` - Email já cadastrado
- `400` - Senha fraca
- `400` - Telefone inválido
- `500` - Erro interno do servidor

---

### 2. 📋 Listar Todos os Usuários
**GET** `/listar_usuarios.php`

#### 📥 Response (Sucesso - 200)
```json
[
    {
        "id": "83fd5734-5caa-489a-a694-556cd2ce1c5d",
        "nome": "João Silva",
        "email": "joao@email.com",
        "telefone": "31912345678",
        "endereco": "Rua A, 123",
        "estado": "MG",
        "data_nascimento": "1990-01-01"
    }
]
```

#### ❌ Possíveis Erros
- `405` - Método não permitido

---

### 3. 🔍 Buscar Usuário por ID
**GET** `/busca_usuarioID.php?id={uuid}`

#### 📋 Parâmetros
- `id` - UUID do usuário (obrigatório)

#### 📥 Response (Sucesso - 200)
```json
{
    "id": "83fd5734-5caa-489a-a694-556cd2ce1c5d",
    "nome": "João Silva",
    "email": "joao@email.com",
    "telefone": "31912345678",
    "endereco": "Rua A, 123",
    "estado": "MG",
    "data_nascimento": "1990-01-01"
}
```

#### ❌ Possíveis Erros
- `400` - ID não fornecido
- `404` - Usuário não encontrado
- `405` - Método não permitido

---

### 4. 🗑️ Excluir Usuário
**DELETE** `/excluir_usuario.php?id={uuid}`

#### 📋 Parâmetros
- `id` - UUID do usuário (obrigatório)

#### 📥 Response (Sucesso - 200)
```json
{
    "mensagem": "Usuário deletado com sucesso"
}
```

#### ❌ Possíveis Erros
- `400` - ID não fornecido
- `404` - Usuário não encontrado
- `405` - Método não permitido

---

## 🛠️ Configuração do Banco de Dados

### 📊 Estrutura da Tabela `api_usuarios`
```sql
CREATE TABLE api_usuarios (
    id VARCHAR(36) PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(15) NOT NULL,
    endereco TEXT NOT NULL,
    estado CHAR(2) NOT NULL,
    data_nascimento DATE NOT NULL
);
```

### 🔧 Configuração de Conexão (`db.php`)
```php
$host = "******";
$user = "****";
$pass = "*******";
$db = "********";
```

---

## 🧪 Testes com HTTP Files

### ➕ Criar Usuário
```http
POST http://localhost/ArthurAlves/api_noite.php
Content-Type: application/json

{
    "nome": "arthusdsr",
    "email": "arthsusdr.bfd@example.com",
    "senha": "1234h@A3",
    "telefone": "12345678955",
    "endereco": "Rua A, 123",
    "estado": "MG",
    "data_nascimento": "1990-02-11"
}
```

### 📋 Listar Usuários
```http
GET http://localhost/ArthurAlves/listar_usuarios.php
```

### 🔍 Buscar por ID
```http
GET http://localhost/ArthurAlves/busca_usuarioID.php?id=83fd5734-5caa-489a-a694-556cd2ce1c5d
```

### 🗑️ Excluir Usuário
```http
DELETE http://localhost/ArthurAlves/excluir_usuario.php?id=9
```

---

## ⚠️ Observações Importantes

1. **🔒 Segurança**: Senhas são criptografadas usando `password_hash()`
2. **🆔 Identificação**: UUID v4 é gerado automaticamente para cada usuário
3. **📞 Telefone**: Apenas números são permitidos (9-12 dígitos)
4. **📧 Email**: Validação de unicidade no banco de dados
5. **🌐 CORS**: Configurado para permitir requisições de qualquer origem

---

## 🚀 Próximos Passos Sugeridos

- [ ] Implementar autenticação JWT
- [ ] Adicionar paginação na listagem de usuários
- [ ] Implementar atualização (PUT) de usuários
- [ ] Adicionar validação de email mais robusta
- [ ] Implementar rate limiting
- [ ] Adicionar logging de operações
