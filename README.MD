# Projeto Oficina de Artes (PHP + HTML Puro)

Este é um projeto simples de estudo, implementando um CRUD básico em PHP puro com conexão MySQL via PDO e upload de arquivos, sem uso de CSS.

## Requisitos

* Servidor Web (Apache, Nginx, etc.)
* PHP
* MySQL/MariaDB

## Como Rodar

1.  **Clone o Repositório ou Baixe os Arquivos:**
    ```bash
    git clone ['https://github.com/Oluiscruz/oficinaUNIFBV']
    cd oficina-artes
    ```

2.  **Crie a Pasta de Uploads:**
    Certifique-se de que a pasta `uploads/` existe e tem permissões de escrita pelo servidor web.
    ```bash
    mkdir uploads
    # Para Linux/Mac (pode variar, use com cautela):
    # sudo chmod -R 777 uploads/ 
    ```

3.  **Configurar o Banco de Dados:**
    * Acesse seu gerenciador MySQL (e.g., phpMyAdmin).
    * Execute o script `sql_setup.sql` (ou o código na seção 2 acima) para criar o banco `oficina_db` e a tabela `sobre`.

4.  **Configurar a Conexão PHP:**
    * Abra o arquivo `db.php`.
    * Altere as variáveis `$user`, `$pass` e, se necessário, `$host` para corresponderem às credenciais do seu banco de dados.
    ```php
    // db.php
    $host = 'localhost'; 
    $db   = 'oficina_db'; 
    $user = 'root'; // <--- MUDAR
    $pass = 'SUA_SENHA'; // <--- MUDAR
    // ...
    ```

5.  **Acessar no Navegador:**
    Abra seu navegador e acesse a URL do projeto (e.g., `http://localhost/oficina/index.php`).