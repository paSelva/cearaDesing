# 01 — Escopo e regras do edital

> **24/11/2026: não haverá voto popular (P1 revista).** Cadastro de eleitor, votação, apuração, Turnstile e HMAC de CPF foram removidos do sistema. A galeria abre com a publicação do resultado (P55). Trechos abaixo sobre voto e eleitor são histórico.

Fonte: *Edital 1º Prêmio Ceará Tem Design 2026*, Associação Ceará Design (`anexos/EDITAL FINAL_PREMIO CEARA TEM DESIGN.pdf`).

**Convenção usada em toda a documentação:**
- **(§x)**: regra tirada do edital.
- **Recomendação**: proposta técnica, ainda precisa ser validada.
- **(P#, confirmado)**: decisão do responsável do projeto que **não está no edital**.
- **⚠️ A definir (P#)**: ainda não sabemos. A pergunta está em [06-perguntas-em-aberto.md](06-perguntas-em-aberto.md).

## 1. Escopo do sistema

O sistema tem duas formas de avaliação:

1. **Avaliação por jurados**, prevista no edital (§5): define a nota final e as distinções (§6).
2. **Voto popular**, **confirmado pelo responsável do projeto em 26/09/2026 (P1)**. O edital **não trata** do voto popular. Regras já confirmadas (26/09/2026):
   - o eleitor se cadastra com **CPF**, e cada CPF vota uma vez (P35); a validação é **só pelo dígito verificador** (P42);
   - cada eleitor tem **1 voto por categoria** (P36);
   - só entram na votação os **projetos aprovados pela organização** (P37), e essa aprovação é a **mesma triagem da inscrição** (P43);
   - o período vai de **29/10 a 20/11/2026**, junto com a avaliação dos jurados (P38);
   - a contagem fica **oculta para o público** até o fim (P39);
   - o resultado é **por categoria**: um mais votado em cada (P40);
   - a organização **vê a parcial** no painel (P48);
   - em caso de **empate**, a organização decide (P49);
   - proteção extra com **captcha Cloudflare Turnstile** e limite de **5 cadastros de eleitor por IP por hora** (P50, P52);
   - o resultado aparece **na mesma página pública** dos premiados pelo júri (P51);
   - **qualquer CPF vota**, inclusive participantes, jurados e o próprio autor (P58);
   - para votar, é preciso um **cadastro de eleitor separado**, mesmo para quem já tem conta de participante ou jurado (P60).

   Ainda falta definir:
   - se o voto popular gera prêmio separado ou entra na nota (P34);
   - regulamento (P41);

## 2. Quem pode participar (§2)

- Profissionais de design
- Escritórios, estúdios, equipes e coletivos
- Estudantes
- Empresas
- Instituições públicas e privadas
- Organizações da sociedade civil

O projeto deve ter relação com o Ceará por autoria, equipe, organização responsável, local de desenvolvimento ou local de realização (§2).

Período dos projetos: concluídos, lançados, publicados ou implementados **entre 01/01/2022 e 28/10/2026** (§2). Quando necessário, a organização pode pedir informações que confirmem esse período ou a relação com o Ceará (§2).

**Titular da conta:** pode ser **pessoa física ou pessoa jurídica** (P3, confirmado em 26/09/2026). Os dados de cadastro estão na seção 4 (P4).

## 3. Categorias (§3)

| # | Categoria | Escopo (resumo do edital) |
|---|---|---|
| 3.1 | Design Gráfico e Comunicação Visual | Identidades visuais, marcas, embalagens, publicações, projetos editoriais, sinalização, tipografia, comunicação visual, design da informação |
| 3.2 | Design de Produto | Mobiliário, iluminação, objetos, equipamentos, utensílios, artesanato contemporâneo, produtos industriais |
| 3.3 | Design de Moda | Vestuário, coleções, fardamentos, bolsas, calçados, acessórios, joias, bijuterias, estamparia, superfícies |
| 3.4 | Design Digital e Experiências Interativas | Aplicativos, sites, plataformas, UX/UI, jogos, interfaces, produtos digitais, experiências interativas |
| 3.5 | Design Social, de Serviços e para Sustentabilidade | Design de serviços, inovação social, serviços e políticas públicas, sustentabilidade, desenvolvimento territorial, acessibilidade, inclusão |
| 3.6 | Ilustração, Motion Design e Animação | Ilustração autoral ou aplicada, personagens, motion design, animação, narrativas visuais |
| 3.7 | Estudantes — Design e Novos Talentos | Projetos de estudantes de cursos técnicos, tecnológicos ou de graduação em Design, incluindo projetos acadêmicos e TCC |
| 3.8 | Organizações e Instituições | Empresas, instituições e organizações que usam design para transformar produtos, serviços, processos etc. A inscrição deve mostrar a contribuição do design e os resultados. |
| 3.9 | Design de Ambientes e Expografia | Interiores residenciais, comerciais, corporativos e institucionais, design de ambientes, expografia, cenografia, museografia, exposições, estandes, vitrines, instalações e espaços temporários ou permanentes. **Incluída pela organização em 02/12/2026.** |
| 3.10 | Especial — Produto com Potencial de Exportação | Produtos cearenses com design, diferenciação, qualidade e potencial para mercados internacionais. O produto não precisa já ser exportado. Era a 3.9 no edital publicado; passou a 3.10 em 02/12/2026. |

Observações do edital:
- **3.7:** se o projeto for premiado, a organização pode pedir comprovação do vínculo com a instituição de ensino (§3.7). **Confirmado (P9, 26/09/2026):** a 3.7 é **exclusiva para estudantes**, e estudantes **só podem concorrer na 3.7**. A regra usa o tipo de participante informado no cadastro (P4). **Exceção (P9 revista, 23/12/2026):** quem é estudante e também profissional concorre na 3.7 e nas outras, com o mesmo cadastro. ⚠️ **Essa regra é mais restritiva que o edital publicado**: o §2 permite estudantes sem limitar a categoria. Ela precisa ser comunicada aos participantes (P41).
- **3.10 (3.9 no edital publicado):** a avaliação é feita por profissionais convidados com experiência em design, produtos, mercados e/ou internacionalização. Se houver parceria, podem ser indicados pela ApexBrasil ou por outras instituições (§3.9). A premiação não é certificação, não garante exportação e não dá ingresso automático em programas (§3.9).
- Se o mesmo produto pode concorrer em mais de uma categoria: ⚠️ A definir (P10).

## 4. Inscrição (§4)

- **Gratuita** (§4).
- Feita **pelo formulário oficial** do prêmio (§4).
- **Um projeto por categoria** por participante (§4).
- Informações exigidas (§4):
  1. nome do projeto
  2. categoria
  3. autoria e principais créditos
  4. breve apresentação do projeto
  5. contexto e solução desenvolvida
  6. principais resultados ou diferenciais
  7. imagens do projeto
  8. links ou vídeos, quando necessários para a compreensão
- **Não é preciso enviar documentos nem comprovantes** nesta etapa. A organização pode pedir depois (§4).
- **Uso de IA generativa:** quando teve participação relevante, precisa ser informado na inscrição (§8).
- **Declarações do participante ao se inscrever** (§8):
  - as informações são verdadeiras;
  - tem autorização para inscrever o projeto;
  - informou corretamente autoria e créditos;
  - tem autorização para usar as imagens e os materiais enviados;
  - aceita as regras do edital.
- **Autorização de uso** das imagens, informações e créditos para avaliação, divulgação, exposição, registro e memória institucional (§8).
- A inscrição **não transfere direitos autorais** (§8).
- Dados pessoais são usados para organização, avaliação e comunicação do prêmio, conforme a legislação (§8).

Confirmado (26/09/2026):
- **declarações do §8:** um **checkbox por item**, com registro de **data/hora e IP** de cada aceite (P11, P53).
- **comprovação:** quando a organização pede, o status muda para *comprovação solicitada* e o participante **envia o arquivo pelo sistema** (P12). Aceita **1 PDF de até 10 MB** (P54). **O admin define um prazo** em cada solicitação, e depois dele a organização decide (P56).
- **links e vídeos:** o participante envia URLs e pode fazer **upload de PDF**. Não há upload de vídeo (P7). Limites do PDF: ⚠️ P45.
- **cadastro da conta:** nome, e-mail, senha, CPF (PF) ou CNPJ (PJ), telefone/WhatsApp, cidade/UF e tipo de participante (lista do §2) (P4);
- o participante **pode editar a inscrição até o fim do prazo**, e depois ela trava (P8). **Se for aprovada na triagem antes disso, trava na aprovação** (P70);
- a **triagem** pode acontecer durante as inscrições, e só as inscrições **aprovadas** vão para os jurados, a galeria e a votação (P70, P76, P37);
- o participante **não precisa confirmar o e-mail** (P73);
- textos com limite técnico de **5.000 caracteres** e até **5 links** (P75).

Confirmado: o formulário **não tem campos extras** além do §4 e das declarações do §8 (P5). As informações sobre o período do projeto e a relação com o Ceará só são pedidas depois, pelo fluxo de comprovação (§2, P12).

Pontos em aberto:
- imagens (P6);

## 5. Avaliação (§5)

- Cada projeto é avaliado por **3 jurados convidados**, com experiência na área (§5).
- A avaliação é **individual** (§5).
- **Conflito de interesse:** quem identifica é a **organização**, que também substitui o jurado (P16, confirmado).
- Depois de enviadas, as **notas travam**. Só a organização corrige, em caso de erro (P19, confirmado). Cada correção registra **histórico** (quem alterou, quando, valor anterior e novo) e uma **justificativa obrigatória** (P46, confirmado).
- O acesso dos jurados é criado pelo **admin, com senha** (P17, confirmado).
- O jurado **só dá notas**, sem comentário (P18, confirmado).
- Cada categoria tem **3 jurados fixos**, que avaliam todos os projetos dela (P14, confirmado). Em caso de conflito, **a organização escolhe o substituto** daquele projeto (P47, confirmado).
- A **organização atribui manualmente** os jurados de cada projeto (P15, confirmado em 26/09/2026).
- Os jurados **veem a autoria e os créditos**, ou seja, a avaliação não é cega (P13, confirmado em 26/09/2026).
- **Critérios das categorias 3.1–3.9:**
  1. Conceito e criatividade: qualidade da ideia, da abordagem e das soluções
  2. Qualidade do projeto: qualidade técnica, execução, coerência do resultado
  3. Adequação: o quanto a solução responde ao propósito, ao público e ao contexto
  4. Relevância: contribuição, impacto ou diferencial
- **Critérios da 3.10 (especial):**
  1. Design e diferenciação
  2. Qualidade do produto
  3. Potencial de mercado
  4. Potencial de internacionalização
- **Escala por critério:**
  - 1: Insuficiente
  - 2: Regular
  - 3: Bom
  - 4: Muito bom
  - 5: Excelente
- Cada jurado dá **até 20 pontos** por projeto, e o **máximo total é 60** (§5).
- **Nota final = soma das avaliações dos 3 jurados** (§5).
- **Independência e conflito (§8):** o jurado que participou diretamente de um projeto ou tem relação que comprometa a imparcialidade **não deve avaliá-lo**. Cabe à organização providenciar a substituição.
- As **notas são finais** quanto ao mérito. Pedidos de revisão só são analisados em caso de erro na inscrição, na soma das notas ou na aplicação das regras (§8).
- Informações falsas, problemas de autoria, violação de direitos de terceiros ou descumprimento das regras **podem levar à desclassificação** (§8).

Pontos em aberto:
- canal de revisão (P20).

## 6. Premiação (§6)

| Distinção | Pontuação final | Recebe (§6) |
|---|---|---|
| **Ouro** | 54 a 60 | troféu, certificado e divulgação institucional |
| **Prata** | 48 a 53 | troféu, certificado e divulgação institucional |
| **Bronze** | 42 a 47 | troféu, certificado e divulgação institucional |
| **Menção Honrosa** | 36 a 41 | certificado e divulgação institucional |
| — | menos de 36 | sem distinção |

- **Não há primeiro, segundo ou terceiro lugar** (§6).
- Uma categoria pode ter **mais de um** Ouro, Prata, Bronze ou Menção, e uma distinção pode **não ser concedida** (§6).
- A premiação **não envolve dinheiro** (§6).
- Os resultados serão divulgados em uma **página pública de premiados** no site (P21, confirmado em 26/09/2026). Ela mostra nome do projeto, categoria, distinção, nota final, autoria e créditos, imagens e os textos da inscrição (P44, confirmado).
- A **nota final** aparece para o participante (área logada) e para o público (página de premiados). As notas por jurado ou por critério não são exibidas (P22, confirmado).
- Haverá uma **galeria pública com todos os projetos aprovados** na triagem, que também serve para o voto popular (P24, confirmado). Ela fica visível a partir de **29/10** e mostra só **nome, categoria e imagens** (P55, confirmado). Depois de 21/11, continua no ar e passa a mostrar também a **distinção e a nota final** (P57, confirmado).
- Os **certificados** são feitos pela organização **fora do sistema** (P23, confirmado).

Pontos em aberto:
- e-mails automáticos (P25).

## 7. Datas (§7)

| Marco | Data |
|---|---|
| Lançamento do edital | 28/09/2026 |
| Inscrições | 28/09 a 28/10/2026 |
| Avaliação dos projetos | 29/10 a 20/11/2026 |
| Divulgação do resultado | 21/11/2026 |
| Cerimônia de premiação | 26/11/2026 |

As datas **podem ser alteradas**, e as mudanças são comunicadas nos canais oficiais (§7).
**Recomendação:** cadastrar as datas no painel admin, em vez de fixá-las no código, e validar os prazos no servidor com o fuso `America/Fortaleza`.

## 8. Casos omissos (§8)

Situações não previstas são analisadas pela organização, garantindo que as mesmas regras e condições valham para todos os participantes.
