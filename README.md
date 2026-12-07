# Pistão Certo

Avaliador de preço de veículos em **Laravel** que vai além do valor da tabela FIPE: o preço base é ajustado por intenção (compra ou venda), estado de conservação, quilometragem, histórico e documentação, para estimar uma faixa de preço mais próxima da realidade.

O projeto é desenvolvido de forma incremental (*build in public*), priorizando a solidez do back-end e das regras de negócio antes da camada visual e do deploy.

![Resultado da avaliação](docs/resultado.png)

---

## Como funciona

1. O usuário busca o veículo (ex.: "Civic 2020") e escolhe um dos resultados.
2. Preenche um formulário com intenção, estado, quilometragem, passagem por leilão, histórico de sinistro e situação da documentação.
3. O sistema aplica os ajustes sobre o preço FIPE e devolve um **valor mínimo, sugerido e máximo**, com o detalhamento de cada fator.

---

## Principais funcionalidades e regras

### 1. Integração e cache (`FipeService`)
* Consulta de dados veiculares na API `fipex.com.br` com `Http::get()`.
* **Cache de 24 horas** nas buscas e na consulta por ID, para evitar chamadas repetidas a uma API gratuita e deixar mais rápida a consulta de veículos comuns.
* A chave do cache da busca considera o termo pesquisado **e a página**, então cada página da paginação é cacheada separadamente.
* Paginação (`page` e `limit`) preservando a busca nas views Blade.

### 2. Motor de avaliação (`CalculadoraVeiculoService`)
* **Faixas por intenção** (percentual sobre a FIPE, antes dos ajustes):

  | Intenção | Mínimo | Sugerido | Máximo |
    |----------|--------|----------|--------|
  | Compra   | 80%    | 90%      | 100%   |
  | Venda    | 90%    | 98%      | 105%   |

* **Ajustes somados**, nunca porcentagem sobre porcentagem, para que o usuário entenda o preço final sem precisar fazer conta:

  | Fator | Ajuste |
    |-------|--------|
  | Estado: novo | +5% |
  | Estado: conservado | 0% |
  | Estado: usado | -3% |
  | Estado: descuidado | -12% |
  | Passagem por leilão | -15% |
  | Histórico de sinistro / acidente | -15% |
  | Documentação irregular | -15% |

* **Quilometragem:** cálculo baseado na quilometragem anualizada. Quando o campo é deixado em branco, o fator não gera impacto adicional (0%).
* **Trava de piso (45%):** o preço sugerido nunca fica abaixo de 45% da FIPE, para evitar distorções extremas quando vários ajustes negativos se acumulam.
* O resultado mostra o **detalhamento de cada fator**, para que o usuário veja de onde saiu o ajuste total.

### 3. Camada HTTP e interface (`VeiculoController` + Blade)
* Controller com **injeção de dependência** dos serviços.
* **Validação** das requisições do formulário.
* O formulário mantém os valores enviados depois do cálculo.
* Templates Blade com paginação que preserva os parâmetros de busca.

---

## Como rodar

**Requisitos:** PHP, Composer e uma versão do Laravel compatível com o `composer.json` do projeto.

```bash
git clone https://github.com/JRafaelRosa/pistao-certo.git
cd pistao-certo

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate   # necessário se o cache estiver configurado para usar o banco de dados

php artisan serve
```

Depois é só abrir `http://127.0.0.1:8000/veiculos`.

> A API Fipex é consultada diretamente, sem chave de acesso configurada no projeto.

---

## Próximos passos (roadmap)

* [ ] **Veículos modificados:** formulário próprio em que o usuário informa as peças instaladas, o preço pago e a quilometragem de uso de cada uma. O valor de cada peça no cálculo leva em conta o desgaste pela quilometragem; quando o usuário não souber a quilometragem de uso, o sistema considera 50% do valor original. O resultado mostra três valores separados: veículo base, peças e veículo com as peças.
* [ ] **Refinamento do formulário** de informações do veículo.
* [ ] **Camada visual:** evolução da interface e da experiência de comparação lado a lado entre veículos.
* [ ] **Deploy:** publicação de um ambiente de demonstração após a estabilização das regras.

---

## Stack

* **Back-end:** PHP / Laravel
* **Dados externos:** API `fipex.com.br` (com cache e paginação)
* **Front-end:** Blade Templates

---

## Status

Em desenvolvimento ativo. O núcleo back-end e as regras principais estão estruturados; as regras para veículos preparados e a camada visual estão em evolução.
