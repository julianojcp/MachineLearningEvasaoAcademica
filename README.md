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

Optei pelo `ollama run phi4-mini` devido a limitações de hardware (8gb) e foi indicado pelo Google Gemini como melhor balanceamento entre limitação e quantização, por ter sido treinado para raciocínio lógico, interpretação de dados e sínteses.

Também indicado o `llama3.2` para equilibrio em desempenho com idioma portugues.

# Modo de usar

## Preparação do ambiente virtual python
```
python3 -m venv venv
source venv/bin/activate
pip install -r requirements.txt
```

## Analise dos dados
Para realizar a análise dos dados utiliza-se o Jupyter, contendo documentação das etapas realizadas
Como resultado da execução gera o modelo a ser utilizado na API Python
```
jupyter notebook modelo/ClassificacaoEvasaoAcademica.ipynb
```

## API Python
Executa um nó API RESTful para predição de novos dados ao modelo treinado
Antes de executá-lo é necessário criar o arquivo .env para armazenar as credenciais
```
cd api
cp -v .env-example .env
vi .env
cd -
```

Comando auxiliar para gerar uma Key aleatória:
`python -c "import secrets; print(secrets.token_urlsafe(32))"`

Então execute a aplicação
```
python api/main.py &
```

Foi escolhido o uso do uvicorn como servidor web preparado para requisições assíncronas, para uso em conjunto com o FastAPI.

Para validação da API e teste rápido
```
bash api/test.sh
```

Utilizamos uma requisição CURL como a exibida abaixo:
```
curl -X POST "http://127.0.0.1:8001/predict" \
-H "Content-Type: application/json" \
-H "x-api-key: KeepItSimpleKey" \
-d '{
  "numero_presenca": 150,
  "numero_faltas": 19,
  "media_nota_todas_disciplinas": 5.5,
  "media_dias_atraso_mensalidades": 3,
  "media_acessos_mensais_plataforma_ead": 15
}'
```

## LLM
Utiliza-se o ollama pré-instalado no ambiente para interpretação literal dos dados
Para instalação ver o guia oficial de: https://ollama.com/download
1. ollama run phi4-mini

## Banco de dados MySQL

Case local:
1. mysql < banco.sql

Case docker:
1. docker run -d --name mysql_fiap -e MYSQL_ROOT_PASSWORD=AprovarJuliano -e MYSQL_DATABASE=fiap_db -p 3306:3306 mysql:8
2. docker exec mysql_fiap "/usr/bin/mysql -pAprovarJuliano < /banco.sql"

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


