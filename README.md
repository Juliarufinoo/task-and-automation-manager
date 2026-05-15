# Task Manager

Um CRUD simples de tarefas construído com Laravel, MySQL e Blade.

![Screenshot da aplicação](public/screenshot.png)

---

## Stack

- PHP 8.1+
- Laravel 10
- MySQL
- Blade (HTML/CSS puro)

---

## Como rodar

```bash
# 1. Instalar dependências
composer install

# 2. Configurar o ambiente
cp .env.example .env
php artisan key:generate

# 3. Configurar banco de dados no .env
# DB_DATABASE=task_manager
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Rodar as migrations
php artisan migrate

# 5. Iniciar o servidor
php artisan serve
```

Acesse: [http://localhost:8000](http://localhost:8000)

---

## Funcionalidades

- Criar tarefa
- Editar tarefa
- Excluir tarefa
- Marcar como concluída
- Status: Pendente / Em andamento / Concluída

---

## Estrutura

```
app/
  Http/Controllers/TaskController.php
  Models/Task.php
database/
  migrations/
resources/
  views/
    layouts/app.blade.php
    tasks/index.blade.php
    tasks/create.blade.php
    tasks/edit.blade.php
  css/style.css  (em public/css/)
routes/
  web.php
```

---

## Conceitos demonstrados

Laravel · MVC · Rotas · Controllers · Models · Blade · HTML/CSS · MySQL · CRUD
