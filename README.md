# Hotsite VPS CLOUD para MK-Auth

Tema responsivo para o hotsite público do MK-Auth, com dados do banco local.

## Instalação ou atualização

Execute como root:

```sh
curl -fsSL https://raw.githubusercontent.com/brsxdlols/mk-auth-hotsite-vpscloud/main/install.sh | sh
```

Instalações e atualizações selecionam **layout-vpscloud-whatsapp** automaticamente apenas quando o tema atual é exatamente `padrao`, `padrao_antigo` ou `ABGS_econ03_blue` (antigo tema VPS Cloud). Qualquer outra seleção é preservada, incluindo temas próprios do cliente, temas VPS Cloud, nomes antigos e seleção vazia. Apontamentos ativos também são preservados. **Central → Layout** altera apenas a Central do Assinante, não o site público.

## Escolha do cadastro dentro do MK-Auth

### Link para enviar ao cliente

Compartilhe `https://seu-dominio/cadastro` para o cliente escolher o plano e iniciar o cadastro. O endereço antigo `/cadastro.hhvm` e os aliases `/cadastro.php`, `/cadastro.html` e `/cadastro/` também abrem a seleção nos layouts VPS Cloud. O arquivo nativo `cadastro.hhvm` permanece intacto; outros temas continuam usando o cadastro nativo.

O destino do botão Selecionar plano segue o tema ativo: cadastro por WhatsApp em `layout-vpscloud-whatsapp` ou solicitação pelo sistema em `layout-vpscloud-sistema`. No menu da página inicial, Cadastro mantém a seleção em modal e atualiza a URL para `/cadastro`, que pode ser copiada, compartilhada e aberta diretamente.

### Site próprio / Apontamento

Em **Hotsite → Layout**, escolha **Apontamento — site próprio** na própria lista **Tema**. Clique em **Gravar** para salvar essa escolha; só então aparece o campo de endereço. Preencha e clique em **Salvar apontamento**. A página inicial do domínio do MK-Auth e o atalho **Hotsite Provedor** da tela de login (que abre essa página inicial) redirecionam para o destino configurado. Painel administrativo e Central do Assinante continuam acessíveis.

Aceita `marthconect.com.br`, `www.marthconect.com.br`, `https://marthconect.com.br` e `http://marthconect.com.br`. Um domínio sem protocolo usa HTTPS; `www`, protocolo explícito, caminho e parâmetros são preservados. O destino não pode conter credenciais nem usar o próprio domínio do MK-Auth. O redirecionamento usa HTTP 302 sem cache permanente.

O instalador integra a rota inicial ao Apache em HTTP e HTTPS, inclusive quando o virtual host HTTPS ignora `.htaccess`. A configuração gerenciada fica em `/etc/apache2/conf-enabled/vpscloud-hotsite.conf`, com backup, teste de sintaxe e restauração em caso de falha.

Para desativar, escolha outro tema na lista **Tema** e grave normalmente. Atualizações preservam o apontamento configurado. Instalações novas começam sem apontamento.

### Layout do cadastro

Abra **Hotsite → Layout**, selecione o tema e salve:

| Layout | Destino de “Selecionar plano” |
| --- | --- |
| `layout-vpscloud-sistema` | Formulário que envia uma solicitação ao sistema do provedor. |
| `layout-vpscloud-whatsapp` | Formulário que prepara o contato pelo WhatsApp do provedor. |

Os dois layouts têm o mesmo visual e os mesmos planos. O endpoint lê a opção nativa `sis_opcao.layhotsite` a cada consulta; essa escolha tem prioridade sobre o arquivo de configuração antigo. Não é necessário executar comandos SSH para alternar.

O cadastro pelo sistema registra uma solicitação aberta em `sis_solic` para análise. Não cria nem ativa automaticamente um cliente. A tabela precisa conter os campos nativos utilizados pelo formulário.

O antigo layout `vpscloud` permanece disponível por compatibilidade. Seu arquivo de configuração continua sendo usado apenas como alternativa quando nenhum dos dois novos layouts está selecionado.

Para administração por terminal, estes comandos selecionam os mesmos layouts no banco e atualizam a página inicial:

```sh
vpscloud-cadastro-modo sistema
vpscloud-cadastro-modo whatsapp
```

## Instalação verificada

O instalador repõe arquivos ausentes e salva backup dos arquivos substituídos em `/opt/mk-auth/backups/vpscloud-hotsite`.

Antes de ativar o tema, verifica pacote, PHP, conexão local, leitura dos planos e resposta JSON pelo servidor web. Depois de ativar, confirma que o modo retornado corresponde ao layout selecionado. Uma falha após começar a alteração restaura o backup e termina com erro.

## Compatibilidade dos dados

- Conexão nativa em `/opt/mk-auth/include/conexao.php`, sem credenciais fixas.
- Descobre colunas existentes em `sis_provedor` e `sis_plano`.
- Nome usa `nome` ou `razao`; telefone usa `fone` ou `telefone`.
- Campos opcionais ausentes não invalidam a consulta.
- Lista todos os planos visíveis e respeita `oculto` quando presente.
- Aceita valores como `99.90`, `99,90` e `1.299,90`.
- Logo relativa em `/mkfiles/logo.jpg` e contatos de cada provedor.
- Erro de carregamento é diferente de ausência de planos.

Requer PHP 7.3+ com mysqli no terminal e no servidor web, tabelas nativas acima e campos de nome/valor do plano. A seleção de tema sincroniza `sis_hotsite.layout`, quando a tabela nativa existe, com `sis_opcao(nome,valor)` para instalações que ainda leem `layhotsite`. O cache nativo desse tema é invalidado ao salvar. Estruturas incompatíveis recebem erro explícito.

O instalador corrige a permissão da pasta `layout` para 0755, permitindo a listagem dos temas pelo servidor web. O backup preserva a permissão anterior e as duas preferências de tema para restauração em caso de falha.

O diretório padrão é `/var/www`. `VPSCLOUD_WEBROOT` permite um subdiretório de `/var/www`; `VPSCLOUD_CHECK_URL` deve apontar para a URL local que serve esse diretório. `VPSCLOUD_PHP` permite indicar outro executável PHP.

## Validação

- `php tests/compatibility.php`: campos opcionais, valores, planos ocultos e mais de 18 planos.
- `php tests/layouts.php`: modo padrão, migração, precedência da seleção nativa e preservação da escolha em atualizações.

Os testes usam tabelas temporárias restritas à conexão de teste, sem modificar tabelas persistentes.


### Imagens dos planos

Em Hotsite > Layout há somente dois temas VPS Cloud:
layout-vpscloud-sistema e layout-vpscloud-whatsapp.
O painel Imagens dos planos aparece somente quando um desses dois temas está selecionado; fica oculto para Apontamento e para os demais temas.
Abaixo do formulário nativo, o campo Imagens dos planos permite escolher
Dinâmico ou uma categoria fixa. Use Salvar imagens para gravar essa preferência.
A primeira instalação usa Dinâmico; atualizações preservam a preferência.

Categorias: Internet, Fibra, Internet Rural, Combo, Serviços, Cloud,
Integrações, Suporte, Licenças e Regularização. A categoria fixa altera somente
a ilustração e o título da imagem, sem alterar nome, preço ou descrição do plano.
No modo dinâmico, Suporte Cloud usa Suporte, Licença MK-Auth usa Licenças,
CFT/Anatel usa Regularização e Serviço Internet usa Serviços.
As ilustrações são genéricas e não representam vínculo institucional.

Os antigos temas com sufixo de imagem são migrados para os dois temas básicos;
sua preferência é preservada e os diretórios extras ficam no backup.
O instalador inclui a configuração abaixo da tela nativa, preservando sua autenticação.

Em PHP-FPM, a página `hotsite_layout.hhvm` usa um carregador restrito a ela para exibir as opções extras. Se outro módulo definir `auto_prepend_file` em `/opt/mk-auth/admin/.user.ini`, esse carregador é executado primeiro e preservado, sem alterar `.user.ini`, o módulo existente ou o arquivo nativo protegido.

O título HTML e os metadados de compartilhamento são preenchidos no servidor
com o nome em Dados do Provedor. Pré-visualizações já armazenadas pelos aplicativos
podem permanecer antigas até a atualização do cache desses aplicativos.

Quando a tabela antiga `sis_hotsite` existe sem registros, a leitura do tema usa `sis_opcao.layhotsite`, sem criar registros artificiais na tabela antiga.
