# API REST da Cervejaria Online (Yii2)

API para a app Android (Volley). Autenticação por token, respostas sempre em JSON.

## Instalação no servidor
```
composer install
cp config/db.example.php config/db.php     # e preencher com os dados da BD
mysql -u UTILIZADOR -p NOME_BD < sql/schema.sql     # uma única vez
chmod -R 777 runtime web/assets
```
Testar em `http://SERVIDOR/PASTA/api/web/api/cervejas`.
Os URLs em baixo são relativos a `http://SERVIDOR/PASTA/api/web`.
Requer PHP 7.4+, MySQL/MariaDB e Apache com `mod_rewrite` e `AllowOverride All`.
Erros do servidor: `runtime/logs/app.log`.

## Endpoints
Token: cabeçalho `Authorization: Bearer <token>` (ou `?access-token=<token>`).

| Método | URL | Auth | Corpo (JSON) | Resposta |
|---|---|---|---|---|
| POST | /api/auth/registo | não | username, email, password, nome, telefone?, morada? | 201 `{token, user}` |
| POST | /api/auth/login | não | username, password | 200 `{token, user}` / 401 |
| GET | /api/cervejas | não | `?pesquisa=&estilo=&marca=` | array de cervejas |
| GET | /api/cervejas/{id} | não | | cerveja / 404 |
| GET | /api/carrinho | sim | | `{itens:[...], total}` |
| POST | /api/carrinho | sim | cerveja_id, quantidade? | 201 item (soma se já existir) |
| PUT | /api/carrinho/{id} | sim | quantidade (>=1) | item |
| DELETE | /api/carrinho/{id} | sim | | `{mensagem}` |
| GET | /api/favoritos | sim | | array de favoritos |
| POST | /api/favoritos | sim | cerveja_id | 201 favorito |
| DELETE | /api/favoritos/{cerveja_id} | sim | | `{mensagem}` |
| POST | /api/encomendas | sim | morada_entrega? | 201 encomenda (usa o carrinho e esvazia-o) |
| GET | /api/encomendas, /api/encomendas/{id} | sim | | encomendas com linhas |
| GET | /api/perfil | sim | | utilizador |
| PUT | /api/perfil | sim | nome?, email?, telefone?, morada?, nova_password? | utilizador / 422 |

Erros: JSON com `status` e `message` (401, 404, 422...). Erros de validação (422) vêm como `{campo: ["mensagem"]}`.

## Notas para a app Android
- Valores `DECIMAL` (preco, total, teor_alcoolico) podem vir como string em JSON: usar `getDouble("preco")`, que aceita ambos.
- DELETE devolve 200 com JSON (e não 204 vazio) porque o `JsonObjectRequest` do Volley falha com respostas sem corpo.
- Com Volley: `JsonObjectRequest` para POST/PUT/DELETE e `JsonArrayRequest` para `/cervejas` e `/favoritos`.
  Enviar o token sobrescrevendo `getHeaders()` ou no URL (`?access-token=`).
- Em HTTP (sem HTTPS) a app precisa de `android:usesCleartextTraffic="true"` no Manifest.
- Segurança: passwords guardadas com bcrypt (`password_hash`); a app guarda apenas o token nas SharedPreferences.
