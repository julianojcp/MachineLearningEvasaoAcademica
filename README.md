# Introdução

Autor: Juliano Cezar <juliano.jcp@gmail.com>
Data: 29/04/2026

Sistema contém 2 modulos:
1) Python Evasão
2) PHP Interface

Ainda contém um projeto Jupyter para análise da base de dados e geração do modelo de regressão a ser utilizado no sistema Evasão.

# Dependências

Linux (ambiente de teste Debian 12)
Dependencias: apt install python3-pip python3-venv

# Recursos

O projeto Python utiliza
- FastAPI
- Pydantic para validação dos dados

E não contempla HTTPS, recurso normalmente fornecido pelo servidor web dedicado.

# LLM Local

Optei pelo `ollama run phi-4-mini` devido a limitações de hardware (8gb) e foi indicado pelo Google Gemini como melhor balanceamento entre limitação e quantização.
Também indicado o `llama3.2` para equilibrio e idioma portugues.
Caso não execute, utilizar o `phi-4-mini` para rapidez nas respostas. Este ultimo também foi bem treinado para raciocínio lógico, interpretação de dados e sínteses.

Mas na verdade o único que rodou foi o `ollama run qwen3.5`, que apresenta bom raciocínio e quantização 4.

# Modo de usar

## Analise dos dados
Para realizar a análise dos dados utiliza-se o Jupyter
1. cd Jupyter
2. python3 -m venv venv
3. source venv/bin/activate
4. pip install jupyter
5. jupyter notebook RegressaoEvasaoAcademica.ipynb

## LLM
1. ollama run phi4-mini

## Banco de dados MySQL

Case local:
1. mysql < banco.sql

Case docker:
1. docker run -d --name mysql_fiap -e MYSQL_ROOT_PASSWORD=AprovarJuliano -e MYSQL_DATABASE=fiap_db -p 3306:3306 mysql:8
2. docker exec mysql_fiap "/usr/bin/mysql -pAprovarJuliano < /banco.sql"

## Python
1. pip install -r requirements.txt
2. python main.py

## PHP
1. php artisan serve

## Exemplo

Acesse pelo navegador http://localhost:8000
Faça login com o usuario inicial admin e senha admin
Altere a senha inicial
Acesse o menu: Probabilidade de evasão
Preencha os dados do formulario e envie
O resultado será exibido em tela
Posteriormente, pode-se revisar as consultas realizadas pelo menu: Lista de consultas


