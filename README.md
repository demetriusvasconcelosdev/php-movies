# Gerenciador de filmes

Organize a personal movie collection with ratings and title search.

## Run locally

Use PHP 8.4+ with PDO SQLite. Run `php -S 127.0.0.1:8000 -t public public/index.php`. POST email and password (10–72 bytes) as JSON to /register then /login. Send the returned bearer token in Authorization.

GET or POST /movies with fields title director year rating. Filter with ?q=. Append /ID to GET, PUT or DELETE one record. This is a standalone PHP API without a web framework or UI.

## Project structure

The Movie value object validates input. Collection scopes every operation to the logged-in owner. The Records port separates application code from SQLite. Only public/ should be served.

## Verification

Exercise registration, login and the documented collection routes with an isolated local database.

<!-- fluxo -->
## Catálogo pessoal de filmes

Entre na conta, registre um filme com ano, direção e nota e use o identificador para consultar ou editar a ficha.

### Regras de negócio

- Título, ano, diretor e nota são obrigatórios. O ano contém apenas dígitos. A nota aceita valores numéricos entre 0 e 10.
- A coleção pertence à conta autenticada. A busca textual por `q` ignora diferenças entre maiúsculas e minúsculas.

### Fluxo HTTP verificado

| Etapa | Ação | Requisição | HTTP |
| ---: | --- | --- | ---: |
| 1 | Criar conta | `POST /register` | 201 |
| 2 | Iniciar sessão | `POST /login` | 200 |
| 3 | Criar registro | `POST /movies` | 201 |
| 4 | Listar registros | `GET /movies` | 200 |
| 5 | Consultar por ID | `GET /movies/{id}` | 200 |
| 6 | Atualizar dados | `PUT /movies/{id}` | 200 |
| 7 | Remover registro | `DELETE /movies/{id}` | 200 |

### Swagger e exemplos

O [contrato OpenAPI](docs/fluxo/openapi.json) reúne as operações do exemplo e as respostas da execução local em `http://127.0.0.1:8000`. Use credenciais de teste próprias e os valores de sessão devolvidos pela sua instância.

<details>
<summary>Abrir o contrato no Swagger UI local</summary>

Na raiz do repositório, execute o comando abaixo e abra [o Swagger UI](http://127.0.0.1:8091). O contêiner serve a documentação. Inicie a aplicação separadamente para consultar as rotas. As chamadas pelo navegador dependem das permissões de origem da API.

```sh
docker run --rm -p 127.0.0.1:8091:8080 \
  -v "$PWD/docs/fluxo:/exemplos:ro" \
  -e SWAGGER_JSON=/exemplos/openapi.json swaggerapi/swagger-ui
```

</details>

**1. Swagger UI com as operações de catálogo pessoal de filmes**

![Swagger UI com as operações de catálogo pessoal de filmes](docs/fluxo/1.png)

**2. Criar registro no Swagger UI**

![Criar registro no Swagger UI](docs/fluxo/2.png)
<!-- /fluxo -->
