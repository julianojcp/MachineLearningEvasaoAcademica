# Introdução

Autor: Juliano Cezar <juliano.jcp@gmail.com>
Data: 29/04/2026

Sistema contém 3 modulos:
1) Modelo de predição Python de Evasão Academica
2) API Python para predizer novos dados
2) Interface web em PHP Laravel

Foi utilizado Jupyter para análise da base de dados e geração do modelo de classificação a ser utilizado no sistema API. A interface Web gerencia, consulta e realiza a predição consumindo esta API.


# Dependências

Linux (ambiente de teste Debian 12)
Dependencias: apt install python3-pip python3-venv

# Recursos

Python 3.11
PHP 8.2
MySQL 8

Para analise dos dados e geração do modelo ML foi utilizado Python e as bibliotecas: pandas para leitura e organização dos dados em DataFrames, matplot para desenho de graficos para estudo, seaborn para auxiliar na visualização de correlação, scikit-learn para treinar o modelo e por fim o joblib para salvar o modelo gerado para consumo futuro.

Para fornecer a API utilizamos Python e as seguintes bibliotecas: python-dotenv para ler arquivo .env e facilitar a configuração do sistema, fastapi para gerar os endpoints REST, uvicorn como seu parceiro atuando como webserver assincrono, slowapi para aplicar um rate-limit e pydantic para validação de input do usuário.

# LLM Local

Foi optado pelo `ollama run phi4-mini` devido a limitações de hardware (8gb) e indicação do Google Gemini como melhor modelo com bom balanceamento entre limitação de tamanho, processamento e quantização, e por ter sido treinado para raciocínio lógico, interpretação de dados e sínteses.

Também indicado o `llama3.2` para equilibrio em desempenho com idioma portugues.

# Modo de usar

Como rodar o projeto em ambiente local.

## Preparação do ambiente virtual python
```
python3 -m venv venv
source venv/bin/activate
pip install -r requirements.txt
```

## Analise dos dados
Para realizar a análise dos dados utilizou-se o Jupyter, contendo documentação das etapas realizadas.
O notebook utiliza a base de dados `dados.csv` fornecida pelo cliente.
O resultado da execução constrói o modelo a ser utilizado na API Python.
```
jupyter notebook modelo/ClassificacaoEvasaoAcademica.ipynb
```

## API Python
Executa um nó API RESTful para predição de novos dados sobre modelo treinado
Antes de executá-lo é necessário criar o arquivo .env para armazenar as credenciais
```
cd api
cp -v .env-example .env
vi .env
cd -
```

Comando auxiliar para gerar uma Key aleatória:
`python -c "import secrets; print(secrets.token_urlsafe(32))"`

Feito os ajustes no .env, execute a aplicação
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

O FastAPI gera automaticamente um Swagger, disponivel em http://127.0.0.1:8001/docs


## LLM
Utiliza-se o ollama pré-instalado no ambiente para gerar explanação dos dados.
Para instalação utilizou-se o guia oficial de: https://ollama.com/download
```
ollama run phi4-mini
```

## Banco de dados MySQL

O banco de dados requerido foi o MySQL.
Para compatibilidade, o arquivo `banco.sql` contém o schema inicial da aplicação.

Case local:
1. mysql < banco.sql

Case docker:
1. docker run -d --name mysql_fiap -e MYSQL_ROOT_PASSWORD=AprovarJuliano -e MYSQL_DATABASE=fiap_db -p 3306:3306 mysql:8
2. docker exec mysql_fiap "/usr/bin/mysql -pAprovarJuliano < /banco.sql"

## PHP
A interface web foi gerada utilizando Laravel com UI Bootstrap e JQuery para agilidade e compatibilidade.

Antes de executá-lo é necessário criar o arquivo .env para armazenar as credenciais
```
cd web
cp -v .env-example .env
vi .env
php artisan serve
```

O arquivo .env foi pré-configurado para utilizar as credenciais definidas neste documento, Mysql/Docker e API.

Uma vez tendo sucesso na execução, o sistema web estará disponível acessando pelo navegador http://localhost:8000

# Exemplo

Acesse pelo navegador http://localhost:8000 e faça login com o usuario inicial admin e senha admin

Altere a senha inicial

Acesse o menu: Probabilidade de evasão

Preencha os dados do formulario e envie

O resultado será exibido em tela

Posteriormente, pode-se revisar as consultas realizadas pelo menu: Lista de consultas

Acesse o menu: Lista de consultas

Utilize o filtro para localizar o nome do aluno de teste

Solicite explicação da IA sobre o resultado obtido

