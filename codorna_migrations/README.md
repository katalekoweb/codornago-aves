# Codorna - Migrations do MVP

Contém 25 migrations: as 24 tabelas funcionais definidas e a tabela pivot `farm_users`.

## Instalação

1. Copie todos os ficheiros `.php` para `database/migrations/` do projeto Laravel.
2. Confirme que a migration padrão de `users` é executada antes destas migrations.
3. Execute:

```bash
php artisan migrate
```

## Decisões de modelação

- `farms` é a unidade tenant. Não existe tabela `tenants`.
- `farm_users` permite vários utilizadores por exploração e um utilizador em várias explorações.
- `farms.country_id` determina a moeda. Os valores monetários são guardados como `DECIMAL`; a aplicação deve obter código, símbolo e casas decimais em `countries`.
- Tabelas operacionais incluem `farm_id` para facilitar isolamento e validações. A aplicação deve validar que os IDs relacionados pertencem à mesma farm; uma foreign key simples não garante essa regra entre tabelas.
- `feeding_records` guarda cada refeição fornecida. `feed_consumptions` é um resumo diário agregado derivado dos registos de refeições, não deve ser preenchido como um segundo registo manual de consumo.
- O stock em `feed_stocks` deve ser atualizado transacionalmente quando houver entrada de ração e quando uma refeição for registada.
- O saldo de ovos deve ser calculado: ovos recolhidos menos partidos, rejeitados e vendidos. Esta versão simples regista vendas sem linhas por categoria.
- `farm_transactions` regista recebimentos e pagamentos efetivos. Permite vários pagamentos parciais associados à mesma venda através de várias transações.
- `connection_reference` em `farm_cameras` deve guardar uma referência protegida/identificador para a ligação. Não exponha credenciais RTSP no frontend nem guarde URLs com palavra-passe em texto simples.
- `ai_detection_rules` e `camera_alerts` guardam configuração e resultados da IA. A deteção de doença é apenas suspeita e não substitui diagnóstico veterinário.
- `notification_settings.enabled_events` é JSON para permitir selecionar os tipos de alerta por utilizador e exploração.

## Dependências existentes

Estas migrations pressupõem que o projeto já tem a tabela `users` criada, como numa instalação Laravel padrão.

## Atenção antes de produção

- Execute primeiro em base de dados de desenvolvimento e valide os relacionamentos.
- Implemente autorização e isolamento por `farm_id` em Policies, validações e consultas; não confie apenas em filtros do Eloquent.
- Ao criar/alterar registos relacionados, valide que `flock_id`, `feed_id`, `vaccine_id`, `farm_camera_id` e demais referências pertencem à mesma `farm_id`.
- Para manter `flocks.current_quantity`, registe o movimento inicial e atualize o saldo dentro de uma transação de banco de dados.
