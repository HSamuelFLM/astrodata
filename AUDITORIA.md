# Auditoria de código — AstroData

## Corrigido nesta revisão

- Páginas 400, 401, 403, 404, 405, 429, 500 e 503 com HTML consistente, status HTTP e `noindex`.
- Erro de parâmetro e signo ausente em `signo.php`: 404 real; falha ao consultar SQLite: 503 real, sem exposição de exceções.
- `signo.php?signo[]=...` e `index.php` com data enviada como array não provocam mais `TypeError`/500.
- Data de nascimento aceita apenas ISO `AAAA-MM-DD`, com timezone definido para comparação.
- Sessão pública endurecida com cookies HttpOnly, SameSite e strict mode; sessão administrativa sem horário válido é invalidada.
- Proteção Apache adicional contra listagem e arquivos auxiliares; router opcional para o servidor PHP de desenvolvimento.
- Respeito à configuração de movimento reduzido em CSS.

## Pontos de atenção / não resolvidos

- **Hospedagem em subdiretório:** `ErrorDocument /404.php` assume hospedagem na raiz do domínio; ajuste os caminhos em `.htaccess` (por exemplo, `/astrodata/404.php`) quando instalar em subpasta.
- **Servidor PHP embutido:** `.htaccess` não é aplicado; inicie com `php -S localhost:8000 router.php` para negar diretórios privados e servir erros personalizados. Não use o servidor embutido para publicar na internet.
- **Login administrativo:** limite de tentativas é por sessão e pode ser contornado com novos cookies. Em produção use limite por IP/usuário no servidor/reverse proxy e monitore tentativas.
- **Dados pessoais:** são armazenadas datas de nascimento e horários de consulta, ainda que cifrados. Defina prazo de retenção e aviso de privacidade apropriados antes de publicar.
- **SQLite:** não publique essa variante em hospedagens que não suportam `pdo_sqlite`; a branch main utiliza SQLite e não há variante MySQL mantida.
- **CDN/Fontes:** Bootstrap e Google Fonts exigem conexão à internet. Considere distribuição local e política CSP se for publicar.
- **Instalação:** `database/init.php` oferece fluxo web por token. Em produção prefira CLI e impeça acesso HTTP ao inicializador.

## Verificações manuais sugeridas

1. Inicializar SQLite com `pdo_sqlite` e `openssl` habilitados, gerar credenciais e testar os 12 signos.
2. Visitar URL inexistente, `/config/database.php`, `/signo.php?signo=desconhecido` e simular indisponibilidade do banco.
3. Testar formulário em desktop e mobile, navegação por teclado e preferências de movimento reduzido.
4. Verificar logs e estado do login do painel administrativo, sem expor dados ao público.

## Limitação do ambiente de teste

Foi possível executar o PHP 8.4, validar sintaxe, testar o router HTTP e as regras de datas. A instalação PHP deste ambiente não possui `pdo_sqlite`, portanto não foi possível executar integração completa com o banco, login real e criptografia ponta a ponta.
