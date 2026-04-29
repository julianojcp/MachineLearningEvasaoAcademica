#!/bin/sh

echo
echo Esperado: risco alto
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

echo
echo Esperado: risco baixo
curl -X POST "http://127.0.0.1:8001/predict" \
-H "Content-Type: application/json" \
-H "x-api-key: KeepItSimpleKey" \
-d '{
  "numero_presenca": 170,
  "numero_faltas": 12,
  "media_nota_todas_disciplinas": 8.5,
  "media_dias_atraso_mensalidades": 1,
  "media_acessos_mensais_plataforma_ead": 15
}'

echo
echo Esperado: erro de validação
curl -X POST "http://127.0.0.1:8001/predict" \
-H "Content-Type: application/json" \
-H "x-api-key: KeepItSimpleKey" \
-d '{
  "numero_presenca": 500,
  "numero_faltas": 12,
  "media_nota_todas_disciplinas": 8.5,
  "media_dias_atraso_mensalidades": 1,
  "media_acessos_mensais_plataforma_ead": 15
}'

echo
echo Esperado: erro de falta de valores
curl -X POST "http://127.0.0.1:8001/predict" \
-H "Content-Type: application/json" \
-H "x-api-key: KeepItSimpleKey" \
-d '{
  "numero_presenca": 170
}'


echo
echo Esperado: erro de autenticação
curl -X POST "http://127.0.0.1:8001/predict" \
-H "Content-Type: application/json" \
-d '{
  "numero_presenca": 170
}'

echo
echo Esperado: limite de requisições
curl -X POST "http://127.0.0.1:8001/predict" \
-H "Content-Type: application/json" \
-H "x-api-key: KeepItSimpleKey" \
-d '{
  "numero_presenca": 170,
  "numero_faltas": 12,
  "media_nota_todas_disciplinas": 8.5,
  "media_dias_atraso_mensalidades": 1,
  "media_acessos_mensais_plataforma_ead": 15
}'
