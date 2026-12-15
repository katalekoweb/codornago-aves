# Codorna
### Gestão inteligente para explorações avícolas

O **Codorna** é uma plataforma SaaS de gestão de explorações avícolas. O objetivo é centralizar a gestão de aves, bandos, alimentação, vacinação, produção de ovos, vendas, finanças, tarefas, câmaras de vigilância, inteligência artificial e notificações.

A plataforma será desenvolvida para atender tanto pequenos produtores individuais como organizações empresariais com várias explorações.

---

# 1. Objetivos do projeto

O Codorna pretende oferecer uma solução completa para:

- Gestão de explorações avícolas.
- Gestão de diferentes tipos de aves.
- Gestão de bandos e lotes.
- Controlo de mortalidade e movimentação de aves.
- Gestão de alimentação e consumo de ração.
- Gestão de stock de rações.
- Planeamento de refeições.
- Gestão de vacinas e calendários de vacinação.
- Registo de produção de ovos.
- Gestão de vendas.
- Gestão financeira.
- Agendamento de tarefas.
- Monitorização das explorações através de câmaras.
- Deteção de comportamentos anormais através de inteligência artificial.
- Envio automático de alertas por SMS, email e WhatsApp.
- Relatórios e indicadores de desempenho.

# 2. Arquitetura do sistema

O Codorna será uma aplicação Laravel com arquitetura SaaS multitenant.

A primeira versão utilizará uma única base de dados partilhada entre todos os clientes.

Cada exploração (`farms`) será considerada um tenant.

Não será necessária uma tabela independente chamada `tenants`.

## Estrutura conceptual

```text
CODORNA
│
├── Base de dados partilhada
│
├── Exploração A
│   ├── Utilizadores
│   ├── Bandos
│   ├── Alimentação
│   ├── Vacinação
│   ├── Produção
│   ├── Finanças
│   ├── Câmaras
│   └── Alertas
│
├── Exploração B
│   ├── Utilizadores
│   ├── Bandos
│   ├── Alimentação
│   ├── Vacinação
│   ├── Produção
│   ├── Finanças
│   ├── Câmaras
│   └── Alertas
│
└── Exploração C
    └── ...
```

Todos os dados operacionais devem estar associados a uma exploração através de `farm_id`.

É obrigatório garantir que um utilizador só consegue consultar e modificar dados das explorações às quais tem acesso.

# 3. Gestão de utilizadores e explorações

O sistema permitirá dois modelos principais de utilização:

- Contas individuais.
- Organizações empresariais.

Uma exploração pode ter vários utilizadores e um utilizador pode participar em várias explorações.

A tabela `farm_users` estabelece essa relação.

## Papéis iniciais

| Papel | Responsabilidade |
|---|---|
| owner | Proprietário da exploração |
| manager | Gestor da exploração |
| worker | Funcionário ou colaborador |
| viewer | Utilizador com acesso de consulta |

O sistema deverá permitir:

- Criar explorações.
- Associar utilizadores.
- Definir permissões.
- Ativar ou desativar membros.
- Alternar entre explorações.
- Suspender explorações.

# 4. Países e moedas

Cada exploração estará associada a um país através de `country_id`.

A moeda será determinada automaticamente pelo país selecionado.

Exemplos:

| País | Código | Moeda | Símbolo |
|---|---|---|---|
| Angola | AO | AOA | Kz |
| Portugal | PT | EUR | € |
| Brasil | BR | BRL | R$ |
| Estados Unidos | US | USD | $ |

A tabela `countries` terá os seguintes campos:

- `name`
- `iso2`
- `iso3`
- `phone_code`
- `currency_code`
- `currency_name`
- `currency_symbol`
- `currency_decimal_places`
- `is_active`

Os valores monetários serão armazenados utilizando `DECIMAL`.

# 5. Módulos funcionais

## 5.1. Tipos de aves

Tabela: `bird_types`

Permite identificar diferentes espécies e tipos de aves.

Exemplos:

- Galinhas.
- Frangos de corte.
- Codornizes.
- Patos.
- Perus.
- Gansos.
- Outras aves.

O catálogo poderá ser expandido.

## 5.2. Gestão de bandos

Tabela: `flocks`

Permite gerir os diferentes lotes de aves de uma exploração.

Informações principais:

- Código do bando.
- Nome.
- Tipo de ave.
- Finalidade de produção.
- Sexo.
- Data de chegada.
- Data de nascimento.
- Quantidade inicial.
- Quantidade atual.
- Preço de aquisição.
- Estado.

## 5.3. Movimentação de aves

Tabela: `flock_movements`

Regista todas as movimentações que alteram a quantidade de aves.

Tipos de movimentos:

- Entrada.
- Nascimento.
- Mortalidade.
- Venda.
- Abate.
- Transferência de entrada.
- Transferência de saída.
- Ajuste positivo.
- Ajuste negativo.

O sistema deverá manter o histórico completo dos movimentos.

A quantidade atual deverá ser atualizada de forma consistente.

## 5.4. Registos diários

Tabela: `flock_daily_records`

Permite acompanhar diariamente:

- Quantidade de aves vivas.
- Consumo de água.
- Peso médio.
- Temperatura.
- Observações.

Cada bando deverá ter apenas um registo diário por data, conforme a regra definida na migration inicial.

## 5.5. Gestão de rações

Tabelas:

- `feed_types`
- `feeds`
- `feed_stocks`

Permite:

- Criar categorias de ração.
- Registar produtos.
- Registar fabricantes.
- Definir preços.
- Guardar composição nutricional.
- Controlar stock.
- Definir stock mínimo.
- Identificar produtos com stock baixo.

Exemplos de categorias:

- Ração inicial.
- Ração de crescimento.
- Ração de acabamento.
- Ração de postura.

## 5.6. Gestão de refeições

Tabelas:

- `feeding_schedules`
- `feeding_records`
- `feed_consumptions`

O sistema permitirá:

- Criar horários de alimentação.
- Definir quantidade prevista.
- Associar refeições aos bandos.
- Registar refeições realizadas.
- Acompanhar consumo diário.
- Calcular consumo por bando.
- Estimar custos de alimentação.

`feeding_records` será a fonte dos registos reais de refeições.

`feed_consumptions` será utilizado como resumo agregado, evitando duplicação de registos.

O registo de uma refeição deverá atualizar o stock de ração numa transação de base de dados.

## 5.7. Calendário de atividades

Tabela: `farm_schedules`

Permite organizar atividades gerais:

- Limpeza.
- Recolha de ovos.
- Manutenção.
- Compras.
- Outras atividades.

Cada tarefa poderá ter:

- Título.
- Categoria.
- Descrição.
- Data de início.
- Data de conclusão.
- Responsável.
- Estado.

## 5.8. Gestão de vacinas

Tabela: `vaccines`

Catálogo de vacinas utilizadas na exploração.

Informações:

- Nome.
- Fabricante.
- Doença que ajuda a prevenir.
- Método de administração.
- Dosagem recomendada.
- Descrição.

## 5.9. Calendário de vacinação

Tabela: `vaccination_schedules`

Permite planear vacinações por bando.

Funcionalidades:

- Definir vacina.
- Definir data prevista.
- Definir quantidade de aves.
- Definir dosagem.
- Acompanhar estado.
- Identificar vacinações em atraso.

## 5.10. Registos de vacinação

Tabela: `vaccination_records`

Regista vacinações efetivamente realizadas.

Informações:

- Bando.
- Vacina.
- Data de administração.
- Quantidade vacinada.
- Dosagem.
- Responsável.
- Próxima vacinação.
- Observações.

As recomendações de vacinação devem seguir orientação veterinária.

## 5.11. Produção de ovos

Tabela: `egg_production_records`

Permite acompanhar a produção diária.

Informações:

- Exploração.
- Bando.
- Data.
- Ovos recolhidos.
- Ovos partidos.
- Ovos rejeitados.
- Observações.

O sistema deverá calcular a quantidade disponível.

```text
Ovos disponíveis =
Ovos recolhidos
- Ovos partidos
- Ovos rejeitados
- Ovos vendidos
```

## 5.12. Vendas de ovos

Tabela: `egg_sales`

Permite registar vendas.

Informações:

- Número da venda.
- Cliente.
- Data.
- Quantidade vendida.
- Preço unitário.
- Desconto.
- Valor total.
- Estado do pagamento.
- Observações.

O sistema deverá impedir vendas superiores à quantidade disponível.

## 5.13. Gestão financeira

Tabela: `farm_transactions`

Permite registar receitas e despesas.

Tipos:

- Entrada.
- Saída.

Exemplos de receitas:

- Venda de ovos.
- Venda de aves.
- Outros recebimentos.

Exemplos de despesas:

- Compra de ração.
- Compra de aves.
- Vacinas.
- Medicamentos.
- Salários.
- Transporte.
- Manutenção.
- Outras despesas.

O sistema deverá permitir associar recebimentos às vendas e suportar pagamentos parciais.

O saldo de caixa será calculado com base nas entradas e saídas efetivamente pagas.

## 5.14. Gestão de câmaras

Tabela: `farm_cameras`

Permite registar as câmaras instaladas nas explorações.

Informações:

- Nome.
- Localização.
- Referência de ligação.
- Tipo de ligação.
- Estado.
- Observações.

A integração poderá utilizar câmaras IP compatíveis com RTSP ou ONVIF.

As credenciais das câmaras deverão ser protegidas.

## 5.15. Inteligência artificial

Tabela: `ai_detection_rules`

Permite configurar regras de deteção automática.

Possíveis deteções:

- Brigas entre aves.
- Comportamento anormal.
- Suspeita de doença.
- Sujidade.
- Intrusões.
- Possível mortalidade.
- Sobrelotação.
- Outros eventos.

Cada regra poderá ter:

- Nome.
- Tipo de deteção.
- Estado.
- Limite de confiança.
- Intervalo entre alertas.
- Configuração adicional.

A IA deverá funcionar como sistema de apoio à monitorização. As suspeitas de doença deverão ser confirmadas por pessoas qualificadas.

## 5.16. Alertas das câmaras

Tabela: `camera_alerts`

Regista os eventos identificados pelas câmaras e pelo sistema de IA.

Informações:

- Câmara.
- Regra de deteção.
- Bando associado, quando aplicável.
- Tipo de evento.
- Nível de confiança.
- Data da deteção.
- Imagem de evidência.
- Vídeo de evidência.
- Estado.
- Responsável pela revisão.

Os ficheiros de imagem e vídeo serão guardados em armazenamento próprio, mantendo na base de dados apenas os caminhos e metadados.

## 5.17. Configuração de notificações

Tabela: `notification_settings`

Cada utilizador poderá configurar as notificações que pretende receber em cada exploração.

Canais:

- SMS.
- Email.
- WhatsApp.

Será possível ativar ou desativar os canais e selecionar os eventos de interesse.

## 5.18. Histórico de notificações

Tabela: `notification_logs`

Regista as notificações enviadas.

Informações:

- Utilizador.
- Exploração.
- Alerta associado.
- Canal.
- Destinatário.
- Assunto.
- Mensagem.
- Estado.
- Identificador do fornecedor.
- Erro.
- Data de envio.

O sistema deverá permitir acompanhar notificações pendentes, enviadas e falhadas.

---

# 6. Estrutura da base de dados

O pacote inicial contém 25 migrations.

| Nº | Tabela | Descrição |
|---:|---|---|
| 1 | countries | Países e moedas |
| 2 | farms | Explorações |
| 3 | farm_users | Utilizadores das explorações |
| 4 | bird_types | Tipos de aves |
| 5 | flocks | Bandos |
| 6 | flock_movements | Movimentos dos bandos |
| 7 | flock_daily_records | Registos diários |
| 8 | feed_types | Categorias de ração |
| 9 | feeds | Produtos de ração |
| 10 | feed_stocks | Stock de ração |
| 11 | feeding_schedules | Horários de refeições |
| 12 | feeding_records | Refeições realizadas |
| 13 | feed_consumptions | Resumos de consumo |
| 14 | farm_schedules | Tarefas da exploração |
| 15 | vaccines | Catálogo de vacinas |
| 16 | vaccination_schedules | Planeamento de vacinação |
| 17 | vaccination_records | Registos de vacinação |
| 18 | egg_production_records | Produção de ovos |
| 19 | egg_sales | Vendas de ovos |
| 20 | farm_transactions | Receitas e despesas |
| 21 | farm_cameras | Câmaras |
| 22 | ai_detection_rules | Regras de IA |
| 23 | camera_alerts | Alertas |
| 24 | notification_settings | Preferências de notificação |
| 25 | notification_logs | Histórico de notificações |

A tabela `users` será fornecida pela instalação padrão do Laravel.

---

# 7. Regras importantes de negócio

## Isolamento multitenant

Todas as operações devem respeitar a exploração ativa.

A aplicação deverá verificar o `farm_id` em:

- Consultas.
- Criação.
- Edição.
- Eliminação.
- Relatórios.
- Exportações.
- Notificações.
- Processamento de IA.
- Jobs e tarefas agendadas.

As Policies e validações deverão impedir referências entre explorações diferentes.

## Operações financeiras

Todos os valores monetários devem utilizar `DECIMAL`.

A moeda deverá ser identificada pelo código ISO definido no país da exploração.

## Stock de ração

O stock não pode ficar negativo.

As operações de entrada e saída deverão ser transacionais.

## Quantidade de aves

Os movimentos deverão manter a quantidade atual do bando consistente.

Não deve ser possível efetuar movimentos que provoquem quantidades negativas sem uma autorização administrativa e uma regra explícita.

## Produção de ovos

As vendas não podem ultrapassar o stock disponível.

## Inteligência artificial

Os alertas devem ser sujeitos a revisão humana.

A IA não substitui avaliação veterinária.

---

# 8. Instalação

## Requisitos

- PHP compatível com a versão Laravel escolhida.
- Composer.
- MySQL ou MariaDB.
- Extensões PHP exigidas pelo Laravel.
- Node.js e npm, caso o frontend utilize Vite.

## Criar o projeto Laravel

```bash
composer create-project laravel/laravel codorna
```

Entrar na pasta:

```bash
cd codorna
```

## Configurar a base de dados

Criar uma base de dados chamada `codorna` e configurar o `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=codorna
DB_USERNAME=root
DB_PASSWORD=
```

## Instalar as migrations

Copiar os ficheiros de migration para:

```text
database/migrations/
```

Executar:

```bash
php artisan migrate
```

Verificar:

```bash
php artisan migrate:status
```

**Atenção:** a migration padrão de `users` deverá ser executada antes das migrations que a referenciam.

## Executar seeders

Depois de criar os seeders:

```bash
php artisan db:seed
```

Para recriar a base de dados em ambiente de desenvolvimento:

```bash
php artisan migrate:fresh --seed
```

Este último comando elimina os dados existentes. Nunca deve ser executado numa base de dados de produção sem uma estratégia de backup e autorização explícita.

---

# 9. Segurança

A segurança é essencial por se tratar de uma plataforma multitenant.

Requisitos:

- Autenticação segura.
- Autorização por papel e permissões.
- Isolamento de dados por exploração.
- Validação de todas as relações.
- Proteção de credenciais.
- Proteção de ficheiros privados.
- URLs temporários para evidências.
- Rate limiting.
- Validação de webhooks.
- Registo de ações sensíveis.
- Testes de acesso entre tenants.

Um filtro visual na interface não é suficiente para garantir isolamento. A validação deve acontecer no servidor.

---

# 10. Integrações externas

O Codorna deverá permitir integrar:

| Serviço | Finalidade |
|---|---|
| SMS Gateway | Envio de alertas SMS |
| WhatsApp Business | Notificações WhatsApp |
| SMTP / Email Provider | Envio de emails |
| RTSP / ONVIF | Comunicação com câmaras |
| Object Storage | Armazenamento de imagens e vídeos |
| Serviço de IA | Análise de imagens e vídeos |

As integrações deverão utilizar filas para operações demoradas.

As credenciais devem ser guardadas em variáveis de ambiente ou num gestor de segredos.

---

# 11. Dashboards e indicadores

Cada exploração deverá ter um dashboard com indicadores como:

### Aves
- Total de aves.
- Aves por bando.
- Mortalidade.
- Entradas e saídas.
- Peso médio.

### Alimentação
- Consumo diário.
- Consumo mensal.
- Custo de alimentação.
- Stock disponível.
- Alertas de stock mínimo.

### Vacinação
- Vacinações pendentes.
- Vacinações concluídas.
- Vacinações atrasadas.

### Ovos
- Produção diária.
- Produção mensal.
- Ovos disponíveis.
- Ovos vendidos.
- Receita.

### Finanças
- Receitas.
- Despesas.
- Saldo de caixa.
- Pagamentos pendentes.

### Vigilância
- Alertas novos.
- Alertas em revisão.
- Alertas confirmados.
- Eventos por câmara.

Todos os indicadores deverão respeitar a exploração ativa.

---

# 12. Funcionalidades futuras

Possíveis evoluções:

- Gestão de clientes e fornecedores.
- Compras e entradas detalhadas de stock.
- Gestão de medicamentos e tratamentos.
- Gestão de incubação.
- Gestão de ovos férteis e eclosão.
- Classificação de ovos por tamanho e qualidade.
- Gestão de equipamentos.
- Manutenção preventiva.
- Aplicação móvel.
- PWA.
- Relatórios PDF e Excel.
- Planos de subscrição.
- Pagamentos online.
- Gestão de organizações empresariais.
- Integração com sensores IoT.
- Monitorização ambiental.
- Análise preditiva de produção.
- Assistente inteligente para gestão da exploração.

---

# 13. Testes obrigatórios

Antes da disponibilização em produção, deverão existir testes automatizados para:

1. Isolamento entre explorações.
2. Permissões de utilizadores.
3. Criação e movimentação de bandos.
4. Cálculo da quantidade atual de aves.
5. Registo de refeições.
6. Atualização de stock.
7. Prevenção de stock negativo.
8. Registo de vacinação.
9. Cálculo de ovos disponíveis.
10. Prevenção de vendas acima do stock.
11. Pagamentos parciais.
12. Cálculos financeiros.
13. Associação de câmaras e alertas.
14. Preferências de notificações.
15. Segurança dos ficheiros de evidência.

---

# 14. Comandos úteis

```bash
# Executar migrations
php artisan migrate

# Consultar estado das migrations
php artisan migrate:status

# Executar seeders
php artisan db:seed

# Recriar a base de dados (APAGA OS DADOS)
php artisan migrate:fresh --seed

# Limpar caches
php artisan optimize:clear

# Executar testes
php artisan test

# Iniciar servidor local
php artisan serve

# Executar worker de filas
php artisan queue:work
```

---

# 15. Estrutura de pastas recomendada

```text
app/
├── Enums/
├── Models/
├── Policies/
├── Jobs/
├── Notifications/
├── Services/
│   ├── Farms/
│   ├── Flocks/
│   ├── Feeding/
│   ├── Vaccination/
│   ├── Eggs/
│   ├── Finance/
│   ├── Cameras/
│   └── Notifications/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
└── Filament/
    ├── Resources/
    └── Widgets/

database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/

routes/
├── web.php
├── api.php
└── console.php

tests/
├── Feature/
└── Unit/
```

Esta estrutura é uma recomendação para a implementação futura, não uma descrição de ficheiros já existentes.

---

# 16. Princípios de desenvolvimento

- Manter os módulos independentes e organizados.
- Evitar duplicação de dados.
- Utilizar transações nas operações que alteram saldos.
- Garantir isolamento por exploração.
- Utilizar filas para notificações e tarefas demoradas.
- Proteger ficheiros e credenciais.
- Criar testes automatizados.
- Utilizar códigos ISO para moedas.
- Manter histórico de operações importantes.
- Não tratar deteções de IA como diagnósticos veterinários.

---

# 17. Estado do projeto

A estrutura inicial de migrations define as 25 tabelas principais do MVP.

Ainda é necessário desenvolver:

- Models e relacionamentos Eloquent.
- Seeders.
- Autenticação e gestão de sessões.
- Seleção da exploração ativa.
- Middleware e Policies multitenant.
- Resources e páginas Filament.
- Dashboards.
- Serviços de negócio.
- Sistema de notificações.
- Integração com câmaras.
- Serviço de inteligência artificial.
- Testes automatizados.
- Planos e faturação SaaS.

---

**Codorna — gestão inteligente para explorações avícolas.**
